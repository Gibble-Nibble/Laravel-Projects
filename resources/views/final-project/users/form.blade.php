@extends('final-project.layout')
@section('title', $user->exists ? 'Edit Staff Member' : 'Add Staff Member')
@section('content')
<main class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
    <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
        <h1 class="h3">{{ $user->exists ? 'Edit staff member' : 'Add staff member' }}</h1>
        <p class="text-secondary">Passwords must contain at least eight characters. Avatars are cropped to a display-ready 320 × 320 JPEG and must be no larger than 2MB.</p>
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" enctype="multipart/form-data" action="{{ $user->exists ? route('final-project.users.update', $user) : route('final-project.users.store') }}">
            @csrf @if($user->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label" for="username">Username</label><input id="username" name="username" value="{{ old('username', $user->username) }}" maxlength="50" class="form-control" required></div>
            <div class="mb-3"><label class="form-label" for="full_name">Full name</label><input id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}" maxlength="100" class="form-control" required></div>
            <div class="mb-3"><label class="form-label" for="password">Password {{ $user->exists ? '(leave blank to keep current)' : '' }}</label><input id="password" type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }} autocomplete="new-password"></div>
            <div class="mb-3"><label class="form-label" for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
            <div class="mb-4"><label class="form-label" for="avatar">Avatar</label><input id="avatar" type="file" name="avatar" accept="image/*" class="form-control">@if($user->avatar)<img class="staff-avatar rounded-circle mt-2" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar) }}" alt="{{ $user->full_name }}">@endif</div>
            <a href="{{ route('final-project.users.index') }}" class="btn btn-light">Cancel</a><button class="btn btn-danger">{{ $user->exists ? 'Save changes' : 'Create staff account' }}</button>
        </form>
    </div></div>
</div></div></main>
@endsection
