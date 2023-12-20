@extends('layouts.app')
@section('title', 'Create Etudiant')

@section('content')
@include('partials.header', ['title' => 'Create Etudiant', 'subtitle' => 'Photo and CV are optional.'])

<form action="{{ route('etudiants.store') }}" method="POST" enctype="multipart/form-data" class="card" style="max-width: 820px">
  @include('etudiants._form', ['etudiant' => new \App\Models\Etudiant()])
</form>
@endsection
