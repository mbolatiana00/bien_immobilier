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
      <li><a href="{{ route('client.dashboard') }}#requests"><i class="bi bi-clock-history"></i> Mes demandes</a></li>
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
          <i class="bi bi-bell"></i>
          <span class="dot"></span>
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
      @yield('client-content')
    </div>
  </div>
</div>
@endsection