@extends('layouts.app')
@section('title', 'Inscriptions')

@section('content')
@include('partials.header', [
  'title' => 'Inscriptions',
  'subtitle' => 'Which student is enrolled in which filiere.',
  'actions' => '<a href="'.route('inscriptions.create').'" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Inscription</a>',
])

<div class="card">
  @include('partials.filter', ['name' => 'filiere_id', 'placeholder' => 'All filieres', 'options' => $filieres->pluck('codefiliere', 'id')])
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Etudiant</th><th>Filiere</th><th>Date d'inscription</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @forelse ($inscriptions as $inscription)
        <tr>
          <td><a href="{{ route('etudiants.show', $inscription->etudiant) }}" class="d-flex align-items-center gap-2 text-decoration-none text-body">@include('partials.avatar', ['etudiant' => $inscription->etudiant])<span class="fw-medium">{{ $inscription->etudiant->nom_complet }}</span></a></td>
          <td><span class="badge bg-primary-subtle text-primary-emphasis me-1">{{ $inscription->filiere->codefiliere }}</span>{{ $inscription->filiere->libelle }}</td>
          <td>{{ $inscription->dateinscription->format('d/m/Y') }}</td>
          <td>@include('partials.actions', ['edit' => route('inscriptions.edit', $inscription), 'destroy' => route('inscriptions.destroy', $inscription), 'label' => 'this inscription'])</td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-secondary py-5">No inscriptions yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($inscriptions->hasPages())<div class="card-footer bg-white">{{ $inscriptions->links() }}</div>@endif
</div>
@endsection
