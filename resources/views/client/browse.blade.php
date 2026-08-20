@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dashboard.css'])

@section('content')
<div id="app">
  <aside id="sidebar">
    <div class="brand">
      <div class="mark">C</div>
      <h1>Cadastre</h1>
      <small>Espace client · MG</small>
    </div>

    <ul class="side-nav">
      <li><a href="#" data-page="dashboard"><i class="bi bi-grid-1x2"></i> Mon dossier</a></li>
      <li><a href="{{ route('client.browse') }}" class="active"><i class="bi bi-search"></i> Parcourir les biens</a></li>
     
      </li>
    </ul>

    <div class="side-foot">
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
      <div class="who">
        <strong>{{ auth()->user()->name }}</strong>
        <span>Client</span>
      </div>
    </div>
  </aside>

  <div id="main">
    <div class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="icon-btn d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')">
          <i class="bi bi-list"></i>
        </button>
        <div class="search-box">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="Rechercher dans mon dossier...">
        </div>
      </div>

      <div class="actions align-items-center d-flex gap-2">
        <button class="icon-btn" type="button" aria-label="Notifications">
          <i class="bi bi-envelope"></i>
          <span class="dot text-light">5</span>
        </button>
        <button class="icon-btn" type="button" aria-label="Notifications">
          <i class="bi bi-bell"></i>
          <span class="dot text-center text-light">10</span>
        </button>

        <form action="{{ route('logout') }}" method="post" class="d-inline-block m-0">
          @csrf
          <button class="icon-btn" type="submit" aria-label="Se déconnecter">
            <i class="bi bi-box-arrow-right"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="content">
      <!-- ===== PAGE BROWSE ===== -->
      <div class="page-head d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
          <span class="eyebrow"><i class="bi bi-search me-2"></i>Parcourir</span>
          <h2>Biens disponibles</h2>
          <p>{{ $properties->total() }} propriété(s) trouvée(s)</p>
        </div>

        <div class="d-flex gap-2 align-items-center">
          <button type="button" class="btn-outline-ledger" onclick="document.getElementById('filterPanel').classList.toggle('d-none')">
            <i class="bi bi-funnel me-1"></i> Filtres
          </button>
        </div>
      </div>

      <form id="filterPanel" method="GET" action="{{ route('client.browse') }}" class="dossier-card p-3 mb-4 {{ request()->hasAny(['type', 'status', 'min_price', 'max_price']) ? '' : 'd-none' }}">
        <div class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
              <option value="">Tous</option>
              <option value="appartement" {{ request('type') === 'appartement' ? 'selected' : '' }}>Appartement</option>
              <option value="maison" {{ request('type') === 'maison' ? 'selected' : '' }}>Maison</option>
              <option value="terrain" {{ request('type') === 'terrain' ? 'selected' : '' }}>Terrain</option>
              <option value="bureau" {{ request('type') === 'bureau' ? 'selected' : '' }}>Bureau</option>
              <option value="commerce" {{ request('type') === 'commerce' ? 'selected' : '' }}>Commerce</option>
              <option value="entrepot" {{ request('type') === 'entrepot' ? 'selected' : '' }}>Entrepôt</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Statut</label>
            <select name="status" class="form-select">
              <option value="">Tous</option>
              <option value="disponible" {{ request('status') === 'disponible' ? 'selected' : '' }}>Disponible</option>
              <option value="loue" {{ request('status') === 'loue' ? 'selected' : '' }}>Loué</option>
              <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
              <option value="indisponible" {{ request('status') === 'indisponible' ? 'selected' : '' }}>Indisponible</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Prix min</label>
            <input type="number" name="min_price" class="form-control" value="{{ request('min_price') }}" placeholder="0">
          </div>

          <div class="col-md-3">
            <label class="form-label">Prix max</label>
            <input type="number" name="max_price" class="form-control" value="{{ request('max_price') }}" placeholder="1000000">
          </div>
        </div>

        <div class="mt-3 d-flex gap-2 justify-content-end">
          <a href="{{ route('client.browse') }}" class="btn btn-outline-ledger">Réinitialiser</a>
          <button type="submit" class="btn btn-brass">Appliquer</button>
        </div>
      </form>

      <!-- Grille des biens -->
      @if($properties->count() > 0)
        <div class="row g-4">
          @foreach ($properties as $propertie)
            <div class="col-12 col-md-6 col-xl-4">
              <div class="property-card">
                <div class="property-image-wrapper">
                  @if($propertie->image)
                    <img src="{{ Storage::url($propertie->image)  }}" alt="{{ $propertie->title }}" class="property-img">
                  @else
                    <div class="property-img placeholder-img"><i class="bi bi-building"></i></div>
                  @endif

                  <span class="property-badge">
                    @if($propertie->status === 'disponible')
                      <i class="bi bi-check-circle"></i> Disponible
                    @else
                      <i class="bi bi-lock"></i> {{ ucfirst($propertie->status) }}
                    @endif
                  </span>
                </div>

                <div class="property-body">
                  <h3 class="property-title">{{ $propertie->title }}</h3>

                  @if($propertie->commune)
                    <p class="property-location"><i class="bi bi-geo-alt"></i> {{ $propertie->commune }}</p>
                  @endif

                  @if($propertie->description)
                    <p class="property-description">{{ Str::limit($propertie->description, 80) }}</p>
                  @endif

                  <div class="property-features">
                    @if($propertie->rooms)
                      <span><i class="bi bi-door-open"></i> {{ $propertie->rooms }}</span>
                    @endif
                    @if($propertie->bathrooms)
                      <span><i class="bi bi-droplet"></i> {{ $propertie->bathrooms }}</span>
                    @endif
                    @if($propertie->surface_m2)
                      <span><i class="bi bi-rulers"></i> {{ $propertie->surface_m2 }} m²</span>
                    @endif
                  </div>

                  <div class="property-footer">
                    <div class="property-price">
                      {{ number_format((float) $propertie->rent_amount, 0, ',', ' ') }} Ar
                      <span class="price-period">/mois</span>
                    </div>

                    <div class="property-actions">
                      <a href="{{ route('client.properties.show', $propertie) }}" class="icon-btn-sm" title="Voir le détail">
                        <i class="bi bi-eye"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        @if($properties->hasPages())
          <div class="mt-4">
            {{ $properties->links() }}
          </div>
        @endif
      @else
        <div class="text-center py-5">
          <div class="dossier-card p-5" style="max-width:500px; margin:0 auto;">
            <div style="font-size:48px; color:var(--brass-dim); margin-bottom:16px;">
              <i class="bi bi-house-slash"></i>
            </div>
            <h4 style="font-family:'Fraunces',serif; font-weight:600;">Aucun bien disponible</h4>
            <p class="text-muted">Aucune propriété ne correspond à vos critères pour le moment.</p>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>

