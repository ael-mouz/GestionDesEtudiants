@extends('layouts.app')
@section('title', 'Etudiants')

@section('content')
@include('partials.header', [
  'title' => 'Etudiants',
  'subtitle' => $etudiants->total().' students registered',
  'actions' => '<a href="'.route('etudiants.create').'" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Etudiant</a>',
])

<div class="card">
  @include('partials.filter', ['search' => 'Name, CNE or email', 'name' => 'filiere_id', 'placeholder' => 'All filieres', 'options' => $filieres->pluck('codefiliere', 'id')])
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Etudiant</th><th>CNE</th><th>Ville</th><th>Date de naissance</th><th>Filieres</th><th>CV</th><th class="text-end">Actions</th></tr>
      </thead>
      <tbody>
        @forelse ($etudiants as $etudiant)
        <tr>
          <td>
            <a href="{{ route('etudiants.show', $etudiant) }}" class="d-flex align-items-center gap-2 text-decoration-none text-body">
              @include('partials.avatar')
              <span><span class="d-block fw-medium">{{ $etudiant->nom_complet }}</span><small class="text-secondary">{{ $etudiant->email }}</small></span>
            </a>
          </td>
          <td><code>{{ $etudiant->cne }}</code></td>
          <td>{{ $etudiant->ville ?? '—' }}</td>
          <td>{{ $etudiant->datenaissance->format('d/m/Y') }}</td>
          <td>
            @forelse ($etudiant->filieres as $filiere)
            <span class="badge bg-primary-subtle text-primary-emphasis">{{ $filiere->codefiliere }}</span>
            @empty
            <small class="text-secondary">Not enrolled</small>
            @endforelse
          </td>
          <td>@if ($etudiant->cv_url)<a href="{{ $etudiant->cv_url }}" target="_blank"><i class="bi bi-file-earmark-pdf text-danger fs-5"></i></a>@else<span class="text-secondary">—</span>@endif</td>
          <td>@include('partials.actions', ['show' => route('etudiants.show', $etudiant), 'edit' => route('etudiants.edit', $etudiant), 'destroy' => route('etudiants.destroy', $etudiant), 'label' => $etudiant->nom_complet])</td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-secondary py-5"><i class="bi bi-people fs-1 d-block mb-2"></i>No students found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($etudiants->hasPages())<div class="card-footer bg-white">{{ $etudiants->links() }}</div>@endif
</div>
@endsection
