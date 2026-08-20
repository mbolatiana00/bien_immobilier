<div class="page-view d-none" id="page-reports">
  <div class="page-head">
    <div>
      <span class="eyebrow">Système</span>
      <h2>Rapports</h2>
      <p>Générez et téléchargez les rapports périodiques du registre.</p>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6 col-xl-4">
      <div class="dossier-card p-4 h-100 d-flex flex-column">
        <div class="bien-thumb mb-3"><i class="bi bi-bar-chart"></i></div>
        <h3 class="font-display mb-1" style="font-size:16px;">Occupation mensuelle</h3>
        <p class="bien-sub mb-3">Taux d'occupation par type de bien.</p>
        <a href="{{ route('admin.reports.occupancy') }}" class="btn btn-outline-ledger mt-auto">
          <i class="bi bi-download me-1"></i> Télécharger PDF
        </a>
      </div>
    </div>
    <div class="col-md-6 col-xl-4">
      <div class="dossier-card p-4 h-100 d-flex flex-column">
        <div class="bien-thumb mb-3"><i class="bi bi-cash-stack"></i></div>
        <h3 class="font-display mb-1" style="font-size:16px;">Rapport financier</h3>
        <p class="bien-sub mb-3">Encaissements, reversements et impayés du mois.</p>
        <a href="{{ route('admin.reports.financial') }}" class="btn btn-outline-ledger mt-auto">
          <i class="bi bi-download me-1"></i> Télécharger PDF
        </a>
      </div>
    </div>
    <div class="col-md-6 col-xl-4">
      <div class="dossier-card p-4 h-100 d-flex flex-column">
        <div class="bien-thumb mb-3"><i class="bi bi-exclamation-triangle"></i></div>
        <h3 class="font-display mb-1" style="font-size:16px;">Impayés &amp; litiges</h3>
        <p class="bien-sub mb-3">Détail des dossiers en retard de paiement.</p>
        <a href="{{ route('admin.reports.unpaid') }}" class="btn btn-outline-ledger mt-auto">
          <i class="bi bi-download me-1"></i> Télécharger PDF
        </a>
      </div>
    </div>
  </div>

  <p class="bien-sub mt-3">
    Les routes ci-dessus (<code>admin.reports.*</code>) ne sont pas encore implémentées —
    dis-moi si tu veux qu'on génère de vrais PDF avec le skill pdf.
  </p>
</div>