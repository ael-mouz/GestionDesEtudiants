@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
@include('partials.header', ['title' => 'My Profile', 'subtitle' => 'Change your name, email or password.'])
<form action="{{ route('profile.update') }}" method="POST" class="card" style="max-width: 720px">
  @csrf
  @method('PUT')
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label for="name" class="form-label">Name</label>
      <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12"><hr class="my-1"><p class="small text-secondary mb-0">Leave the password fields empty to keep your current password.</p></div>
    <div class="col-md-4">
      <label for="current_password" class="form-label">Current password</label>
      <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" autocomplete="current-password">
      @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label for="password" class="form-label">New password</label>
      <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password">
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label for="password_confirmation" class="form-label">Confirm new password</label>
      <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
    </div>
  </div>
  <div class="card-footer bg-light d-flex justify-content-end gap-2">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">Save</button>
  </div>
</form>
@endsection
