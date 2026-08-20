<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Cadastre') }} @hasSection('title') — @yield('title') @endif</title>
    
    {{-- include Vite-built assets --}}
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    @if (session('success'))
    <div class="alert-ledger" style="border-color:var(--ok,#5fb98a);">
      <i class="bi bi-check-circle"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif
    @yield('content')

    @stack('scripts')
</body>
</html>