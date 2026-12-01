@extends('final-project.layout')
@section('title', 'Staff Details')
@section('content')
<main class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
    <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
        @if($user->avatar)<img class="staff-avatar rounded-circle mb-3" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar) }}" alt="{{ $user->full_name }}">@endif
        <h1 class="h3 mb-4">{{ $user->full_name }}</h1><dl class="row"><dt class="col-sm-3">Username</dt><dd class="col-sm-9">{{ $user->username }}</dd></dl>
        <a href="{{ route('final-project.users.index') }}" class="btn btn-light">Back</a><a href="{{ route('final-project.users.edit', $user) }}" class="btn btn-danger">Edit staff member</a>
    </div></div>
</div></div></main>
@endsection
