@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dashboard.css'])

@section('content')
<div class="content">
    <!-- En-tête de la page -->
    <div class="page-head">
        <div>
            <span class="eyebrow">Gestion des biens</span>
            <h2>Dossier des biens</h2>
            <p>Gérez l'ensemble des biens immobiliers du portefeuille</p>
        </div>
        <div>
            <a href="{{ route('admin.properties.create') }}" class="btn-brass">
                <i class="fas fa-plus me-2"></i> Nouveau bien
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" 
             style="background: var(--ok-bg); color: var(--ok); border: 1px solid var(--ok); border-radius: var(--radius); padding: 12px 16px; margin-bottom: 20px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" 
                    style="float: right; background: none; border: none; font-size: 20px; color: var(--ok);">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" 
             style="background: var(--danger-bg); color: var(--danger); border: 1px solid var(--danger); border-radius: var(--radius); padding: 12px 16px; margin-bottom: 20px;">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" 
                    style="float: right; background: none; border: none; font-size: 20px; color: var(--danger);">&times;</button>
        </div>
    @endif

    <!-- Barre de recherche et filtres -->
    <div class="dossier-card mb-4">
        <div class="card-header-custom">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; width: 100%;">
                <div style="flex: 1; min-width: 200px;">
                    <div class="topbar" style="padding: 0; border: none; background: transparent;">
                        <div class="search-box" style="max-width: 100%;">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Rechercher un bien..." 
                                   id="searchInput" 
                                   style="width: 100%;">
                        </div>
                    </div>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <select class="form-select" style="width: auto; min-width: 130px; border: 1px solid var(--line); border-radius: var(--radius); padding: 8px 12px; font-size: 13px;">
                        <option value="">Type</option>
                        <option value="appartement">Appartement</option>
                        <option value="maison">Maison</option>
                        <option value="terrain">Terrain</option>
                        <option value="bureau">Bureau</option>
                    </select>
                    <select class="form-select" style="width: auto; min-width: 130px; border: 1px solid var(--line); border-radius: var(--radius); padding: 8px 12px; font-size: 13px;">
                        <option value="">Statut</option>
                        <option value="disponible">Disponible</option>
                        <option value="loue">Loué</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                    <button class="btn-outline-ledger" style="padding: 8px 16px;">
                        <i class="fas fa-filter"></i> Filtrer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau -->
    <div class="dossier-card">
        <div class="card-header-custom">
            <h3>
                <i class="fas fa-building me-2" style="color: var(--brass);"></i>
                Liste des biens
                <span style="font-family: 'IBM Plex Mono', monospace; font-size: 12px; color: var(--off); font-weight: 400; margin-left: 8px;">
                    ({{ $properties->total() }})
                </span>
            </h3>
            <div class="filter-pills">
                <span class="filter-pill active">Tous</span>
                <span class="filter-pill">Disponibles</span>
                <span class="filter-pill">Loués</span>
                <span class="filter-pill">Maintenance</span>
            </div>
        </div>

        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table table-ledger">
                <thead>
                    <tr>
                        <th style="width: 60px;">Réf.</th>
                        <th style="width: 60px;">Image</th>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Loyer</th>
                        <th>Surface</th>
                        <th>Propriétaire</th>
                        <th style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            <td>
                                <span class="ref">#{{ $property->id }}</span>
                            </td>
                            <td>
                                @if($property->images->isNotEmpty())
                                    <div class="bien-thumb" style="background-image: url('{{ asset('storage/' . $property->images->first()->path) }}'); background-size: cover; background-position: center;">
                                    </div>
                                @else
                                    <div class="bien-thumb">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="bien-title">{{ $property->title }}</div>
                                <div class="bien-sub">{{ Str::limit($property->address, 30) }}</div>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: var(--ink-soft); text-transform: capitalize;">
                                    {{ $property->type }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'disponible' => 'dispo',
                                        'loue' => 'loue',
                                        'maintenance' => 'entretien',
                                        'indisponible' => 'litige'
                                    ];
                                    $statusLabels = [
                                        'disponible' => 'Disponible',
                                        'loue' => 'Loué',
                                        'maintenance' => 'Maintenance',
                                        'indisponible' => 'Indisponible'
                                    ];
                                @endphp
                                <span class="status-pill {{ $statusClasses[$property->status] ?? 'entretien' }}">
                                    {{ $statusLabels[$property->status] ?? $property->status }}
                                </span>
                            </td>
                            <td>
                                <span class="price">
                                    {{ number_format($property->rent_amount, 0, ',', ' ') }}
                                    <small>Ar</small>
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 13px; color: var(--ink-soft);">
                                    {{ $property->surface_m2 ?? 'N/A' }} m²
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 13px;">
                                    {{ $property->owner->first_name ?? 'N/A' }} 
                                    {{ $property->owner->last_name ?? '' }}
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('admin.properties.show', $property) }}" 
                                       class="btn btn-sm" 
                                       style="background: var(--paper-dim); border: 1px solid var(--line); color: var(--ink-soft); border-radius: var(--radius); width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;">
                                        <i class="fas fa-eye" style="font-size: 13px;"></i>
                                    </a>
                                    <a href="{{ route('admin.properties.edit', $property) }}" 
                                       class="btn btn-sm" 
                                       style="background: var(--paper-dim); border: 1px solid var(--line); color: var(--ink-soft); border-radius: var(--radius); width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;">
                                        <i class="fas fa-edit" style="font-size: 13px;"></i>
                                    </a>
                                    <form action="{{ route('admin.properties.destroy', $property) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce bien ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" 
                                                style="background: var(--danger-bg); border: 1px solid var(--danger); color: var(--danger); border-radius: var(--radius); width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-trash" style="font-size: 13px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 60px 20px;">
                                <div style="font-size: 48px; color: var(--line); margin-bottom: 16px;">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h3 style="font-family: 'Fraunces', serif; color: var(--ink-soft); margin-bottom: 8px;">
                                    Aucun bien enregistré
                                </h3>
                                <p style="color: var(--off); margin-bottom: 20px;">
                                    Commencez par ajouter votre premier bien au dossier.
                                </p>
                                <a href="{{ route('admin.properties.create') }}" class="btn-brass">
                                    <i class="fas fa-plus me-2"></i> Ajouter un bien
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-bar">
            <div>
                Affichage de 
                <strong>{{ $properties->firstItem() ?? 0 }}</strong> 
                à <strong>{{ $properties->lastItem() ?? 0 }}</strong> 
                sur <strong>{{ $properties->total() }}</strong> biens
            </div>
            <div>
                {{ $properties->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Filtrage simple avec recherche
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('table.table-ledger tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection