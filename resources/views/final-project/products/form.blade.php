@extends('final-project.layout')
@section('title', $product->exists ? 'Edit Product' : 'Add Product')
@section('content')
<main class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
    <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
        <h1 class="h3">{{ $product->exists ? 'Edit product' : 'Add product' }}</h1>
        <p class="text-secondary">Product images are cropped to a display-ready 640 × 480 JPEG. Uploads must be valid images no larger than 2MB.</p>
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('final-project.products.update', $product) : route('final-project.products.store') }}">
            @csrf @if($product->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label" for="name">Name</label><input id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="100" class="form-control" required></div>
            <div class="mb-3"><label class="form-label" for="price">Price</label><input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" min="0.01" step="0.01" class="form-control" required></div>
            <div class="mb-3"><label class="form-label" for="stock_quantity">Stock quantity</label><input id="stock_quantity" type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" min="0" step="1" class="form-control" required></div>
            <div class="mb-4"><label class="form-label" for="image">Product image</label><input id="image" type="file" name="image" accept="image/*" class="form-control">@if($product->image)<img class="product-image rounded mt-2" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}" alt="{{ $product->name }}">@endif</div>
            <a href="{{ route('final-project.products.index') }}" class="btn btn-light">Cancel</a><button class="btn btn-danger">{{ $product->exists ? 'Save changes' : 'Create product' }}</button>
        </form>
    </div></div>
</div></div></main>
@endsection
