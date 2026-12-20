@extends('layouts.app')
@section('title', 'Filieres')

@section('content')
@include('partials.header', [
  'title' => 'Filieres',
  'subtitle' => 'Capacity, modules and students of each filiere.',
  'actions' => '<a href="'.route('filieres.create').'" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Filiere</a>',
])

<div class="row g-3">
  @forelse ($filieres as $filiere)
  @php($fill = $filiere->effectif ? min(100, round(100 * $filiere->inscriptions_count / $filiere->effectif)) : 0)
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="badge bg-primary-subtle text-primary-emphasis fs-6">{{ $filiere->codefiliere }}</span>
          @include('partials.actions', ['edit' => route('filieres.edit', $filiere), 'destroy' => route('filieres.destroy', $filiere), 'label' => $filiere->codefiliere.' with its inscriptions, modules and notes'])
        </div>
        <a href="{{ route('filieres.show', $filiere) }}" class="h6 d-block text-decoration-none text-body mb-3">{{ $filiere->libelle }}</a>
        <div class="d-flex align-items-center gap-2">
          <div class="progress flex-grow-1" style="height: 6px"><div class="progress-bar {{ $fill >= 90 ? 'bg-warning' : '' }}" style="width: {{ $fill }}%"></div></div>
          <small class="text-secondary">{{ $filiere->inscriptions_count }} / {{ $filiere->effectif }}</small>
        </div>
      </div>
      <div class="card-footer bg-white d-flex gap-3 small text-secondary">
        <span><i class="bi bi-people me-1"></i>{{ $filiere->inscriptions_count }} students</span>
        <span><i class="bi bi-book me-1"></i>{{ $filiere->modules_count }} modules</span>
        <a href="{{ route('filieres.show', $filiere) }}" class="ms-auto text-decoration-none">PV <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  @empty
  <div class="col-12"><div class="card"><div class="card-body text-center text-secondary py-5">No filieres yet.</div></div></div>
  @endforelse
</div>
@endsection
