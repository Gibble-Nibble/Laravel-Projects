@extends('final-project.layout')
@section('title', 'Customers')
@section('content')
<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">Customers</h1><p class="text-secondary mb-0">Maintain customer information.</p></div><a href="{{ route('final-project.customers.create') }}" class="btn btn-danger">Add customer</a></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Phone</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($customers as $customer)
            <tr><td class="fw-semibold">{{ $customer->full_name }}</td><td>{{ $customer->email }}</td><td>{{ $customer->phone ?: '—' }}</td>
                <td class="text-end"><a href="{{ route('final-project.customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary">View</a> <a href="{{ route('final-project.customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form method="POST" action="{{ route('final-project.customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('Delete this customer?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </td>
            </tr>
        @empty<tr><td colspan="4" class="text-center text-secondary py-5">No customers have been added.</td></tr>@endforelse
        </tbody>
    </table></div></div>
</main>
@endsection
