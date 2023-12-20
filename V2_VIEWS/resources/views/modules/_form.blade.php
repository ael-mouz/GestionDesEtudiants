@csrf
<div class="card-body row g-3">
  <div class="col-12">
    <label for="filiere_id" class="form-label">Filiere</label>
    <select class="form-select @error('filiere_id') is-invalid @enderror" id="filiere_id" name="filiere_id" required>
      <option value="">Select a filiere</option>
      @foreach ($filieres as $filiere)
      <option value="{{ $filiere->id }}" @selected(old('filiere_id', $module->filiere_id) == $filiere->id)>{{ $filiere->codefiliere }} · {{ $filiere->libelle }}</option>
      @endforeach
    </select>
    @error('filiere_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4">
    <label for="codemodule" class="form-label">Code module</label>
    <input type="text" class="form-control @error('codemodule') is-invalid @enderror" id="codemodule" name="codemodule" value="{{ old('codemodule', $module->codemodule) }}" placeholder="M101" required>
    @error('codemodule')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label for="libellemodule" class="form-label">Libellé</label>
    <input type="text" class="form-control @error('libellemodule') is-invalid @enderror" id="libellemodule" name="libellemodule" value="{{ old('libellemodule', $module->libellemodule) }}" required>
    @error('libellemodule')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-2">
    <label for="coef" class="form-label">Coef</label>
    <input type="number" min="1" max="10" class="form-control @error('coef') is-invalid @enderror" id="coef" name="coef" value="{{ old('coef', $module->coef ?? 1) }}" required>
    @error('coef')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="card-footer bg-light d-flex justify-content-end gap-2">
  <a href="{{ route('modules.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button type="submit" class="btn btn-primary">{{ $module->exists ? 'Update' : 'Create' }}</button>
</div>
