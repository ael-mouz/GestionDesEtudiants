@extends('layouts.app')
@section('title', 'Create Filiere')

@section('content')
@include('partials.header', ['title' => 'Create Filiere'])
<form action="{{ route('filieres.store') }}" method="POST" class="card" style="max-width: 720px">
  @include('filieres._form', ['filiere' => new \App\Models\Filiere()])
</form>
@endsection
