@extends('layouts.app')
@section('title', 'Add User')

@section('content')
@include('partials.header', ['title' => 'Add User', 'subtitle' => 'The new account can sign in here and get an API token.'])
<form action="{{ route('users.store') }}" method="POST" class="card" style="max-width: 720px">
  @csrf
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label for="name" class="form-label">Name</label>
      <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password" required>
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label for="password_confirmation" class="form-label">Confirm password</label>
      <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
    </div>
  </div>
  <div class="card-footer bg-light d-flex justify-content-end gap-2">
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">Create</button>
  </div>
</form>
@endsection
