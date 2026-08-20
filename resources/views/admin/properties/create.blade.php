@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dashboard.css'])

@section('content')
<div class="content">
    <!-- En-tête de la page -->
    <div class="page-head">
        <div>
            <span class="eyebrow">Gestion des biens</span>
            <h2>Créer un nouveau bien</h2>
            <p>Renseignez les informations du bien à ajouter au dossier</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.properties.index') }}" class="btn-outline-ledger">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
        </div>
    </div>

    <!-- Formulaire -->
    <div class="dossier-card">
        <div class="card-header-custom">
            <h3><i class="fas fa-plus-circle me-2" style="color: var(--brass);"></i> Nouveau bien</h3>
            <div class="filter-pills">
                <span class="filter-pill active">Informations générales</span>
                <span class="filter-pill">Détails</span>
                <span class="filter-pill">Images</span>
            </div>
        </div>
        
        <div class="card-body" style="padding: 24px;">
            <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Colonne gauche -->
                    <div class="col-md-6">
                        <!-- Titre -->
                        <div class="form-group mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-tag me-1" style="color: var(--brass);"></i> Titre du bien
                            </label>
                            <input type="text" name="title" id="title" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   placeholder="Ex: Appartement F2 Antanimena" 
                                   value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Type -->
                        <div class="form-group mb-3">
                            <label for="type" class="form-label">
                                <i class="fas fa-building me-1" style="color: var(--brass);"></i> Type de bien
                            </label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="">Sélectionnez un type</option>
                                <option value="appartement" {{ old('type') == 'appartement' ? 'selected' : '' }}>Appartement</option>
                                <option value="maison" {{ old('type') == 'maison' ? 'selected' : '' }}>Maison</option>
                                <option value="terrain" {{ old('type') == 'terrain' ? 'selected' : '' }}>Terrain</option>
                                <option value="bureau" {{ old('type') == 'bureau' ? 'selected' : '' }}>Bureau</option>
                                <option value="commerce" {{ old('type') == 'commerce' ? 'selected' : '' }}>Commerce</option>
                                <option value="entrepot" {{ old('type') == 'entrepot' ? 'selected' : '' }}>Entrepôt</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Statut -->
                        <div class="form-group mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-circle me-1" style="color: var(--brass);"></i> Statut
                            </label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="">Sélectionnez un statut</option>
                                <option value="disponible" {{ old('status') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                <option value="loue" {{ old('status') == 'loue' ? 'selected' : '' }}>Loué</option>
                                <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="indisponible" {{ old('status') == 'indisponible' ? 'selected' : '' }}>Indisponible</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Adresse -->
                        <div class="form-group mb-3">
                            <label for="address" class="form-label">
                                <i class="fas fa-map-marker-alt me-1" style="color: var(--brass);"></i> Adresse
                            </label>
                            <input type="text" name="address" id="address" 
                                   class="form-control @error('address') is-invalid @enderror" 
                                   placeholder="Ex: 123 Rue Ravoninahitriniarivo, Antananarivo" 
                                   value="{{ old('address') }}" required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Montant du loyer -->
                        <div class="form-group mb-3">
                            <label for="rent_amount" class="form-label">
                                <i class="fas fa-money-bill-wave me-1" style="color: var(--brass);"></i> Montant du loyer
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: var(--paper-dim); border: 1px solid var(--line); border-right: none;">Ar</span>
                                <input type="number" name="rent_amount" id="rent_amount" 
                                       class="form-control @error('rent_amount') is-invalid @enderror" 
                                       placeholder="0" step="0.01" 
                                       value="{{ old('rent_amount') }}" required>
                            </div>
                            @error('rent_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Colonne droite -->
                    <div class="col-md-6">
                        <!-- Surface -->
                        <div class="form-group mb-3">
                            <label for="surface_m2" class="form-label">
                                <i class="fas fa-ruler-combined me-1" style="color: var(--brass);"></i> Surface
                            </label>
                            <div class="input-group">
                                <input type="number" name="surface_m2" id="surface_m2" 
                                       class="form-control @error('surface_m2') is-invalid @enderror" 
                                       placeholder="0" step="0.01" 
                                       value="{{ old('surface_m2') }}">
                                <span class="input-group-text" style="background: var(--paper-dim); border: 1px solid var(--line); border-left: none;">m²</span>
                            </div>
                            @error('surface_m2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pièces -->
                        <div class="form-group mb-3">
                            <label for="rooms" class="form-label">
                                <i class="fas fa-door-open me-1" style="color: var(--brass);"></i> Nombre de pièces
                            </label>
                            <input type="number" name="rooms" id="rooms" 
                                   class="form-control @error('rooms') is-invalid @enderror" 
                                   placeholder="Ex: 3" 
                                   value="{{ old('rooms') }}">
                            @error('rooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Propriétaire -->
                        <div class="form-group mb-3">
                            <label for="owner_id" class="form-label">
                                <i class="fas fa-user me-1" style="color: var(--brass);"></i> Propriétaire
                            </label>
                            <select name="owner_id" id="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                                <option value="">Sélectionnez un propriétaire</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                        {{ $owner->first_name }} {{ $owner->last_name }}
                                        @if($owner->email) - {{ $owner->email }} @endif
                                        @if($owner->phone) - {{ $owner->phone }} @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($owners->isEmpty())
                                <div class="mt-2" style="color: var(--wait);">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Aucun propriétaire disponible. 
                                    <a href="{{ route('admin.dashboard') }}#owners" style="color: var(--brass); text-decoration: underline;">
                                        Créez un propriétaire
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="form-group mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-1" style="color: var(--brass);"></i> Description
                            </label>
                            <textarea name="description" id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" placeholder="Décrivez le bien en détail...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image -->
                        <div class="form-group mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image me-1" style="color: var(--brass);"></i> Image principale
                            </label>
                            <input type="file" name="image" id="image" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   accept="image/*"
                                   style="padding: 8px;">
                            <small style="color: var(--off); font-size: 11px; margin-top: 4px; display: block;">
                                Formats acceptés : JPG, PNG, GIF (max 2MB)
                            </small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div style="border-top: 1px solid var(--line); padding-top: 20px; margin-top: 10px;">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.properties.index') }}" class="btn-outline-ledger">
                            <i class="fas fa-times me-1"></i> Annuler
                        </a>
                        <button type="submit" class="btn-brass">
                            <i class="fas fa-save me-1"></i> Créer le bien
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
