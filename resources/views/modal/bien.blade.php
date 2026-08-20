<div class="modal fade" id="modalBien" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Nouveau dossier de bien</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label">Désignation du bien</label>
                <input type="text" name="title" class="form-control" placeholder="Ex : Villa Andrainarivo" required>
              </div>
  
              <div class="col-md-6">
                <label class="form-label">Type de bien</label>
                <select name="type" class="form-select" required>
                  <option value="maison">Maison</option>
                  <option value="appartement">Appartement</option>
                  <option value="commerce">Local commercial</option>
                  <option value="terrain">Terrain</option>
                  <option value="bureau">Bureau</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Statut</label>
                <select name="status" class="form-select" required>
                  <option value="disponible">Disponible</option>
                  <option value="loue">Loué</option>
                  <option value="maintenance">En entretien</option>
                </select>
              </div>
  
              <div class="col-12">
                <label class="form-label">Adresse</label>
                <input type="text" name="address" class="form-control" placeholder="Quartier, commune, région" required>
              </div>
  
              <div class="col-md-4">
                <label class="form-label">Loyer mensuel (Ar)</label>
                <input type="number" name="rent_amount" class="form-control" placeholder="1 800 000" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Surface (m²)</label>
                <input type="number" name="surface_m2" class="form-control" placeholder="120">
              </div>
              <div class="col-md-4">
                <label class="form-label">Nombre de pièces</label>
                <input type="number" name="rooms" class="form-control" placeholder="4">
              </div>
  
              <div class="col-md-6">
                <label class="form-label">Propriétaire</label>
                <select name="owner_id" class="form-select" required>
                  @foreach (\App\Models\Owner::orderBy('first_name')->get() as $ownerOption)
                    <option value="{{ $ownerOption->id }}">{{ $ownerOption->first_name }} {{ $ownerOption->last_name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Photo du bien</label>
                <input type="file" name="image" class="form-control">
              </div>
  
              <div class="col-12">
                <label class="form-label">Notes / description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Détails additionnels sur le bien..."></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-ledger" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-brass">Enregistrer le dossier</button>
          </div>
        </form>
      </div>
    </div>
  </div>