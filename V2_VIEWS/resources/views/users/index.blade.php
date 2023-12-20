@extends('layouts.app')
@section('title', 'Users')

@section('content')
@include('partials.header', [
  'title' => 'Users',
  'subtitle' => 'Accounts that can sign in to this app and to the API.',
  'actions' => '<a href="'.route('users.create').'" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Add User</a>',
])

@error('user')<div class="alert alert-danger">{{ $message }}</div>@enderror

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Name</th><th>Email</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @foreach ($users as $user)
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
              <span class="fw-medium">{{ $user->name }}</span>
              @if ($user->is(auth()->user()))<span class="badge bg-primary-subtle text-primary-emphasis">You</span>@endif
            </div>
          </td>
          <td>{{ $user->email }}</td>
          <td class="text-secondary">{{ $user->created_at?->format('d/m/Y') }}</td>
          <td>
            <div class="d-flex justify-content-end gap-1">
              @if ($user->is(auth()->user()))
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-light" title="Edit my profile"><i class="bi bi-pencil"></i></a>
              @else
                <form action="{{ route('users.destroy', $user) }}" method="POST" data-confirm="Delete the account {{ $user->email }}?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                </form>
              @endif
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
