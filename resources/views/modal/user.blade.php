<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="{{ route('admin.users.store') }}" method="POST">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Nouvel utilisateur</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Nom complet</label>
                <input type="text" name="name" class="form-control" placeholder="Ex : Hery R." required>
              </div>
              <div class="col-12">
                <label class="form-label">Adresse e-mail</label>
                <input type="email" name="email" class="form-control" placeholder="nom@cadastre.mg" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Rôle</label>
                <select name="role" class="form-select" required>
                  <option value="admin">Administrateur</option>
                  <option value="owner">Propriétaire</option>
                  <option value="tenant">Locataire</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Statut</label>
                <select name="status" class="form-select" required>
                  <option value="actif" selected>Actif</option>
                  <option value="suspendu">Suspendu</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Mot de passe temporaire</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required minlength="8">
                <div class="form-text" style="font-size:11.5px;">L'utilisateur devra le modifier à la première connexion.</div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-ledger" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-brass">Créer le compte</button>
          </div>
        </form>
      </div>
    </div>
  </div>