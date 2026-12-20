@csrf
<div class="card-body row g-3">
  <div class="col-12">
    <label for="etudiant_id" class="form-label">Etudiant</label>
    <select class="form-select @error('etudiant_id') is-invalid @enderror" id="etudiant_id" name="etudiant_id" required>
      <option value="">Select a student</option>
      @foreach ($etudiants as $etudiant)
      <option value="{{ $etudiant->id }}" @selected(old('etudiant_id', $efm->etudiant_id) == $etudiant->id)>{{ $etudiant->nom_complet }} ({{ $etudiant->cne }})</option>
      @endforeach
    </select>
    @error('etudiant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-8">
    <label for="module_id" class="form-label">Module</label>
    <select class="form-select @error('module_id') is-invalid @enderror" id="module_id" name="module_id" required>
      <option value="">Select a module</option>
      @foreach ($modules as $module)
      <option value="{{ $module->id }}" @selected(old('module_id', $efm->module_id) == $module->id)>{{ $module->filiere->codefiliere }} · {{ $module->codemodule }} {{ $module->libellemodule }} (coef {{ $module->coef }})</option>
      @endforeach
    </select>
    @error('module_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4">
    <label for="note" class="form-label">Note / 20</label>
    <input type="number" step="0.01" min="0" max="20" class="form-control @error('note') is-invalid @enderror" id="note" name="note" value="{{ old('note', $efm->note) }}" required>
    @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="card-footer bg-light d-flex justify-content-end gap-2">
  <a href="{{ route('efms.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button type="submit" class="btn btn-primary">{{ $efm->exists ? 'Update' : 'Create' }}</button>
</div>
