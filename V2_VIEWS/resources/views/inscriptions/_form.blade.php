@csrf
<div class="card-body row g-3">
  <div class="col-12">
    <label for="etudiant_id" class="form-label">Etudiant</label>
    <select class="form-select @error('etudiant_id') is-invalid @enderror" id="etudiant_id" name="etudiant_id" required>
      <option value="">Select a student</option>
      @foreach ($etudiants as $etudiant)
      <option value="{{ $etudiant->id }}" @selected(old('etudiant_id', $inscription->etudiant_id ?? request('etudiant_id')) == $etudiant->id)>{{ $etudiant->nom_complet }} ({{ $etudiant->cne }})</option>
      @endforeach
    </select>
    @error('etudiant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-8">
    <label for="filiere_id" class="form-label">Filiere</label>
    <select class="form-select @error('filiere_id') is-invalid @enderror" id="filiere_id" name="filiere_id" required>
      <option value="">Select a filiere</option>
      @foreach ($filieres as $filiere)
      <option value="{{ $filiere->id }}" @selected(old('filiere_id', $inscription->filiere_id ?? request('filiere_id')) == $filiere->id)>{{ $filiere->codefiliere }} · {{ $filiere->libelle }} ({{ $filiere->inscriptions_count }}/{{ $filiere->effectif }})</option>
      @endforeach
    </select>
    @error('filiere_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4">
    <label for="dateinscription" class="form-label">Date d'inscription</label>
    <input type="date" class="form-control @error('dateinscription') is-invalid @enderror" id="dateinscription" name="dateinscription" value="{{ old('dateinscription', $inscription->dateinscription?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
    @error('dateinscription')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>
<div class="card-footer bg-light d-flex justify-content-end gap-2">
  <a href="{{ route('inscriptions.index') }}" class="btn btn-outline-secondary">Cancel</a>
  <button type="submit" class="btn btn-primary">{{ $inscription->exists ? 'Update' : 'Create' }}</button>
</div>
