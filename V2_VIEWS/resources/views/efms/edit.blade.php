@extends('layouts.app')
@section('title', 'Edit Efm')

@section('content')
@include('partials.header', ['title' => 'Edit Efm'])
<form action="{{ route('efms.update', $efm) }}" method="POST" class="card" style="max-width: 720px">
  @method('PUT')
  @include('efms._form')
</form>
@endsection
