<?php

namespace App\Http\Controllers;

use App\Models\FinalProjectProduct;
use App\Support\FinalProjectImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class FinalProjectProductController extends Controller
{
    public function index(): View
    {
        return view('final-project.products.index', [
            'products' => FinalProjectProduct::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('final-project.products.form', ['product' => new FinalProjectProduct]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = new FinalProjectProduct;
        $this->saveProduct($request, $product);

        return redirect()->route('final-project.products.index')
            ->with('success', "Product {$product->name} was created.");
    }

    public function edit(FinalProjectProduct $product): View
    {
        return view('final-project.products.form', compact('product'));
    }

    public function update(Request $request, FinalProjectProduct $product): RedirectResponse
    {
        $this->saveProduct($request, $product);

        return redirect()->route('final-project.products.index')
            ->with('success', "Product {$product->name} was updated.");
    }

    public function destroy(FinalProjectProduct $product): RedirectResponse
    {
        if ($product->sales()->exists()) {
            return back()->withErrors(['product' => 'Products with sales history cannot be deleted.']);
        }

        $image = $product->image;
        $product->delete();

        if ($image && ! Storage::disk('public')->delete($image)) {
            throw new RuntimeException('Unable to delete the product image.');
        }

        return redirect()->route('final-project.products.index')->with('success', 'Product was deleted.');
    }

    private function saveProduct(Request $request, FinalProjectProduct $product): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $previousImage = $product->image;
        if ($request->hasFile('image')) {
            $data['image'] = FinalProjectImageStorage::store($request->file('image'), 'products', 640, 480);
        }

        $product->fill($data)->save();

        if (isset($data['image']) && $previousImage && ! Storage::disk('public')->delete($previousImage)) {
            throw new RuntimeException('Unable to delete the previous product image.');
        }
    }
}
