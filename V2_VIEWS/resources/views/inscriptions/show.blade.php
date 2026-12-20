@extends('layouts.app')
@section('title', 'Inscription')

@section('content')
@include('partials.header', ['title' => 'Inscription #'.$inscription->id])
<div class="card" style="max-width: 640px">
  <ul class="list-group list-group-flush">
    <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Etudiant</span><a href="{{ route('etudiants.show', $inscription->etudiant) }}">{{ $inscription->etudiant->nom_complet }}</a></li>
    <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Filiere</span><a href="{{ route('filieres.show', $inscription->filiere) }}">{{ $inscription->filiere->codefiliere }} · {{ $inscription->filiere->libelle }}</a></li>
    <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Date d'inscription</span><span>{{ $inscription->dateinscription->format('d/m/Y') }}</span></li>
  </ul>
  <div class="card-footer bg-light d-flex justify-content-end gap-2">
    <a href="{{ route('inscriptions.index') }}" class="btn btn-outline-secondary">Back</a>
    <a href="{{ route('inscriptions.edit', $inscription) }}" class="btn btn-primary">Edit</a>
  </div>
</div>
@endsection
