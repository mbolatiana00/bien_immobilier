@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dashboard.css'])

@section('content')

<div id="app">
  <aside id="sidebar">
    <div class="brand">
      <div class="mark">C</div>
      <h1>Cadastre</h1>
      <small>Gestion des biens · MG</small>
    </div>

    <ul class="side-nav">
      <li><a href="{{ route('admin.dashboard') }}#dashboard" class="active" data-page="dashboard"><i class="bi bi-grid-1x2"></i> Tableau de bord</a></li>
      <li><a href="{{ route('admin.properties.index') }}"><i class="bi bi-building"></i> Biens</a></li>
      <li><a href="{{ route('admin.dashboard') }}#contracts" data-page="contracts"><i class="bi bi-file-earmark-text"></i> Contrats</a></li>
    </ul>

    <div class="nav-section-label">Répertoire</div>
    <ul class="side-nav">
      <li><a href="{{ route('admin.dashboard') }}#tenants" data-page="tenants"><i class="bi bi-people"></i> Locataires</a></li>
      <li><a href="{{ route('admin.dashboard') }}#owners" data-page="owners"><i class="bi bi-person-badge"></i> Propriétaires</a></li>
      <li><a href="{{ route('admin.dashboard') }}#payments" data-page="payments"><i class="bi bi-cash-coin"></i> Paiements</a></li>
    </ul>

    <div class="nav-section-label">Administration</div>
    <ul class="side-nav">
      <li><a href="{{ route('admin.dashboard') }}#users" data-page="users"><i class="bi bi-person-gear"></i> Utilisateurs</a></li>
      <li><a href="{{ route('admin.dashboard') }}#roles" data-page="roles"><i class="bi bi-shield-lock"></i> Rôles &amp; permissions</a></li>
      <li><a href="{{ route('admin.dashboard') }}#logs" data-page="logs"><i class="bi bi-clock-history"></i> Journal d'activité</a></li>
      <li><a href="{{ route('admin.dashboard') }}#settings" data-page="settings"><i class="bi bi-gear"></i> Paramètres système</a></li>
    </ul>

    <div class="nav-section-label">Système</div>
    <ul class="side-nav">
      <li><a href="{{ route('admin.dashboard') }}#reports" data-page="reports"><i class="bi bi-graph-up"></i> Rapports</a></li>
    </ul>

    <div class="side-foot">
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
      <div class="who">
        <strong>{{ auth()->user()->name }}</strong>
        <span>{{ ucfirst(auth()->user()->role) }}</span>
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
          <input type="text" placeholder="Rechercher un bien, une référence...">
        </div>
      </div>
      <div class="actions ">
        <button class="icon-btn"><i class="bi bi-bell"></i><span class="dot  text-light">10</span></button>
        <button class="icon-btn"><i class="bi bi-envelope"><span class="dot  text-light">10</span></i></button>
        <a href="{{ route('admin.properties.create') }}" class="btn btn-brass"><i class="bi bi-plus-lg"></i> Ajouter un bien</a>
        <form action="{{ route('logout') }}" class="mt-3" method="post">
          @csrf
          <button class="icon-btn "><i class="bi bi-box-arrow-right"></i></button>
        </form>
      </div>
    </div>

    <div class="content">
      @include('admin.dashboard')
      @include('admin.contract')
      @include('admin.tenants')
      @include('admin.owners')
      @include('admin.payments')
      @include('admin.users')
      @include('admin.roles')
      @include('admin.logs')
      @include('admin.settings')
      @include('admin.reports')
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.querySelectorAll('.filter-pill').forEach(function (pill) {
    pill.addEventListener('click', function () {
      var group = pill.closest('.filter-pills');
      group.querySelectorAll('.filter-pill').forEach(function (p) { p.classList.remove('active'); });
      pill.classList.add('active');
    });
  });

  var navLinks = document.querySelectorAll('#sidebar .side-nav a[data-page]');
  var pages = document.querySelectorAll('.page-view');

  navLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      var target = link.getAttribute('data-page');

      pages.forEach(function (p) { p.classList.add('d-none'); });
      var targetPage = document.getElementById('page-' + target);
      if (targetPage) { targetPage.classList.remove('d-none'); }

      document.querySelectorAll('#sidebar .side-nav a').forEach(function (a) { a.classList.remove('active'); });
      document.querySelectorAll('#sidebar .side-nav a[data-page="' + target + '"]').forEach(function (a) { a.classList.add('active'); });

      if (window.innerWidth < 992) { document.getElementById('sidebar').classList.remove('open'); }
      window.history.replaceState(null, '', '#' + target);
      window.scrollTo(0, 0);
    });
  });

  var initialPage = window.location.hash.slice(1);
  if (initialPage) {
    var initialLink = document.querySelector('#sidebar .side-nav a[data-page="' + initialPage + '"]');
    if (initialLink) { initialLink.click(); }
  }
</script>
@endpush