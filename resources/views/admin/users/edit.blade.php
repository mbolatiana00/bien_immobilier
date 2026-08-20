@extends('layouts.app')
@vite(['resources/css/app.css','resource/css/auth.css', 'resources/js/app.js', 'resources/css/dashboard.css'])

@section('content')
<div class="content">
    <!-- En-tête -->
    <div class="page-head">
        <div>
            <span class="eyebrow">Modification user</span>
            <p>Référence #  {{ $user->name }} • Mettez à jour les informations</p>
        </div>
        <div class="d-flex gap-2">
          
            <a href="{{ route('admin.dashboard') }}" class="btn-outline-ledger">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
        </div>
    </div>
    <main class="form-panel">
        <div class="auth-card">
    <!-- Formulaire -->
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="">
        @csrf
      @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nom complet <span class="text-danger">*</span></label>
        <div class="input-icon">
          <i class="bi bi-person"></i>
          <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                 placeholder="Ex : Hery Rakoto" value="{{ old('name', $user->name) }}" required>
    </div>
        @error('name')
          <span class="text-danger small">{{ $message }}</span>
        @enderror
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label">Adresse e-mail <span class="text-danger">*</span></label>
        <div class="input-icon">
          <i class="bi bi-envelope"></i>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 placeholder="nom@cadastre.mg" value="{{ old('email',$user->email) }}" required>
        </div>
      </div>
        @error('email')
          <span class="text-danger small">{{ $message }}</span>
        @enderror
      </div>

      <!-- Adresse -->
      <div class="mb-3">
        <label class="form-label">Adresse <span class="text-danger">*</span></label>
        <div class="input-icon">
          <i class="bi bi-geo-alt"></i>
          <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                 placeholder="Ex : Lot II M 12 Ambatobe" value="{{ old('address') }}" required>
        </div>
        @error('address')
          <span class="text-danger small">{{ $message }}</span>
        @enderror
      </div>

      <!-- Commune -->
      <div class="mb-3">
        <label class="form-label">Commune <span class="text-danger">*</span></label>
        <div class="input-icon">
          <i class="bi bi-signpost"></i>
          <input type="text" name="commune" class="form-control @error('commune') is-invalid @enderror"
                 placeholder="Ex : Antananarivo Renivohitra" value="{{ old('commune') }}" required>
        </div>
        @error('commune')
          <span class="text-danger small">{{ $message }}</span>
        @enderror
      </div>

      <!-- Téléphone -->
      <div class="mb-3">
        <label class="form-label">Téléphone <span class="text-danger">*</span></label>
        <div class="input-icon">
          <i class="bi bi-telephone"></i>
          <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                 placeholder="034 00 000 00" value="{{ old('phone') }}" required>
        </div>
        @error('phone')
          <span class="text-danger small">{{ $message }}</span>
        @enderror
      </div>

      <!-- CIN -->
      <div class="mb-3">
        <label class="form-label">CIN (Carte d'Identité Nationale) <span class="text-danger">*</span></label>
        <div class="input-icon">
          <i class="bi bi-card-text"></i>
          <input type="text" name="cin" class="form-control @error('cin') is-invalid @enderror"
                 placeholder="Ex: 101 234 567 890" value="{{ old('cin') }}" required>
        </div>
        @error('cin')
          <span class="text-danger small">{{ $message }}</span>
        @enderror
        <small class="text-muted">Format : 3 chiffres + 3 chiffres + 3 chiffres + 3 chiffres</small>
      </div>


      <div class="mb-3">
        <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
        <div class="input-icon position-relative">
          <i class="bi bi-lock"></i>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                 placeholder="••••••••" required id="register-password" oninput="checkStrength(this.value)">
          <button type="button" class="toggle-eye" onclick="togglePwd('register-password', this)">
            <i class="bi bi-eye"></i>
          </button>
        </div>
        @error('password')
          <span class="text-danger small">{{ $message }}</span>
        @enderror
        <div class="strength-bar">
          <span id="bar1"></span><span id="bar2"></span><span id="bar3"></span><span id="bar4"></span>
        </div>
        <small class="text-muted">Minimum 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre</small>
      </div>

      <!-- Confirmation mot de passe -->
      <div class="mb-4">
        <label class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
        <div class="input-icon position-relative">
          <i class="bi bi-lock"></i>
          <input type="password" name="password_confirmation" class="form-control"
                 placeholder="••••••••" required id="register-password-confirm">
          <button type="button" class="toggle-eye" onclick="togglePwd('register-password-confirm', this)">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-brass w-100">
        <i class="bi bi-person-plus me-1"></i> update le compte
      </button>
    </form>
    </div>
    </div>
</main>
</div>
@endsection