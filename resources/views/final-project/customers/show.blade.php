@extends('final-project.layout')
@section('title', 'Customer Details')
@section('content')
<main class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
    <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
        <h1 class="h3 mb-4">{{ $customer->full_name }}</h1>
        <dl class="row"><dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $customer->email }}</dd><dt class="col-sm-3">Phone</dt><dd class="col-sm-9">{{ $customer->phone ?: '—' }}</dd></dl>
        <a href="{{ route('final-project.customers.index') }}" class="btn btn-light">Back</a><a href="{{ route('final-project.customers.edit', $customer) }}" class="btn btn-danger">Edit customer</a>
    </div></div>
</div></div></main>
@endsection
