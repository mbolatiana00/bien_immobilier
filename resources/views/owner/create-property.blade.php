@extends('layouts.owner')

@section('content')
<div class="ledger-page">

  <div class="ledger-header">
    <div>
      <span class="auth-eyebrow">Nouveau bien</span>
      <h1>Enregistrer un bien immobilier</h1>
      <p>Renseignez les informations du bien à ajouter au registre.</p>
    </div>
    <a href="{{ url('/owner/properties') }}" class="btn btn-outline-brass">
      <i class="bi bi-arrow-left"></i> Retour à mes biens
    </a>
  </div>

  @if ($errors->any())
    <div class="alert-ledger">
      <i class="bi bi-exclamation-triangle"></i>
      <span>{{ $errors->first() }}</span>
    </div>
  @endif

  <div class="ledger-card">
    <form action="{{ url('/owner/properties') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="row g-3">

        <!-- Titre -->
        <div class="col-md-8">
          <label class="form-label">Titre de l'annonce <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                 placeholder="Ex : Villa 3 chambres à Ambatobe" value="{{ old('title') }}" required>
          @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Type de bien -->
        <div class="col-md-4">
          <label class="form-label">Type de bien <span class="text-danger">*</span></label>
          <select name="type" class="form-control @error('type') is-invalid @enderror" required>
            <option value="" disabled {{ old('type') ? '' : 'selected' }}>Choisir...</option>
            <option value="villa" {{ old('type') == 'villa' ? 'selected' : '' }}>Villa</option>
            <option value="appartement" {{ old('type') == 'appartement' ? 'selected' : '' }}>Appartement</option>
            <option value="terrain" {{ old('type') == 'terrain' ? 'selected' : '' }}>Terrain</option>
            <option value="bureau" {{ old('type') == 'bureau' ? 'selected' : '' }}>Bureau / Local commercial</option>
          </select>
          @error('type') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Adresse -->
        <div class="col-md-8">
          <label class="form-label">Adresse <span class="text-danger">*</span></label>
          <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                 placeholder="Ex : Lot II M 12 Ambatobe" value="{{ old('address') }}" required>
          @error('address') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Commune -->
        <div class="col-md-4">
          <label class="form-label">Commune <span class="text-danger">*</span></label>
          <input type="text" name="commune" class="form-control @error('commune') is-invalid @enderror"
                 placeholder="Ex : Antananarivo Renivohitra" value="{{ old('commune') }}" required>
          @error('commune') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Surface -->
        <div class="col-md-4">
          <label class="form-label">Surface (m²) <span class="text-danger">*</span></label>
          <input type="number" step="0.01" name="surface" class="form-control @error('surface') is-invalid @enderror"
                 placeholder="Ex : 150" value="{{ old('surface') }}" required>
          @error('surface') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Chambres -->
        <div class="col-md-4">
          <label class="form-label">Nombre de chambres</label>
          <input type="number" name="rooms" class="form-control @error('rooms') is-invalid @enderror"
                 placeholder="Ex : 3" value="{{ old('rooms') }}">
          @error('rooms') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Prix -->
        <div class="col-md-4">
          <label class="form-label">Prix (Ar) <span class="text-danger">*</span></label>
          <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
                 placeholder="Ex : 250000000" value="{{ old('price') }}" required>
          @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Statut -->
        <div class="col-md-6">
          <label class="form-label">Statut <span class="text-danger">*</span></label>
          <select name="status" class="form-control @error('status') is-invalid @enderror" required>
            <option value="a_vendre" {{ old('status') == 'a_vendre' ? 'selected' : '' }}>À vendre</option>
            <option value="a_louer" {{ old('status') == 'a_louer' ? 'selected' : '' }}>À louer</option>
          </select>
          @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Photo -->
        <div class="col-md-6">
          <label class="form-label">Photo principale</label>
          <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
          @error('photo') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <!-- Description -->
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                    placeholder="Décrivez le bien : état, dépendances, particularités...">{{ old('description') }}</textarea>
          @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

      </div>

      <div class="ledger-actions">
        <a href="{{ url('/owner/properties') }}" class="btn btn-outline-brass">Annuler</a>
        <button type="submit" class="btn btn-brass">
          <i class="bi bi-check2-circle me-1"></i> Enregistrer le bien
        </button>
      </div>

    </form>
  </div>

</div>
@endsection