@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@include('partials.header', ['title' => 'Dashboard', 'subtitle' => 'Overview of students, filieres and results.'])

@php
  $cards = [
    ['Etudiants', $stats['totaux']['etudiants'], 'bi-people', 'primary', route('etudiants.index')],
    ['Filieres', $stats['totaux']['filieres'], 'bi-mortarboard', 'info', route('filieres.index')],
    ['Moyenne generale', $stats['moyenne_generale'] !== null ? number_format($stats['moyenne_generale'], 2).' / 20' : '—', 'bi-graph-up', 'warning', null],
    ['Taux de reussite', $stats['taux_reussite'] !== null ? $stats['taux_reussite'].' %' : '—', 'bi-award', 'success', null],
  ];
@endphp
<div class="row g-3 mb-4">
  @foreach ($cards as [$label, $value, $icon, $color, $href])
  <div class="col-sm-6 col-xl-3">
    <div class="card h-100 {{ $href ? 'position-relative' : '' }}">
      <div class="card-body d-flex align-items-center gap-3">
        <span class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}-emphasis"><i class="bi {{ $icon }}"></i></span>
        <div><div class="text-secondary small">{{ $label }}</div><div class="fs-4 fw-bold">{{ $value }}</div></div>
        @if ($href)<a href="{{ $href }}" class="stretched-link"></a>@endif
      </div>
    </div>
  </div>
  @endforeach
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between"><span>Filieres</span><a href="{{ route('filieres.index') }}" class="small text-decoration-none">View all</a></div>
      <div class="list-group list-group-flush">
        @forelse ($stats['filieres'] as $f)
        @php($fill = $f['effectif'] ? min(100, round(100 * $f['inscrits'] / $f['effectif'])) : 0)
        <a href="{{ route('filieres.show', $f['id']) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
          <span class="badge text-bg-light border" style="width: 70px">{{ $f['codefiliere'] }}</span>
          <div class="flex-grow-1">
            <div class="fw-medium">{{ $f['libelle'] }}</div>
            <div class="d-flex align-items-center gap-2 mt-1">
              <div class="progress flex-grow-1" style="height: 6px"><div class="progress-bar" style="width: {{ $fill }}%"></div></div>
              <small class="text-secondary" style="width: 60px">{{ $f['inscrits'] }} / {{ $f['effectif'] }}</small>
            </div>
          </div>
          @include('partials.note', ['note' => $f['moyenne']])
        </a>
        @empty
        <div class="p-4 text-center text-secondary">No filieres yet.</div>
        @endforelse
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">Quick actions</div>
      <div class="card-body d-grid gap-2">
        <a href="{{ route('etudiants.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Add a student</a>
        <a href="{{ route('inscriptions.create') }}" class="btn btn-outline-secondary"><i class="bi bi-journal-plus me-2"></i>New inscription</a>
        <a href="{{ route('efms.create') }}" class="btn btn-outline-secondary"><i class="bi bi-clipboard-plus me-2"></i>Add an EFM note</a>
        <hr>
        <div class="d-flex justify-content-between small"><span class="text-secondary">Inscriptions</span><strong>{{ $stats['totaux']['inscriptions'] }}</strong></div>
        <div class="d-flex justify-content-between small"><span class="text-secondary">Modules</span><strong>{{ $stats['totaux']['modules'] }}</strong></div>
        <div class="d-flex justify-content-between small"><span class="text-secondary">EFM notes</span><strong>{{ $stats['totaux']['efms'] }}</strong></div>
      </div>
    </div>
  </div>
</div>
@endsection
