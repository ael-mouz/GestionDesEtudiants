@extends('layouts.app')
@section('title', 'Edit Filiere')

@section('content')
@include('partials.header', ['title' => 'Edit '.$filiere->codefiliere])
<form action="{{ route('filieres.update', $filiere) }}" method="POST" class="card" style="max-width: 720px">
  @method('PUT')
  @include('filieres._form')
</form>
@endsection
