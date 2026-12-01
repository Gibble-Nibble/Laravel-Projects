@extends('final-project.layout')
@section('title', 'Staff')
@section('content')
<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">Staff</h1><p class="text-secondary mb-0">Manage staff accounts and profile images.</p></div><a href="{{ route('final-project.users.create') }}" class="btn btn-danger">Add staff member</a></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Staff member</th><th>Username</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($users as $user)
            <tr><td><div class="d-flex align-items-center gap-3">@if($user->avatar)<img class="staff-avatar rounded-circle" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar) }}" alt="{{ $user->full_name }}">@endif<div class="fw-semibold">{{ $user->full_name }}</div></div></td><td>{{ $user->username }}</td>
                <td class="text-end"><a href="{{ route('final-project.users.show', $user) }}" class="btn btn-sm btn-outline-secondary">View</a> <a href="{{ route('final-project.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form method="POST" action="{{ route('final-project.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Delete this staff member?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                </td>
            </tr>
        @empty<tr><td colspan="3" class="text-center text-secondary py-5">No staff accounts were found.</td></tr>@endforelse
        </tbody>
    </table></div></div>
</main>
@endsection
