@extends('final-project.layout')
@section('title', 'Record Sale')
@section('content')
<main class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
    <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
        <h1 class="h3">Record a sale</h1><p class="text-secondary">Inventory is reduced when the sale is successfully recorded.</p>
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if($products->isEmpty())<div class="alert alert-warning">There are no in-stock products to sell. Add inventory before recording a sale.</div>@endif
        <form method="POST" action="{{ route('final-project.sales.store') }}">
            @csrf
            <div class="mb-3"><label class="form-label" for="product_id">Product</label><select id="product_id" name="product_id" class="form-select" required><option value="">Select a product</option>@foreach($products as $product)<option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} — ${{ number_format((float) $product->price, 2) }} ({{ $product->stock_quantity }} in stock)</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label" for="customer_id">Customer (optional)</label><select id="customer_id" name="customer_id" class="form-select"><option value="">Walk-in customer</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->full_name }}</option>@endforeach</select></div>
            <div class="mb-4"><label class="form-label" for="quantity">Quantity</label><input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" step="1" class="form-control" required></div>
            <a href="{{ route('final-project.sales.index') }}" class="btn btn-light">Cancel</a><button class="btn btn-danger" @disabled($products->isEmpty())>Complete sale</button>
        </form>
    </div></div>
</div></div></main>
@endsection
