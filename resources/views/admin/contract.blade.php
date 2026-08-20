<div class="page-view d-none" id="page-contracts">

    <div class="page-head">
      <div>
        <span class="eyebrow">Contrats — {{ $stats['contracts_actifs'] }} baux actifs</span>
        <h2>Contrats &amp; baux</h2>
        <p>Suivi des baux en cours, des échéances et des renouvellements.</p>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-ledger"><i class="bi bi-download me-1"></i> Exporter</button>
        <button class="btn btn-brass"><i class="bi bi-plus-lg"></i> Nouveau contrat</button>
      </div>
    </div>
  
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Contrats actifs</span>
          <div class="value">{{ $stats['contracts_actifs'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Total contrats</span>
          <div class="value">{{ $stats['contracts_total'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Résiliés</span>
          <div class="value">{{ $stats['contracts_resilies'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Valeur engagée</span>
          <div class="value">{{ number_format($stats['contracts_valeur'] / 1000000, 1) }}M</div>
          <div class="delta up"><i class="bi bi-arrow-up-right"></i> Ar / mois</div>
        </div>
      </div>
    </div>
  
    <div class="dossier-card">
      <div class="card-header-custom">
        <h3>Registre des contrats</h3>
        <div class="filter-pills">
          <button class="filter-pill active">Tous ({{ $stats['contracts_total'] }})</button>
          <button class="filter-pill">Actifs ({{ $stats['contracts_actifs'] }})</button>
          <button class="filter-pill">Résiliés ({{ $stats['contracts_resilies'] }})</button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-ledger mb-0">
          <thead>
            <tr>
              <th>Référence</th>
              <th>Bien</th>
              <th>Locataire</th>
              <th>Début</th>
              <th>Échéance</th>
              <th>Loyer</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($contracts as $contract)
              <tr>
                <td><span class="ref">{{ $contract->reference }}</span></td>
                <td>
                  <div class="bien-title">{{ $contract->property->title }}</div>
                  <div class="bien-sub">BM-{{ str_pad($contract->property->id, 4, '0', STR_PAD_LEFT) }}</div>
                </td>
                <td>{{ $contract->tenant->first_name }} {{ $contract->tenant->last_name }}</td>
                <td>{{ $contract->start_date->format('d/m/Y') }}</td>
                <td>{{ $contract->end_date?->format('d/m/Y') ?? '—' }}</td>
                <td><span class="price">{{ number_format($contract->rent_amount, 0, ',', ' ') }}<br><small>Ar / mois</small></span></td>
                <td class="text-end">
                  <div class="row-actions justify-content-end">
                    <a href="{{ route('admin.contracts.show', $contract) }}" title="Voir"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.contracts.edit', $contract) }}" title="Modifier"><i class="bi bi-pencil"></i></a>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center py-4">Aucun contrat enregistré pour le moment.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="pagination-bar">
        <span>Affichage de {{ $contracts->firstItem() ?? 0 }} à {{ $contracts->lastItem() ?? 0 }} sur {{ $contracts->total() }} contrats</span>
        {{ $contracts->onEachSide(1)->links() }}
      </div>
    </div>
  </div>