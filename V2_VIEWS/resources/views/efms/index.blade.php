@extends('layouts.app')
@section('title', 'Notes EFM')

@section('content')
@include('partials.header', [
  'title' => 'Notes EFM',
  'subtitle' => 'Exam notes out of 20. A student passes with a weighted average of 10.',
  'actions' => '<a href="'.route('efms.create').'" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Efm</a>',
])

<div class="card">
  @include('partials.filter', ['name' => 'module_id', 'placeholder' => 'All modules', 'options' => $modules->mapWithKeys(fn ($m) => [$m->id => $m->filiere->codefiliere.' · '.$m->codemodule.' '.$m->libellemodule])])
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Etudiant</th><th>Filiere</th><th>Module</th><th>Coef</th><th>Note</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @forelse ($efms as $efm)
        <tr>
          <td><a href="{{ route('etudiants.show', $efm->etudiant) }}" class="text-decoration-none fw-medium">{{ $efm->etudiant->nom_complet }}</a></td>
          <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $efm->module->filiere->codefiliere }}</span></td>
          <td><code class="me-1">{{ $efm->module->codemodule }}</code>{{ $efm->module->libellemodule }}</td>
          <td>× {{ $efm->module->coef }}</td>
          <td>@include('partials.note', ['note' => $efm->note])</td>
          <td>@include('partials.actions', ['edit' => route('efms.edit', $efm), 'destroy' => route('efms.destroy', $efm), 'label' => 'this note'])</td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-secondary py-5">No notes yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if ($efms->hasPages())<div class="card-footer bg-white">{{ $efms->links() }}</div>@endif
</div>
@endsection
