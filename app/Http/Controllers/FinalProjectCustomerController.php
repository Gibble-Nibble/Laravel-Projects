<?php

namespace App\Http\Controllers;

use App\Models\FinalProjectCustomer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinalProjectCustomerController extends Controller
{
    public function index(): View
    {
        return view('final-project.customers.index', [
            'customers' => FinalProjectCustomer::query()->orderBy('full_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('final-project.customers.form', ['customer' => new FinalProjectCustomer]);
    }

    public function store(Request $request): RedirectResponse
    {
        $customer = FinalProjectCustomer::query()->create($this->validated($request));

        return redirect()->route('final-project.customers.index')
            ->with('success', "Customer {$customer->full_name} was created.");
    }

    public function show(FinalProjectCustomer $customer): View
    {
        return view('final-project.customers.show', compact('customer'));
    }

    public function edit(FinalProjectCustomer $customer): View
    {
        return view('final-project.customers.form', compact('customer'));
    }

    public function update(Request $request, FinalProjectCustomer $customer): RedirectResponse
    {
        $customer->update($this->validated($request));

        return redirect()->route('final-project.customers.index')
            ->with('success', "Customer {$customer->full_name} was updated.");
    }

    public function destroy(FinalProjectCustomer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('final-project.customers.index')
            ->with('success', 'Customer was deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);
    }
}
