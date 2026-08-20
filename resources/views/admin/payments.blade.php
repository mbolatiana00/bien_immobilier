<div class="page-view d-none" id="page-payments">

    <div class="page-head">
      <div>
        <span class="eyebrow">Finance — {{ now()->translatedFormat('F Y') }}</span>
        <h2>Paiements</h2>
        <p>Suivi des encaissements de loyers, moyens de paiement et impayés.</p>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-ledger"><i class="bi bi-download me-1"></i> Exporter</button>
        <button class="btn btn-brass"><i class="bi bi-plus-lg"></i> Enregistrer un paiement</button>
      </div>
    </div>
  
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Encaissé ce mois</span>
          <div class="value">{{ number_format($stats['payments_encaisse_mois'] / 1000000, 1) }}M</div>
          <div class="delta up"><i class="bi bi-arrow-up-right"></i> Ar</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">En attente</span>
          <div class="value">{{ number_format($stats['payments_attente'] / 1000000, 1) }}M</div>
          <div class="delta down"><i class="bi bi-arrow-down-right"></i> Ar</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">En retard</span>
          <div class="value">{{ $stats['payments_retard'] }}</div>
          <div class="delta down"><i class="bi bi-arrow-down-right"></i> dossiers</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Taux de recouvrement</span>
          <div class="value">{{ $stats['payments_taux_recouvrement'] }}%</div>
        </div>
      </div>
    </div>
  
    <div class="dossier-card">
      <div class="card-header-custom">
        <h3>Derniers paiements</h3>
      </div>
      <div class="table-responsive">
        <table class="table table-ledger mb-0">
          <thead>
            <tr>
              <th>Référence</th>
              <th>Bien / Locataire</th>
              <th>Montant</th>
              <th>Échéance</th>
              <th>Mode</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($payments as $payment)
              <tr>
                <td><span class="ref">PM-{{ $payment->due_date->format('Y') }}-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                <td>
                  <div class="bien-title">{{ $payment->contract->property->title }}</div>
                  <div class="bien-sub">{{ $payment->contract->tenant->first_name }} {{ $payment->contract->tenant->last_name }}</div>
                </td>
                <td><span class="price">{{ number_format($payment->amount, 0, ',', ' ') }}<br><small>Ar</small></span></td>
                <td>{{ $payment->due_date->format('d/m/Y') }}</td>
                <td><span class="ref">{{ $payment->method ? ucfirst(str_replace('_', ' ', $payment->method)) : '—' }}</span></td>
                <td>
                  @php
                    $payStatusMap = ['paye' => 'loue', 'en_attente' => 'dispo', 'retard' => 'litige', 'partiel' => 'entretien', 'annule' => 'litige'];
                    $payStatusLabel = ['paye' => 'Encaissé', 'en_attente' => 'En attente', 'retard' => 'En retard', 'partiel' => 'Partiel', 'annule' => 'Annulé'];
                  @endphp
                  <span class="status-pill {{ $payStatusMap[$payment->status] }}">{{ $payStatusLabel[$payment->status] }}</span>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center py-4">Aucun paiement enregistré pour le moment.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="pagination-bar">
        <span>Affichage de {{ $payments->firstItem() ?? 0 }} à {{ $payments->lastItem() ?? 0 }} sur {{ $payments->total() }} paiements</span>
        {{ $payments->onEachSide(1)->links() }}
      </div>
    </div>
  </div>