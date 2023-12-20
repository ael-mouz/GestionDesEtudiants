@extends('layouts.app')
@section('title', 'Edit Inscription')

@section('content')
@include('partials.header', ['title' => 'Edit Inscription'])
<form action="{{ route('inscriptions.update', $inscription) }}" method="POST" class="card" style="max-width: 720px">
  @method('PUT')
  @include('inscriptions._form')
</form>
@endsection
