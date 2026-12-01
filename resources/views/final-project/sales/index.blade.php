@extends('final-project.layout')
@section('title', 'Sales History')
@section('content')
<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">Sales history</h1><p class="text-secondary mb-0">Review completed transactions.</p></div><a href="{{ route('final-project.sales.create') }}" class="btn btn-danger">Record a sale</a></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Date</th><th>Product</th><th>Customer</th><th>Staff</th><th>Quantity</th><th>Total</th></tr></thead>
        <tbody>
        @forelse($sales as $sale)
            <tr><td>{{ $sale->created_at->format('M j, Y g:i A') }}</td><td>{{ $sale->product->name }}</td><td>{{ $sale->customer?->full_name ?? 'Walk-in' }}</td><td>{{ $sale->staff->full_name }}</td><td>{{ $sale->quantity }}</td><td>${{ number_format((float) $sale->total_price, 2) }}</td></tr>
        @empty<tr><td colspan="6" class="text-center text-secondary py-5">No sales have been recorded.</td></tr>@endforelse
        </tbody>
    </table></div></div>
</main>
@endsection
