<div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $categorie->nom) }}"
           class="form-control @error('nom') is-invalid @enderror" required>
    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="couleur" class="form-label">Couleur (hexadécimale)</label>
    <input type="text" id="couleur" name="couleur" value="{{ old('couleur', $categorie->couleur ?? '#6B7280') }}"
           pattern="#[0-9A-Fa-f]{6}" placeholder="#RRGGBB"
           class="form-control @error('couleur') is-invalid @enderror" required>
    @error('couleur') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
