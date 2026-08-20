<div class="page-view d-none" id="page-owners">

    <div class="page-head">
      <div>
        <span class="eyebrow">Répertoire — {{ $stats['owners_total'] }} propriétaires</span>
        <h2>Propriétaires</h2>
        <p>Titulaires des biens gérés et reversement de leurs revenus locatifs.</p>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-ledger"><i class="bi bi-download me-1"></i> Exporter</button>
        <button class="btn btn-brass"><i class="bi bi-person-plus"></i> Nouveau propriétaire</button>
      </div>
    </div>
  
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Propriétaires</span>
          <div class="value">{{ $stats['owners_total'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Reversé ce mois</span>
          <div class="value">{{ number_format($stats['owners_reverse_mois'] / 1000000, 1) }}M</div>
          <div class="delta up"><i class="bi bi-arrow-up-right"></i> Ar</div>
        </div>
      </div>
    </div>
  
    <div class="dossier-card">
      <div class="card-header-custom">
        <h3>Liste des propriétaires</h3>
      </div>
      <div class="table-responsive">
        <table class="table table-ledger mb-0">
          <thead>
            <tr>
              <th>Propriétaire</th>
              <th>Contact</th>
              <th>Biens détenus</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($owners as $owner)
              <tr>
                <td><div class="bien-title">{{ $owner->first_name }} {{ $owner->last_name }}</div></td>
                <td class="ref">{{ $owner->phone }}</td>
                <td>{{ $owner->properties_count }} bien(s)</td>
                <td class="text-end">
                  <div class="row-actions justify-content-end">
                    <a href="{{ route('admin.owners.show', $owner) }}" title="Voir"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.owners.edit', $owner) }}" title="Modifier"><i class="bi bi-pencil"></i></a>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center py-4">Aucun propriétaire enregistré pour le moment.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="pagination-bar">
        <span>Affichage de {{ $owners->firstItem() ?? 0 }} à {{ $owners->lastItem() ?? 0 }} sur {{ $owners->total() }} propriétaires</span>
        {{ $owners->onEachSide(1)->links() }}
      </div>
    </div>
  </div>