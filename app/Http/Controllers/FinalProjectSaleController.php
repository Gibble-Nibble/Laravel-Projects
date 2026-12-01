<?php

namespace App\Http\Controllers;

use App\Models\FinalProjectCustomer;
use App\Models\FinalProjectProduct;
use App\Models\FinalProjectSale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FinalProjectSaleController extends Controller
{
    public function index(): View
    {
        return view('final-project.sales.index', [
            'sales' => FinalProjectSale::query()
                ->with(['product', 'customer', 'staff'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('final-project.sales.create', [
            'products' => FinalProjectProduct::query()->where('stock_quantity', '>', 0)->orderBy('name')->get(),
            'customers' => FinalProjectCustomer::query()->orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:final_project.products,id'],
            'customer_id' => ['nullable', 'integer', 'exists:final_project.customers,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        DB::connection('final_project')->transaction(function () use ($data): void {
            $product = FinalProjectProduct::query()->lockForUpdate()->findOrFail($data['product_id']);

            if ($data['quantity'] > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$product->stock_quantity} units of {$product->name} are currently in stock.",
                ]);
            }

            $product->decrement('stock_quantity', $data['quantity']);

            FinalProjectSale::query()->create([
                'product_id' => $product->id,
                'customer_id' => $data['customer_id'] ?? null,
                'sold_by' => auth('final_project')->id(),
                'quantity' => $data['quantity'],
                'total_price' => number_format((float) $product->price * $data['quantity'], 2, '.', ''),
            ]);
        });

        return redirect()->route('final-project.sales.index')->with('success', 'Sale was recorded.');
    }
}
