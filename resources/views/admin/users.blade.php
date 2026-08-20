<div class="page-view d-none" id="page-users">

    <div class="page-head">
      <div>
        <span class="eyebrow">Administration — {{ $stats['users_total'] }} comptes</span>
        <h2>Utilisateurs</h2>
        <p>Comptes ayant accès au registre : propriétaires, locataires et administrateurs.</p>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-ledger"><i class="bi bi-download me-1"></i> Exporter</button>
        <button class="btn btn-brass" data-bs-toggle="modal" data-bs-target="#modalUser">
          <i class="bi bi-person-plus"></i> Nouvel utilisateur
        </button>
      </div>
    </div>
  
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Comptes actifs</span>
          <div class="value">{{ $stats['users_total'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Administrateurs</span>
          <div class="value">{{ $stats['users_admins'] }}</div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <span class="label">Comptes suspendus</span>
          <div class="value">{{ $stats['users_suspendus'] }}</div>
        </div>
      </div>
    </div>
  
    <div class="dossier-card">
      <div class="card-header-custom">
        <h3>Liste des utilisateurs</h3>
      </div>
      <div class="table-responsive">
        <table class="table table-ledger mb-0">
          <thead>
            <tr>
              <th>Utilisateur</th>
              <th>Rôle</th>
              <th>Dernière connexion</th>
              <th>Statut</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($users as $u)
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="bien-thumb font-display">{{ strtoupper(substr($u->name, 0, 2)) }}</div>
                    <div>
                      <div class="bien-title">{{ $u->name }}</div>
                      <div class="bien-sub">{{ $u->email }}</div>
                    </div>
                  </div>
                </td>
                <td><span class="ref">{{ ucfirst($u->role) }}</span></td>
                <td>{{ $u->last_login_at?->diffForHumans() ?? 'Jamais connecté' }}</td>
                <td><span class="status-pill {{ $u->status === 'actif' ? 'loue' : 'litige' }}">{{ ucfirst($u->status) }}</span></td>
                <td class="text-end">
                  <div class="row-actions justify-content-end">
                    <a href="{{ route('admin.users.edit', $u) }}" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.users.toggle-status', $u) }}" method="POST" style="display:inline">
                      @csrf @method('PATCH')
                      <button type="submit" title="{{ $u->status === 'actif' ? 'Suspendre' : 'Réactiver' }}">
                        <i class="bi {{ $u->status === 'actif' ? 'bi-slash-circle' : 'bi-check-circle' }}"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="pagination-bar">
        <span>Affichage de {{ $users->firstItem() ?? 0 }} à {{ $users->lastItem() ?? 0 }} sur {{ $users->total() }} utilisateurs</span>
        {{ $users->onEachSide(1)->links() }}
      </div>
    </div>
  </div>