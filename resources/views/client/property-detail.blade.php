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
      <div class="actions">
        <button class="icon-btn"><i class="bi bi-bell"></i><span class="dot"></span></button>
        <form action="{{ route('logout') }}" method="post">
          @csrf
          <button class="icon-btn"><i class="bi bi-box-arrow-right"></i></button>
        </form>
      </div>
    </div>

    <div class="content">
      <!-- ===== FIL D'ARIANE / RETOUR ===== -->
      <div class="page-head">
        <div>
          <span class="eyebrow">
            <a href="{{ route('client.browse') }}" class="breadcrumb-link">
              <i class="bi bi-arrow-left me-2"></i>Parcourir
            </a>
          </span>
          <h2>{{ $property->title }}</h2>
          @if($property->location)
            <p><i class="bi bi-geo-alt me-1"></i>{{ $property->location }}</p>
          @endif
        </div>
      </div>

      @if (session('success'))
        <div class="alert-ledger alert-success-ledger">
          <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
      @endif
      @if (session('error'))
        <div class="alert-ledger alert-error-ledger">
          <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
      @endif

      <div class="row g-4">
        <!-- ===== COLONNE PRINCIPALE ===== -->
        <div class="col-12 col-lg-8">
          <div class="dossier-card overflow-hidden mb-4">
            <div class="detail-image-wrapper">
              @if($property->image)
                <img src="{{ asset('storage/' . $property->image) }}"
                     alt="{{ $property->title }}"
                     class="detail-img">
              @else
                <div class="detail-img placeholder-img">
                  <i class="bi bi-building"></i>
                </div>
              @endif

              @if($property->type)
                <span class="property-badge">
                  @if($property->type == 'vente')
                    <i class="bi bi-tag"></i> À vendre
                  @elseif($property->type == 'location')
                    <i class="bi bi-calendar3"></i> À louer
                  @endif
                </span>
              @endif
            </div>
          </div>

          <div class="dossier-card p-4 mb-4">
            <h4 class="section-title"><i class="bi bi-card-text me-2"></i>Description</h4>
            <p class="text-body">
              {{ $property->description ?? "Aucune description disponible pour ce bien." }}
            </p>
          </div>

          <div class="dossier-card p-4">
            <h4 class="section-title"><i class="bi bi-list-check me-2"></i>Caractéristiques</h4>
            <div class="feature-grid">
              @if($property->bedrooms !== null)
                <div class="feature-item">
                  <i class="bi bi-door-open"></i>
                  <div>
                    <strong>{{ $property->bedrooms }}</strong>
                    <span>Chambre(s)</span>
                  </div>
                </div>
              @endif
              @if($property->bathrooms !== null)
                <div class="feature-item">
                  <i class="bi bi-droplet"></i>
                  <div>
                    <strong>{{ $property->bathrooms }}</strong>
                    <span>Salle(s) de bain</span>
                  </div>
                </div>
              @endif
              @if($property->area)
                <div class="feature-item">
                  <i class="bi bi-rulers"></i>
                  <div>
                    <strong>{{ $property->area }} m²</strong>
                    <span>Surface</span>
                  </div>
                </div>
              @endif
              @if($property->type)
                <div class="feature-item">
                  <i class="bi bi-house"></i>
                  <div>
                    <strong>{{ ucfirst($property->type) }}</strong>
                    <span>Type de bien</span>
                  </div>
                </div>
              @endif
            </div>
          </div>
        </div>

        <!-- ===== COLONNE LATÉRALE ===== -->
        <div class="col-12 col-lg-4">
          <div class="dossier-card p-4 sticky-panel">
            @if($property->rent_amount)
              <div class="detail-price">
                {{ number_format($property->rent_amount, 0, ',', ' ') }} {{ $property->currency }}
                <span class="price-period">/mois</span>
              </div>
            @endif
        
            <div class="status-line mb-3">
              <span class="status-label">Statut</span>
              <span class="status-value status-{{ $property->status }}">
                {{ $property->status === 'disponible' ? 'Disponible' : ucfirst($property->status ?? 'Indisponible') }}
              </span>
            </div>
        
            @if($existingRequest)
              <div class="request-notice">
                <i class="bi bi-info-circle me-2"></i>
                Vous avez déjà une demande en cours sur ce bien.
                <span class="request-status">{{ str_replace('_', ' ', $existingRequest->status) }}</span>
              </div>
            @elseif($property->status === 'disponible')
              <form action="{{ route('client.properties.rent', $property) }}" method="POST">
                @csrf
                <button type="submit" class="btn-brass w-100">
                  <i class="bi bi-key me-1"></i> Louer ce bien
                </button>
              </form>
            @else
              <button class="btn-outline-ledger w-100" disabled>
                <i class="bi bi-lock me-1"></i> Indisponible
              </button>
            @endif
        
            <button class="btn-outline-ledger w-100 mt-2" data-bs-toggle="modal" data-bs-target="#contactOwnerModal">
              <i class="bi bi-envelope me-1"></i> Contacter le propriétaire
            </button>
            <button class="btn-outline-ledger w-100 mt-2">
              <i class="bi bi-heart me-1"></i> Ajouter aux favoris
            </button>
        
            @if($property->owner)
              <hr class="my-3">
              <h5 class="owner-title">Propriétaire</h5>
              <div class="owner-line">
                <div class="avatar-sm">{{ strtoupper(substr($property->owner->name ?? '?', 0, 2)) }}</div>
                <span>{{ $property->owner->name ?? 'Non renseigné' }}</span>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="contactOwnerModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-envelope me-2"></i>Contacter le propriétaire</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('client.properties.contact', $property) }}" method="POST">
        @csrf
        <div class="modal-body">
          <p class="text-muted small mb-3">
            Concernant : <strong>{{ $property->title }}</strong>
          </p>
          <label class="form-label">Votre message</label>
          <textarea name="message" class="form-control" rows="5" required
                    placeholder="Bonjour, je suis intéressé(e) par ce bien...">Bonjour, je suis intéressé(e) par ce bien. Pourriez-vous me donner plus d'informations ?</textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-outline-ledger" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn-brass">Envoyer</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- ===== STYLES COMPLÉMENTAIRES ===== -->
