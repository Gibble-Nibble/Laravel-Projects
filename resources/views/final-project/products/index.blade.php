@extends('final-project.layout')
@section('title', 'Products')
@section('content')
<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">Products</h1><p class="text-secondary mb-0">Manage products, prices, and available stock.</p></div><a href="{{ route('final-project.products.create') }}" class="btn btn-danger">Add product</a></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Product</th><th>Price</th><th>Stock</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td><div class="d-flex align-items-center gap-3">@if($product->image)<img class="product-image rounded" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}" alt="{{ $product->name }}">@endif<div class="fw-semibold">{{ $product->name }}</div></div></td>
                <td>${{ number_format((float) $product->price, 2) }}</td><td>{{ $product->stock_quantity }}</td>
                <td class="text-end"><a href="{{ route('final-project.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form method="POST" action="{{ route('final-project.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-secondary py-5">No products yet. Add one to start managing inventory.</td></tr>
        @endforelse
        </tbody>
    </table></div></div>
</main>
@endsection
