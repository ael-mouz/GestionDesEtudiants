@csrf
<div class="card-body">
  <div class="d-flex align-items-center gap-3 mb-4 pb-4 border-bottom">
    <img id="photo-preview" src="{{ $etudiant->photo_url ?? '' }}" alt="" class="avatar {{ $etudiant->photo_url ? '' : 'd-none' }}" style="width:80px;height:80px">
    <div class="flex-grow-1">
      <label for="photo" class="form-label">Photo</label>
      <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*" data-preview="photo-preview">
      @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <div class="form-text">JPG, PNG or WEBP, up to 2 MB.</div>
    </div>
  </div>
  <div class="row g-3">
    @foreach ([['prenom', 'Prénom', 'text'], ['nom', 'Nom', 'text'], ['cne', 'CNE', 'text'], ['email', 'Email', 'email'], ['datenaissance', 'Date de naissance', 'date'], ['ville', 'Ville', 'text']] as [$field, $label, $type])
    <div class="col-md-6">
      <label for="{{ $field }}" class="form-label">{{ $label }}</label>
      <input type="{{ $type }}" class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}"
        value="{{ old($field, $field === 'datenaissance' ? $etudiant->datenaissance?->format('Y-m-d') : $etudiant->$field) }}" {{ $field === 'ville' ? '' : 'required' }}>
      @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @endforeach
    <div class="col-12">
      <label for="cv" class="form-label">CV (PDF)</label>
      <input type="file" class="form-control @error('cv') is-invalid @enderror" id="cv" name="cv" accept="application/pdf">
      @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
      @if ($etudiant->cv_url)<div class="form-text">A CV is already on file. <a href="{{ $etudiant->cv_url }}" target="_blank">Open it</a> or upload a new one to replace it.</div>@endif
    </div>
  </div>
</div>
<div class="card-footer bg-light d-flex justify-content-end gap-2">
  <a href="{{ $etudiant->exists ? route('etudiants.show', $etudiant) : route('etudiants.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button type="submit" class="btn btn-primary">{{ $etudiant->exists ? 'Update' : 'Create' }}</button>
</div>