<style>
  .breadcrumb-link {
    color: var(--off);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }
  .breadcrumb-link:hover { color: var(--brass); }

  .detail-image-wrapper {
    position: relative;
    height: 380px;
    background: var(--paper-dim);
  }
  .detail-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .detail-img.placeholder-img {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    color: var(--brass-dim);
  }

  .section-title {
    font-family: 'Fraunces', serif;
    font-size: 16px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 14px;
  }
  .text-body {
    font-size: 14px;
    line-height: 1.7;
    color: var(--ink-soft);
    margin: 0;
  }

  .feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 16px;
  }
  .feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 1px solid var(--line);
    border-radius: var(--radius);
  }
  .feature-item i {
    font-size: 20px;
    color: var(--brass);
  }
  .feature-item strong {
    display: block;
    font-size: 14px;
    color: var(--ink);
  }
  .feature-item span {
    font-size: 11.5px;
    color: var(--off);
  }

  .sticky-panel {
    position: sticky;
    top: 20px;
  }
  .detail-price {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 28px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 16px;
  }
  .detail-price .price-period {
    font-size: 13px;
    font-weight: 400;
    color: var(--off);
  }

  .status-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--line);
  }
  .status-label {
    font-size: 12px;
    color: var(--off);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .status-value {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
  }
  .status-disponible {
    background: rgba(76, 175, 80, 0.12);
    color: #2e7d32;
  }
  .status-loue, .status-vendu {
    background: rgba(158, 158, 158, 0.15);
    color: #616161;
  }

  .request-notice {
    background: var(--paper-dim);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    padding: 12px 14px;
    font-size: 13px;
    color: var(--ink-soft);
    line-height: 1.5;
  }
  .request-status {
    display: block;
    margin-top: 4px;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    text-transform: uppercase;
    color: var(--brass);
  }

  .owner-title {
    font-family: 'Fraunces', serif;
    font-size: 14px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 10px;
  }
  .owner-line {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    color: var(--ink-soft);
  }
  .avatar-sm {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--ink);
    color: #EDE9DC;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    font-weight: 600;
    flex-shrink: 0;
  }

  .alert-ledger {
    padding: 12px 16px;
    border-radius: var(--radius);
    font-size: 13.5px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
  }
  .alert-success-ledger {
    background: rgba(76, 175, 80, 0.1);
    color: #2e7d32;
    border: 1px solid rgba(76, 175, 80, 0.25);
  }
  .alert-error-ledger {
    background: rgba(211, 47, 47, 0.08);
    color: #c62828;
    border: 1px solid rgba(211, 47, 47, 0.25);
  }
</style>
@endsection