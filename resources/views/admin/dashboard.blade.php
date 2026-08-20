<div class="page-view" id="page-dashboard">

  <div class="page-head">
    <div>
      <span class="eyebrow">Registre — {{ $stats['properties_total'] }} dossiers actifs</span>
      <h2>Tableau de bord des biens</h2>
      <p>Vue consolidée du patrimoine, des locations et des dossiers en cours.</p>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-ledger"><i class="bi bi-download me-1"></i> Exporter</button>
      <button class="btn btn-brass" data-bs-toggle="modal" data-bs-target="#modalBien">
        <a href="{{ route('admin.properties.create') }}" class="nav nav-link"><i class="bi bi-plus-lg"></i> Ajouter un bien</a>
      </button>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card">
        <span class="label">Biens enregistrés</span>
        <div class="value">{{ $stats['properties_total'] }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card">
        <span class="label">Loués actuellement</span>
        <div class="value">{{ $stats['properties_loue'] }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card">
        <span class="label">Disponibles</span>
        <div class="value">{{ $stats['properties_dispo'] }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="stat-card">
        <span class="label">Revenus du mois</span>
        <div class="value">{{ number_format($stats['revenus_mois'] / 1000000, 1) }}M</div>
        <div class="delta up"><i class="bi bi-arrow-up-right"></i> Ar</div>
      </div>
    </div>
  </div>

  <div class="dossier-card">
    <div class="card-header-custom">
      <h3>Registre des biens</h3>
      <div class="filter-pills">
        <button class="filter-pill active">Tous ({{ $stats['properties_total'] }})</button>
        <button class="filter-pill">Loués ({{ $stats['properties_loue'] }})</button>
        <button class="filter-pill">Disponibles ({{ $stats['properties_dispo'] }})</button>
        <button class="filter-pill">En entretien ({{ $stats['properties_entretien'] }})</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-ledger mb-0">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Bien</th>
            <th>Propriétaire</th>
            <th>Type</th>
            <th>Loyer mensuel</th>
            <th>Statut</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($properties as $property)
            <tr>
              <td><span class="ref">BM-{{ $property->created_at->format('Y') }}-{{ str_pad($property->id, 4, '0', STR_PAD_LEFT) }}</span></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="bien-thumb"><i class="bi bi-house-door"></i></div>
                  <div>
                    <div class="bien-title">{{ $property->title }}</div>
                    <div class="bien-sub">{{ $property->commune ?? $property->address }}</div>
                  </div>
                </div>
              </td>
              <td>{{ $property->owner->first_name }} {{ Str::substr($property->owner->last_name, 0, 1) }}.</td>
              <td>{{ ucfirst($property->type) }}@if($property->rooms) · {{ $property->rooms }} pièces @endif</td>
              <td><span class="price">{{ number_format($property->rent_amount, 0, ',', ' ') }}<br><small>Ar / mois</small></span></td>
              <td>
                @php
                  $statusMap = [
                    'loue' => 'loue', 'disponible' => 'dispo',
                    'maintenance' => 'entretien', 'indisponible' => 'litige',
                  ];
                  $statusLabel = ['loue' => 'Loué', 'disponible' => 'Disponible', 'maintenance' => 'En entretien', 'indisponible' => 'Indisponible'];
                @endphp
                <span class="status-pill {{ $statusMap[$property->status] }}">{{ $statusLabel[$property->status] }}</span>
              </td>
              <td class="text-end">
                <div class="row-actions justify-content-end">
                  <a href="{{ route('admin.properties.show', $property) }}" title="Voir"><i class="bi bi-eye"></i></a>
                  <a href="{{ route('admin.properties.edit', $property) }}" title="Modifier"><i class="bi bi-pencil"></i></a>
                  <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Supprimer ce bien ?')" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" title="Supprimer"><i class="bi bi-trash3"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center py-4">Aucun bien enregistré pour le moment.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-bar">
      <span>Affichage de {{ $properties->firstItem() ?? 0 }} à {{ $properties->lastItem() ?? 0 }} sur {{ $properties->total() }} dossiers</span>
      {{ $properties->onEachSide(1)->links() }}
    </div>
  </div>

</div>