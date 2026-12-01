<?php

namespace Tests\Feature;

use App\Models\FinalProjectCustomer;
use App\Models\FinalProjectProduct;
use App\Models\FinalProjectSale;
use App\Models\FinalProjectUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinalProjectWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate:fresh', [
            '--database' => 'final_project',
            '--path' => 'database/migrations/final_project',
            '--force' => true,
        ])->assertExitCode(0);

        Storage::fake('public');
        config(['final_project.staff_referral_code' => 'manager-only-code']);
    }

    public function test_authenticated_staff_can_manage_pos_data_and_record_sales_without_overselling(): void
    {
        $this->get(route('final-project.home'))->assertRedirect(route('final-project.login'));
        $this->get(route('final-project.products.index'))->assertRedirect(route('final-project.login'));
        $this->get(route('final-project.sales.create'))->assertRedirect(route('final-project.login'));
        $this->get(route('final-project.login'))->assertOk();

        $this->post(route('final-project.register.store'), [
            'referral_code' => 'manager-only-code',
            'username' => 'owner',
            'full_name' => 'POS Owner',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertRedirect(route('final-project.home'));

        $owner = FinalProjectUser::query()->sole();
        $this->assertAuthenticatedAs($owner, 'final_project');
        $this->assertNotSame('secure-password', $owner->password);
        $this->get(route('final-project.home'))->assertOk()->assertSee('Complete Point-of-Sale System');
        $this->from(route('final-project.users.index'))
            ->delete(route('final-project.users.destroy', $owner))
            ->assertRedirect(route('final-project.users.index'))
            ->assertSessionHasErrors('user');

        $this->post(route('final-project.users.store'), [
            'username' => 'clerk',
            'full_name' => 'POS Clerk',
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
            'avatar' => UploadedFile::fake()->image('avatar.png', 100, 100),
        ])->assertRedirect(route('final-project.users.index'));

        $clerk = FinalProjectUser::query()->where('username', 'clerk')->sole();
        $this->assertSame('jpg', pathinfo($clerk->avatar, PATHINFO_EXTENSION));
        Storage::disk('public')->assertExists($clerk->avatar);
        $this->get(route('final-project.users.show', $clerk))->assertOk()->assertSee('POS Clerk');
        $this->put(route('final-project.users.update', $clerk), [
            'username' => 'clerk',
            'full_name' => 'Updated Clerk',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('final-project.users.index'));
        $this->delete(route('final-project.users.destroy', $clerk))->assertRedirect(route('final-project.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $clerk->id], 'final_project');

        $this->post(route('final-project.customers.store'), [
            'full_name' => 'Casey Customer',
            'email' => 'casey@example.com',
            'phone' => '555-0101',
        ])->assertRedirect(route('final-project.customers.index'));

        $customer = FinalProjectCustomer::query()->sole();
        $this->get(route('final-project.customers.show', $customer))->assertOk()->assertSee('Casey Customer');
        $this->put(route('final-project.customers.update', $customer), [
            'full_name' => 'Casey Updated',
            'email' => 'casey@example.com',
            'phone' => '555-0102',
        ])->assertRedirect(route('final-project.customers.index'));

        $this->post(route('final-project.products.store'), [
            'name' => 'Coffee',
            'price' => '2.50',
            'stock_quantity' => 5,
            'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('products', 0, 'final_project');
        $this->post(route('final-project.products.store'), [
            'name' => 'Coffee',
            'price' => '2.50',
            'stock_quantity' => 5,
            'image' => UploadedFile::fake()->image('coffee.png', 200, 200),
        ])->assertRedirect(route('final-project.products.index'));

        $product = FinalProjectProduct::query()->sole();
        $this->assertSame('jpg', pathinfo($product->image, PATHINFO_EXTENSION));
        Storage::disk('public')->assertExists($product->image);
        $this->put(route('final-project.products.update', $product), [
            'name' => 'Coffee',
            'price' => '2.50',
            'stock_quantity' => 5,
        ])->assertRedirect(route('final-project.products.index'));

        $this->post(route('final-project.sales.store'), [
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'quantity' => 2,
        ])->assertRedirect(route('final-project.sales.index'));

        $this->assertSame(3, $product->fresh()->stock_quantity);
        $sale = FinalProjectSale::query()->sole();
        $this->assertSame('5.00', $sale->total_price);
        $this->assertSame($owner->id, $sale->sold_by);
        $this->get(route('final-project.sales.index'))
            ->assertOk()
            ->assertSee('Coffee')
            ->assertSee('Casey Updated')
            ->assertSee('POS Owner');

        $this->from(route('final-project.sales.create'))->post(route('final-project.sales.store'), [
            'product_id' => $product->id,
            'customer_id' => '',
            'quantity' => 4,
        ])->assertRedirect(route('final-project.sales.create'))
            ->assertSessionHasErrors('quantity');

        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertSame(1, FinalProjectSale::query()->count());

        $this->post(route('final-project.sales.store'), [
            'product_id' => $product->id,
            'customer_id' => '',
            'quantity' => 1,
        ])->assertRedirect(route('final-project.sales.index'));
        $walkInSale = FinalProjectSale::query()->latest('id')->firstOrFail();
        $this->assertNull($walkInSale->customer_id);
        $this->get(route('final-project.sales.index'))->assertSee('Walk-in');

        $this->from(route('final-project.products.index'))
            ->delete(route('final-project.products.destroy', $product))
            ->assertRedirect(route('final-project.products.index'))
            ->assertSessionHasErrors('product');

        $this->delete(route('final-project.customers.destroy', $customer))
            ->assertRedirect(route('final-project.customers.index'));
        $this->assertNull($sale->fresh()->customer_id);
    }

    public function test_login_uses_the_final_project_staff_guard(): void
    {
        $user = FinalProjectUser::query()->create([
            'username' => 'clerk',
            'full_name' => 'POS Clerk',
            'password' => 'secure-password',
        ]);

        $this->post(route('final-project.login.store'), [
            'username' => 'clerk',
            'password' => 'secure-password',
        ])->assertRedirect(route('final-project.home'));

        $this->assertAuthenticatedAs($user, 'final_project');
        $this->post(route('final-project.logout'))->assertRedirect(route('final-project.login'));
        $this->assertGuest('final_project');
    }

    public function test_staff_registration_requires_the_manager_referral_code(): void
    {
        $registration = [
            'username' => 'new-staff',
            'full_name' => 'New Staff',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ];

        $this->post(route('final-project.register.store'), [
            ...$registration,
            'referral_code' => 'wrong-code',
        ])->assertSessionHasErrors('referral_code')
            ->assertSessionHas('_old_input', fn (array $input): bool => ! array_key_exists('referral_code', $input));

        $this->assertDatabaseCount('users', 0, 'final_project');

        $this->post(route('final-project.register.store'), [
            ...$registration,
            'referral_code' => 'manager-only-code',
        ])->assertRedirect(route('final-project.home'));

        $this->assertDatabaseHas('users', ['username' => 'new-staff'], 'final_project');
    }

    public function test_staff_registration_is_disabled_when_the_manager_code_is_not_configured(): void
    {
        config(['final_project.staff_referral_code' => null]);

        $this->post(route('final-project.register.store'), [
            'referral_code' => 'any-code',
            'username' => 'new-staff',
            'full_name' => 'New Staff',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertSessionHasErrors('referral_code');

        $this->assertDatabaseCount('users', 0, 'final_project');
    }
}
