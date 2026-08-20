{{-- TODO : brancher sur une table activity_log (ex: spatie/laravel-activitylog) --}}
<div class="page-view d-none" id="page-logs">
  <div class="page-head">
    <div>
      <span class="eyebrow">Administration</span>
      <h2>Journal d'activité</h2>
      <p>Traçabilité des actions effectuées sur le registre.</p>
    </div>
  </div>

  <div class="dossier-card p-4">
    <p class="bien-sub mb-0">
      Aucun journal d'activité n'est encore enregistré en base. Pour activer cette section,
      on peut installer <code>spatie/laravel-activitylog</code> et journaliser les créations/modifications
      sur Property, Contract, Payment.
    </p>
  </div>
</div>