@extends('layouts.app')
@section('title', 'Modules')

@section('content')
@include('partials.header', [
  'title' => 'Modules',
  'subtitle' => 'Modules of each filiere and their coefficient.',
  'actions' => '<a href="'.route('modules.create').'" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Module</a>',
])

<div class="card">
  @include('partials.filter', ['name' => 'filiere_id', 'placeholder' => 'All filieres', 'options' => $filieres->pluck('codefiliere', 'id')])
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Code</th><th>Libellé</th><th>Filiere</th><th>Coef</th><th>Notes</th><th>Moyenne</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @forelse ($modules as $module)
        <tr>
          <td><code>{{ $module->codemodule }}</code></td>
          <td class="fw-medium">{{ $module->libellemodule }}</td>
          <td><a href="{{ route('filieres.show', $module->filiere) }}" class="badge bg-primary-subtle text-primary-emphasis text-decoration-none">{{ $module->filiere->codefiliere }}</a></td>
          <td>× {{ $module->coef }}</td>
          <td><a href="{{ route('efms.index', ['module_id' => $module->id]) }}">{{ $module->efms_count }}</a></td>
          <td>@include('partials.note', ['note' => $module->efms_avg_note !== null ? round($module->efms_avg_note, 2) : null])</td>
          <td>@include('partials.actions', ['edit' => route('modules.edit', $module), 'destroy' => route('modules.destroy', $module), 'label' => $module->codemodule.' and its notes'])</td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-secondary py-5">No modules yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
