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
      <li><a href="{{ route('client.dashboard') }}" class="active"><i class="bi bi-grid-1x2"></i> Mon dossier</a></li>
      <li><a href="{{ route('client.browse') }}"><i class="bi bi-search"></i> Parcourir les biens</a></li>
    </ul>

    <div class="side-foot">
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? '?', 0, 2)) }}</div>
      <div class="who">
        <strong>{{ $client->name ?? auth()->user()->name }}</strong>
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
      <!-- ===== EN-TÊTE ===== -->
      <div class="page-head">
        <div>
          <span class="eyebrow"><i class="bi bi-folder2-open me-2"></i>Espace client</span>
          <h2>Mon dossier</h2>
          <p>Suivi de vos demandes de location et d'achat</p>
        </div>
        <a href="{{ route('client.browse') }}" class="btn-brass">
          <i class="bi bi-plus-lg me-1"></i> Nouvelle demande
        </a>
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

      <!-- ===== STATS ===== -->
      <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
          <div class="dossier-card stat-card">
            <div class="stat-icon"><i class="bi bi-folder"></i></div>
            <div>
              <div class="stat-value">{{ $stats['dossiers_total'] }}</div>
              <div class="stat-label">Dossiers au total</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="dossier-card stat-card">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div>
              <div class="stat-value">{{ $stats['dossiers_actifs'] }}</div>
              <div class="stat-label">Dossiers actifs</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="dossier-card stat-card">
            <div class="stat-icon"><i class="bi bi-calendar3"></i></div>
            <div>
              <div class="stat-value">{{ $stats['visites_prevues'] }}</div>
              <div class="stat-label">Visites prévues</div>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== DOSSIER ACTIF EN AVANT ===== -->
      @if($activeRequest)
        <div class="dossier-card p-4 mb-4 active-dossier">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
              <span class="eyebrow-sm">Dossier en cours</span>
              <h4 class="active-title">{{ $activeRequest->property->title ?? 'Bien supprimé' }}</h4>
              @if($activeRequest->property)
                <p class="active-location">
                  <i class="bi bi-geo-alt me-1"></i>{{ $activeRequest->property->location }}
                </p>
              @endif
            </div>
            <span class="status-pill status-{{ $activeRequest->status }}">
              {{ str_replace('_', ' ', $activeRequest->status) }}
            </span>
          </div>

          <div class="progress-track mt-3">
            @php
              $steps = ['en_attente', 'visite_planifiee', 'dossier_valide', 'contrat_signe'];
              $currentIndex = array_search($activeRequest->status, $steps);
            @endphp
            @foreach($steps as $i => $step)
              <div class="progress-step {{ $currentIndex !== false && $i <= $currentIndex ? 'done' : '' }}">
                <div class="progress-dot"></div>
                <span>{{ str_replace('_', ' ', $step) }}</span>
              </div>
            @endforeach
          </div>

          @if($activeRequest->property)
            <a href="{{ route('client.properties.show', $activeRequest->property) }}" class="btn-outline-ledger mt-3">
              <i class="bi bi-eye me-1"></i> Voir le bien
            </a>
          @endif
        </div>
      @endif

      <!-- ===== LISTE DE TOUS LES DOSSIERS ===== -->
      <div class="dossier-card p-4">
        <h4 class="section-title mb-3"><i class="bi bi-list-ul me-2"></i>Historique des dossiers</h4>

        @if($requests->isEmpty())
          <div class="text-center py-5">
            <div style="font-size:40px; color:var(--brass-dim); margin-bottom:12px;">
              <i class="bi bi-inbox"></i>
            </div>
            <p class="text-muted mb-3">Vous n'avez encore déposé aucun dossier.</p>
            <a href="{{ route('client.browse') }}" class="btn-brass">
              <i class="bi bi-search me-1"></i> Parcourir les biens
            </a>
          </div>
        @else
          <div class="table-responsive">
            <table class="ledger-table">
              <thead>
                <tr>
                  <th>Bien</th>
                  <th>Localisation</th>
                  <th>Statut</th>
                  <th>Date de demande</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @foreach($requests as $req)
                  <tr>
                    <td>
                      <strong>{{ $req->property->title ?? 'Bien supprimé' }}</strong>
                    </td>
                    <td>{{ $req->property->location ?? '—' }}</td>
                    <td>
                      <span class="status-pill status-{{ $req->status }}">
                        {{ str_replace('_', ' ', $req->status) }}
                      </span>
                    </td>
                    <td>{{ $req->created_at->format('d/m/Y') }}</td>
                    <td class="text-end">
                      @if($req->property)
                        <a href="{{ route('client.properties.show', $req->property) }}" class="icon-btn-sm" title="Voir le bien">
                          <i class="bi bi-eye"></i>
                        </a>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- ===== STYLES COMPLÉMENTAIRES ===== -->
<style>
  .eyebrow-sm {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--brass);
  }

  .stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
  }
  .stat-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--radius);
    background: var(--paper-dim);
    color: var(--brass);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    flex-shrink: 0;
  }
  .stat-value {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 22px;
    font-weight: 600;
    color: var(--ink);
    line-height: 1.1;
  }
  .stat-label {
    font-size: 12px;
    color: var(--off);
    margin-top: 2px;
  }

  .active-dossier {
    border: 1px solid var(--brass);
  }
  .active-title {
    font-family: 'Fraunces', serif;
    font-size: 19px;
    font-weight: 600;
    margin: 4px 0 2px;
    color: var(--ink);
  }
  .active-location {
    font-size: 13px;
    color: var(--off);
    margin: 0;
  }

  .status-pill {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    text-transform: capitalize;
    padding: 4px 12px;
    border-radius: 20px;
    white-space: nowrap;
  }
  .status-en_attente { background: rgba(255, 193, 7, 0.15); color: #b8860b; }
  .status-visite_planifiee { background: rgba(33, 150, 243, 0.12); color: #1565c0; }
  .status-dossier_valide { background: rgba(76, 175, 80, 0.12); color: #2e7d32; }
  .status-contrat_signe { background: rgba(76, 175, 80, 0.2); color: #1b5e20; }
  .status-refuse { background: rgba(211, 47, 47, 0.1); color: #c62828; }

  .progress-track {
    display: flex;
    justify-content: space-between;
    position: relative;
    padding: 0 4px;
  }
  .progress-track::before {
    content: '';
    position: absolute;
    top: 6px;
    left: 4%;
    right: 4%;
    height: 2px;
    background: var(--line);
    z-index: 0;
  }
  .progress-step {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex: 1;
  }
  .progress-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: var(--paper);
    border: 2px solid var(--line);
  }
  .progress-step.done .progress-dot {
    background: var(--brass);
    border-color: var(--brass);
  }
  .progress-step span {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 10px;
    text-transform: capitalize;
    color: var(--off);
    text-align: center;
  }
  .progress-step.done span {
    color: var(--ink);
    font-weight: 600;
  }

  .ledger-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
  }
  .ledger-table thead th {
    text-align: left;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--off);
    padding: 0 12px 10px;
    border-bottom: 1px solid var(--line);
  }
  .ledger-table tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid var(--line);
    color: var(--ink-soft);
    vertical-align: middle;
  }
  .ledger-table tbody tr:last-child td {
    border-bottom: none;
  }
  .ledger-table tbody tr:hover {
    background: var(--paper-dim);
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