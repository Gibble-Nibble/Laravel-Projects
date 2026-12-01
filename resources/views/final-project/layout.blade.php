<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Final Project POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; color: #1f2937; }
        .hero { background: linear-gradient(135deg, #7f1d1d, #dc2626); }
        .card { border-radius: 1rem; }
        .product-image, .staff-avatar { width: 52px; height: 52px; object-fit: cover; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ auth('final_project')->check() ? route('final-project.home') : route('final-project.login') }}">Final Project POS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#finalProjectNavigation" aria-controls="finalProjectNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="finalProjectNavigation">
            <div class="navbar-nav ms-auto align-items-lg-center">
                @auth('final_project')
                    <a class="nav-link" href="{{ route('final-project.home') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('final-project.products.index') }}">Products</a>
                    <a class="nav-link" href="{{ route('final-project.customers.index') }}">Customers</a>
                    <a class="nav-link" href="{{ route('final-project.users.index') }}">Staff</a>
                    <a class="nav-link" href="{{ route('final-project.sales.index') }}">Sales</a>
                    <form method="POST" action="{{ route('final-project.logout') }}">@csrf<button class="nav-link border-0 bg-transparent">Sign out</button></form>
                @else
                    <a class="nav-link" href="{{ route('final-project.login') }}">Sign in</a>
                    <a class="nav-link" href="{{ route('final-project.register') }}">Create account</a>
                @endauth
                @include('partials.project-switcher')
            </div>
        </div>
    </div>
</nav>
@if(session('success'))
    <div class="container pt-4"><div class="alert alert-success">{{ session('success') }}</div></div>
@endif
@yield('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
