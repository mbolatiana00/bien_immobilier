<div class="page-view d-none" id="page-tenants">

    <div class="page-head">
      <div>
        <span class="eyebrow">Répertoire — {{ $stats['tenants_total'] }} locataires</span>
        <h2>Locataires</h2>
        <p>Personnes et sociétés occupant actuellement un bien du registre.</p>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-ledger"><i class="bi bi-download me-1"></i> Exporter</button>
        <button class="btn btn-brass"><i class="bi bi-person-plus"></i> Nouveau locataire</button>
      </div>
    </div>
  
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Locataires actifs</span>
          <div class="value">{{ $stats['tenants_total'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Nouveaux ce mois</span>
          <div class="value">{{ $stats['tenants_nouveaux_mois'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Paiements en retard</span>
          <div class="value">{{ $stats['payments_retard'] }}</div>
        </div>
      </div>
    </div>
  
    <div class="dossier-card">
      <div class="card-header-custom">
        <h3>Liste des locataires</h3>
      </div>
      <div class="table-responsive">
        <table class="table table-ledger mb-0">
          <thead>
            <tr>
              <th>Locataire</th>
              <th>Contact</th>
              <th>Contrats</th>
              <th>Locataire depuis</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($tenants as $tenant)
              <tr>
                <td><div class="bien-title">{{ $tenant->first_name }} {{ $tenant->last_name }}</div></td>
                <td class="ref">{{ $tenant->phone }}</td>
                <td>{{ $tenant->contracts_count }} contrat(s)</td>
                <td>{{ $tenant->created_at->translatedFormat('F Y') }}</td>
                <td class="text-end">
                  <div class="row-actions justify-content-end">
                    <a href="{{ route('admin.tenants.show', $tenant) }}" title="Voir"><i class="bi bi-eye"></i></a>
                    <a href="mailto:{{ $tenant->email }}" title="Contacter"><i class="bi bi-envelope"></i></a>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center py-4">Aucun locataire enregistré pour le moment.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="pagination-bar">
        <span>Affichage de {{ $tenants->firstItem() ?? 0 }} à {{ $tenants->lastItem() ?? 0 }} sur {{ $tenants->total() }} locataires</span>
        {{ $tenants->onEachSide(1)->links() }}
      </div>
    </div>
  </div>