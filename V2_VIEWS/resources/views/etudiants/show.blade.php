@extends('layouts.app')
@section('title', $etudiant->nom_complet)

@section('content')
@include('partials.header', [
  'title' => $etudiant->nom_complet,
  'subtitle' => 'Student profile and transcript (relevé de notes)',
  'actions' => '<button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i>Print</button>'
    .'<a href="'.route('etudiants.edit', $etudiant).'" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit</a>',
])

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body text-center pt-4">
        @include('partials.avatar', ['size' => '96px'])
        <h2 class="h5 mt-3 mb-0">{{ $etudiant->nom_complet }}</h2>
        <p class="text-secondary">{{ $etudiant->email }}</p>
      </div>
      <ul class="list-group list-group-flush small">
        <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">CNE</span><code>{{ $etudiant->cne }}</code></li>
        <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Date de naissance</span><span>{{ $etudiant->datenaissance->format('d/m/Y') }} ({{ $etudiant->datenaissance->age }} ans)</span></li>
        <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Ville</span><span>{{ $etudiant->ville ?? '—' }}</span></li>
        <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">CV</span>@if ($etudiant->cv_url)<a href="{{ $etudiant->cv_url }}" target="_blank">Open PDF</a>@else<span class="text-secondary">None</span>@endif</li>
      </ul>
    </div>
  </div>
  <div class="col-lg-8">
    @forelse ($releve as $bloc)
    <div class="card mb-3">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <a href="{{ route('filieres.show', $bloc['filiere']['id']) }}" class="text-decoration-none">{{ $bloc['filiere']['codefiliere'] }} · {{ $bloc['filiere']['libelle'] }}</a>
          <div class="small text-secondary fw-normal">Inscrit le {{ \Illuminate\Support\Carbon::parse($bloc['dateinscription'])->format('d/m/Y') }}</div>
        </div>
        <div class="d-flex align-items-center gap-2"><span class="small text-secondary fw-normal">Moyenne</span>@include('partials.note', ['note' => $bloc['moyenne']])@include('partials.decision', ['decision' => $bloc['decision']])</div>
      </div>
      <table class="table align-middle mb-0">
        <thead><tr><th>Module</th><th>Coef</th><th>Note</th><th class="no-print"></th></tr></thead>
        <tbody>
          @forelse ($bloc['efms'] as $efm)
          <tr>
            <td><code class="me-1">{{ $efm['module']['codemodule'] }}</code>{{ $efm['module']['libellemodule'] }}</td>
            <td>× {{ $efm['module']['coef'] }}</td>
            <td>@include('partials.note', ['note' => $efm['note']])</td>
            <td class="no-print">@include('partials.actions', ['edit' => route('efms.edit', $efm['id']), 'destroy' => route('efms.destroy', $efm['id']), 'label' => 'this note'])</td>
          </tr>
          @empty
          <tr><td colspan="4" class="text-center text-secondary py-4">No EFM notes yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @empty
    <div class="card"><div class="card-body text-center text-secondary py-5">
      <i class="bi bi-journal-x fs-1 d-block mb-2"></i>This student is not enrolled in any filiere yet.
      <div class="mt-3"><a href="{{ route('inscriptions.create') }}" class="btn btn-primary">New inscription</a></div>
    </div></div>
    @endforelse
  </div>
</div>
@endsection
