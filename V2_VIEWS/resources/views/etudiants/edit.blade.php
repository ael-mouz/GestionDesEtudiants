@extends('layouts.app')
@section('title', 'Edit Etudiant')

@section('content')
@include('partials.header', ['title' => 'Edit '.$etudiant->nom_complet])

<form action="{{ route('etudiants.update', $etudiant) }}" method="POST" enctype="multipart/form-data" class="card" style="max-width: 820px">
  @method('PUT')
  @include('etudiants._form')
</form>
@endsection
