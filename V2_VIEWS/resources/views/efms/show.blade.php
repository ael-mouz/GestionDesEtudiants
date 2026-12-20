@extends('layouts.app')
@section('title', 'Efm')

@section('content')
@include('partials.header', ['title' => 'Note EFM #'.$efm->id])
<div class="card" style="max-width: 640px">
  <ul class="list-group list-group-flush">
    <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Etudiant</span><a href="{{ route('etudiants.show', $efm->etudiant) }}">{{ $efm->etudiant->nom_complet }}</a></li>
    <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Filiere</span><span>{{ $efm->module->filiere->codefiliere }}</span></li>
    <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Module</span><span>{{ $efm->module->codemodule }} {{ $efm->module->libellemodule }} (coef {{ $efm->module->coef }})</span></li>
    <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Note</span>@include('partials.note', ['note' => $efm->note])</li>
  </ul>
  <div class="card-footer bg-light d-flex justify-content-end gap-2">
    <a href="{{ route('efms.index') }}" class="btn btn-outline-secondary">Back</a>
    <a href="{{ route('efms.edit', $efm) }}" class="btn btn-primary">Edit</a>
  </div>
</div>
@endsection