<!-- ===== STYLES COMPLÉMENTAIRES ===== -->
<style>
  /* Property Cards */
  .property-card {
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .property-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
  }

  .property-image-wrapper {
    position: relative;
    background: var(--paper-dim);
    height: 200px;
    overflow: hidden;
    flex-shrink: 0;
  }
  .property-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .property-img.placeholder-img {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: var(--brass-dim);
    background: var(--paper-dim);
  }

  .property-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: var(--ink);
    color: #EDE9DC;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 10.5px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 20px;
    border: 1px solid rgba(237,233,220,0.15);
  }
  .property-badge i { margin-right: 4px; }

  .property-body {
    padding: 18px 20px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .property-title {
    font-family: 'Fraunces', serif;
    font-size: 17px;
    font-weight: 600;
    margin: 0 0 4px;
    color: var(--ink);
    line-height: 1.2;
  }
  .property-location {
    font-size: 13px;
    color: var(--off);
    margin: 0 0 10px;
  }
  .property-location i { margin-right: 5px; }

  .property-description {
    font-size: 13.5px;
    color: var(--ink-soft);
    margin: 0 0 14px;
    line-height: 1.5;
    flex: 1;
  }

  .property-features {
    display: flex;
    gap: 16px;
    padding: 10px 0 14px;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    margin-bottom: 14px;
    font-size: 13px;
    color: var(--ink-soft);
  }
  .property-features span {
    display: flex;
    align-items: center;
    gap: 4px;
  }
  .property-features i {
    color: var(--brass);
    font-size: 14px;
  }

  .property-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: auto;
  }
  .property-price {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 20px;
    font-weight: 600;
    color: var(--ink);
  }
  .property-price .price-period {
    font-size: 12px;
    font-weight: 400;
    color: var(--off);
  }

  .property-actions {
    display: flex;
    gap: 4px;
  }
  .icon-btn-sm {
    width: 32px;
    height: 32px;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    background: var(--card);
    color: var(--ink-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: 0.15s;
    cursor: pointer;
  }
  .icon-btn-sm:hover {
    border-color: var(--brass);
    color: var(--brass);
    background: var(--paper-dim);
  }

  /* Pagination personnalisée */
  .pagination .page-link {
    border-color: var(--line);
    color: var(--ink-soft);
    font-family: 'IBM Plex Mono', monospace;
    font-size: 12px;
  }
  .pagination .page-item.active .page-link {
    background: var(--ink);
    border-color: var(--ink);
    color: #fff;
  }
  .pagination .page-link:hover {
    background: var(--paper-dim);
    color: var(--ink);
  }

  /* Filtres */
  #filterPanel .dossier-card {
    background: var(--paper);
  }
  #filterPanel .form-label {
    font-size: 10.5px;
  }
</style>

<!-- Script pour toggle filtres -->
<script>
  function toggleFilters() {
    const panel = document.getElementById('filterPanel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
  }
</script>

@endsection