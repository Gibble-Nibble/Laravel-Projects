@extends('final-project.layout')
@section('title', 'Dashboard')
@section('content')
<main class="container py-5">
    <section class="hero text-white rounded-4 p-4 p-md-5 mb-4 shadow-sm">
        <p class="text-uppercase small fw-semibold mb-2 opacity-75">IT0049 - Web System Technologies</p>
        <h1 class="display-5 fw-bold">Complete Point-of-Sale System</h1>
        <p class="lead mb-0">Welcome, {{ auth('final_project')->user()->full_name }}. Manage your inventory and record sales.</p>
    </section>
    <div class="row g-4">
        @foreach([
            ['products', 'Products', $productCount, 'Track inventory and product prices.'],
            ['customers', 'Customers', $customerCount, 'Maintain customer contact details.'],
            ['users', 'Staff', $staffCount, 'Manage staff accounts and avatars.'],
            ['sales', 'Sales history', $salesCount, 'Review recorded transactions.'],
        ] as [$resource, $label, $count, $description])
            <div class="col-md-6 col-xl-3">
                <a href="{{ $resource === 'sales' ? route('final-project.sales.index') : route('final-project.'.$resource.'.index') }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100"><div class="card-body p-4">
                        <span class="badge text-bg-danger mb-3">{{ $count }} records</span>
                        <h2 class="h4 text-dark">{{ $label }}</h2>
                        <p class="text-secondary mb-0">{{ $description }}</p>
                    </div></div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="mt-4"><a href="{{ route('final-project.sales.create') }}" class="btn btn-danger btn-lg">Record a sale</a></div>
</main>
@endsection
