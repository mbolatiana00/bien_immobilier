@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dashboard.css'])

@section('content')
<div class="content">
    <!-- En-tête -->
    <div class="page-head">
        <div>
            <span class="eyebrow">Détail du bien</span>
            <h2>{{ $property->title }}</h2>
            <p>Référence #{{ $property->id }} • {{ $property->address }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.properties.edit', $property) }}" class="btn-brass">
                <i class="fas fa-edit me-2"></i> Modifier
            </a>
            <a href="{{ route('admin.properties.index') }}" class="btn-outline-ledger">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <span class="label">Statut</span>
                <div class="value" style="font-size: 20px;">
                    @php
                        $statusClasses = ['disponible' => 'dispo', 'loue' => 'loue', 'maintenance' => 'entretien', 'indisponible' => 'litige'];
                        $statusLabels = ['disponible' => 'Disponible', 'loue' => 'Loué', 'maintenance' => 'Maintenance', 'indisponible' => 'Indisponible'];
                    @endphp
                    <span class="status-pill {{ $statusClasses[$property->status] ?? 'entretien' }}" style="font-size: 16px; padding: 8px 16px;">
                        {{ $statusLabels[$property->status] ?? $property->status }}
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <span class="label">Loyer</span>
                <div class="value">{{ number_format($property->rent_amount, 0, ',', ' ') }} <span style="font-size: 16px; color: var(--off);">Ar</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <span class="label">Surface</span>
                <div class="value">{{ $property->surface_m2 ?? 'N/A' }} <span style="font-size: 16px; color: var(--off);">m²</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <span class="label">Pièces</span>
                <div class="value">{{ $property->rooms ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Colonne gauche -->
        <div class="col-md-8">
            <div class="dossier-card">
                <div class="card-header-custom">
                    <h3><i class="fas fa-info-circle me-2" style="color: var(--brass);"></i> Informations générales</h3>
                </div>
                <div class="card-body" style="padding: 24px;">
                    <div class="row">
                        <div class="col-md-6">
                            <dl style="margin: 0;">
                                <dt style="font-family: 'IBM Plex Mono', monospace; font-size: 10.5px; color: var(--off); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Type</dt>
                                <dd style="font-size: 14px; color: var(--ink); margin-bottom: 12px; font-weight: 500;">{{ ucfirst($property->type) }}</dd>
                                
                                <dt style="font-family: 'IBM Plex Mono', monospace; font-size: 10.5px; color: var(--off); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Adresse</dt>
                                <dd style="font-size: 14px; color: var(--ink); margin-bottom: 12px;">{{ $property->address }}</dd>
                                
                                <dt style="font-family: 'IBM Plex Mono', monospace; font-size: 10.5px; color: var(--off); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Créé le</dt>
                                <dd style="font-size: 14px; color: var(--ink); margin-bottom: 12px;">{{ $property->created_at->format('d/m/Y à H:i') }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl style="margin: 0;">
                                <dt style="font-family: 'IBM Plex Mono', monospace; font-size: 10.5px; color: var(--off); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Propriétaire</dt>
                                <dd style="font-size: 14px; color: var(--ink); margin-bottom: 12px; font-weight: 500;">
                                    {{ $property->owner->first_name ?? 'N/A' }} {{ $property->owner->last_name ?? '' }}
                                    @if($property->owner)
                                        <br><span style="font-size: 12px; color: var(--off); font-weight: 400;">{{ $property->owner->email ?? '' }}</span>
                                    @endif
                                </dd>
                                
                                <dt style="font-family: 'IBM Plex Mono', monospace; font-size: 10.5px; color: var(--off); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Modifié le</dt>
                                <dd style="font-size: 14px; color: var(--ink); margin-bottom: 12px;">{{ $property->updated_at->format('d/m/Y à H:i') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="dossier-card mt-3">
                <div class="card-header-custom">
                    <h3><i class="fas fa-align-left me-2" style="color: var(--brass);"></i> Description</h3>
                </div>
                <div class="card-body" style="padding: 24px;">
                    <p style="font-size: 14px; line-height: 1.6; color: var(--ink-soft); margin: 0;">
                        {{ $property->description ?? 'Aucune description disponible pour ce bien.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Colonne droite -->
        <div class="col-md-4">
            <!-- Images -->
            <div class="dossier-card">
                <div class="card-header-custom">
                    <h3><i class="fas fa-images me-2" style="color: var(--brass);"></i> Images</h3>
                    <span style="font-family: 'IBM Plex Mono', monospace; font-size: 12px; color: var(--off);">{{ $property->images->count() }}</span>
                </div>
                <div class="card-body" style="padding: 16px;">
                    @if($property->images->isNotEmpty())
                        <div class="row g-2">
                            @foreach($property->images as $image)
                                <div class="col-6">
                                    <div style="position: relative; border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden;">
                                        <img src="{{ asset('storage/' . $image->path) }}" 
                                             alt="{{ $property->title }}" 
                                             style="width: 100%; height: 100px; object-fit: cover;">
                                        @if($image->is_primary)
                                            <span style="position: absolute; bottom: 4px; right: 4px; background: var(--brass); color: #fff; font-size: 9px; padding: 2px 6px; border-radius: var(--radius); font-family: 'IBM Plex Mono', monospace;">
                                                Principal
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="text-align: center; padding: 20px 0; color: var(--off);">
                            <i class="fas fa-image" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                            <span style="font-size: 13px;">Aucune image</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="dossier-card mt-3">
                <div class="card-header-custom">
                    <h3><i class="fas fa-cog me-2" style="color: var(--brass);"></i> Actions</h3>
                </div>
                <div class="card-body" style="padding: 16px;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <a href="{{ route('admin.properties.edit', $property) }}" class="btn-brass" style="justify-content: center; width: 100%;">
                            <i class="fas fa-edit me-2"></i> Modifier le bien
                        </a>
                        <form action="{{ route('admin.properties.destroy', $property) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-outline-ledger" 
                                    style="width: 100%; justify-content: center; border-color: var(--danger); color: var(--danger);"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce bien ?')">
                                <i class="fas fa-trash me-2"></i> Supprimer
                            </button>
                        </form>
                        <a href="{{ route('admin.properties.index') }}" class="btn-outline-ledger" style="justify-content: center; width: 100%;">
                            <i class="fas fa-arrow-left me-2"></i> Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection