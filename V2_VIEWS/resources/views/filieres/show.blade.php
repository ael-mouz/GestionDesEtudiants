@extends('layouts.app')
@section('title', $filiere->codefiliere)

@section('content')
@include('partials.header', [
  'title' => $filiere->codefiliere.' · '.$filiere->libelle,
  'subtitle' => 'PV: weighted averages, ranking and decision of every student.',
  'actions' => '<button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i>Print PV</button>'
    .'<a href="'.route('modules.create').'" class="btn btn-outline-secondary"><i class="bi bi-plus-lg me-1"></i>Module</a>'
    .'<a href="'.route('filieres.edit', $filiere).'" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit</a>',
])

@php($r = $pv['resume'])
<div class="row g-3 mb-4">
  @foreach ([['Inscrits', $r['inscrits'].' / '.$filiere->effectif, 'bi-people', 'primary'], ['Moyenne de la classe', $r['moyenne'] !== null ? number_format($r['moyenne'], 2) : '—', 'bi-graph-up', 'warning'], ['Meilleure moyenne', $r['max'] !== null ? number_format($r['max'], 2) : '—', 'bi-trophy', 'success'], ['Admis', $r['admis'].' / '.$r['notes'], 'bi-award', 'info']] as [$label, $value, $icon, $color])
  <div class="col-sm-6 col-xl-3">
    <div class="card"><div class="card-body d-flex align-items-center gap-3">
      <span class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}-emphasis"><i class="bi {{ $icon }}"></i></span>
      <div><div class="text-secondary small">{{ $label }}</div><div class="fs-4 fw-bold">{{ $value }}</div></div>
    </div></div>
  </div>
  @endforeach
</div>

<div class="card">
  <div class="card-header">
    Résultats
    <div class="small text-secondary fw-normal">
      @forelse ($pv['modules'] as $m){{ $m['codemodule'] }}: {{ $m['libellemodule'] }} (coef {{ $m['coef'] }})@if (! $loop->last) · @endif @empty No modules yet. @endforelse
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Rang</th><th>Etudiant</th>
          @foreach ($pv['modules'] as $m)<th class="text-center">{{ $m['codemodule'] }}</th>@endforeach
          <th class="text-center">Moyenne</th><th>Décision</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pv['etudiants'] as $ligne)
        <tr>
          <td class="fw-bold">{{ $ligne['rang'] ?? '—' }}</td>
          <td><a href="{{ route('etudiants.show', $ligne['etudiant']['id']) }}" class="text-decoration-none fw-medium">{{ $ligne['etudiant']['prenom'] }} {{ $ligne['etudiant']['nom'] }}</a><div class="small text-secondary"><code>{{ $ligne['etudiant']['cne'] }}</code></div></td>
          @foreach ($pv['modules'] as $m)<td class="text-center">@include('partials.note', ['note' => $ligne['notes'][$m['codemodule']]])</td>@endforeach
          <td class="text-center">@include('partials.note', ['note' => $ligne['moyenne']])</td>
          <td>@include('partials.decision', ['decision' => $ligne['decision']])</td>
        </tr>
        @empty
        <tr><td colspan="{{ count($pv['modules']) + 4 }}" class="text-center text-secondary py-5">No students enrolled yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
