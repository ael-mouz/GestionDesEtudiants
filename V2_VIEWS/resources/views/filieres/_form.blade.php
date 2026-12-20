@csrf
<div class="card-body row g-3">
  <div class="col-md-4">
    <label for="codefiliere" class="form-label">Code</label>
    <input type="text" class="form-control @error('codefiliere') is-invalid @enderror" id="codefiliere" name="codefiliere" value="{{ old('codefiliere', $filiere->codefiliere) }}" placeholder="DDOFS" required>
    @error('codefiliere')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-8">
    <label for="libelle" class="form-label">Libellé</label>
    <input type="text" class="form-control @error('libelle') is-invalid @enderror" id="libelle" name="libelle" value="{{ old('libelle', $filiere->libelle) }}" required>
    @error('libelle')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4">
    <label for="effectif" class="form-label">Effectif (capacity)</label>
    <input type="number" min="1" max="1000" class="form-control @error('effectif') is-invalid @enderror" id="effectif" name="effectif" value="{{ old('effectif', $filiere->effectif ?? 30) }}" required>
    @error('effectif')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="card-footer bg-light d-flex justify-content-end gap-2">
  <a href="{{ route('filieres.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button type="submit" class="btn btn-primary">{{ $filiere->exists ? 'Update' : 'Create' }}</button>
</div>
