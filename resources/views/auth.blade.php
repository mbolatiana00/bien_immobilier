@extends('layouts.app')
@vite(['resources/css/app.css','resources/css/auth.css','resources/js/app.js', 'resources/js/auth.js'])

@section('content')

<div id="auth-app">

    <aside class="brand-panel">
      <div>
        <div class="mark">C</div>
        <h1>Cadastre</h1>
        <div class="tagline">Gestion des biens · MG</div>
      </div>
      <div class="brand-quote">
        <p>« Un registre bien tenu vaut mieux qu'une mémoire fidèle. »</p>
        <span>Principe du cadastre</span>
      </div>

      <div class="brand-foot">
        <div><strong>128</strong>Biens enregistrés</div>
        <div><strong>94</strong>Contrats actifs</div>
        <div><strong>41</strong>Propriétaires</div>
      </div>
    </aside>

    <!-- ================= FORM PANEL ================= -->
    <main class="form-panel">
      <div class="auth-card">

        <span class="auth-eyebrow">Accès au registre</span>

        <div class="auth-tabs">
            <button type="button" class="{{ $errors->hasBag('register') ? '' : 'active' }}" data-tab="login">
                Connexion
            </button>

            <button type="button" class="{{ $errors->hasBag('register') ? 'active' : '' }}" data-tab="register">
                Créer un compte
            </button>
        </div>

        <!-- ============ LOGIN FORM ============ -->
        <div id="tab-login" class="{{ $errors->hasBag('register') ? 'd-none' : '' }}">
          <h2>Bon retour</h2>
          <p>Connectez-vous pour accéder au tableau de bord.</p>

          @if ($errors->hasBag('login'))
            <div class="alert-ledger" id="login-error">
              <i class="bi bi-exclamation-triangle"></i>
              <span>{{ $errors->getBag('login')->first() }}</span>
            </div>
          @endif

          <form id="form-login" action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label class="form-label">Adresse e-mail</label>
              <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" class="form-control" placeholder="nom@cadastre.mg" value="{{ old('email') }}" required>
              </div>
            </div>

            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0">Mot de passe</label>
                <a href="#" class="font-mono" style="font-size:11.5px; color:var(--brass); text-decoration:none;">Mot de passe oublié ?</a>
              </div>
              <div class="input-icon position-relative">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required id="login-password">
                <button type="button" class="toggle-eye" onclick="togglePwd('login-password', this)"><i class="bi bi-eye"></i></button>
              </div>
            </div>

            <div class="form-check mb-4">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn btn-brass"><i class="bi bi-box-arrow-in-right me-1"></i> Se connecter</button>
          </form>

          <div class="switch-line">Pas encore de compte ? <a href="{{ route('register') }}" data-tab-link="register">Créer un compte</a></div>
        </div>

        <!-- ============ REGISTER FORM ============ -->
        <div id="tab-register" class="{{ $errors->hasBag('register') ? '' : 'd-none' }}">
          <h2>Créer un compte</h2>
          <p>Accès réservé aux membres de l'équipe Cadastre.</p>

          @if ($errors->hasBag('register') || $errors->any())
            <div class="alert-ledger" id="register-error">
              <i class="bi bi-exclamation-triangle"></i>
              <span>
                @if ($errors->hasBag('register'))
                  {{ $errors->getBag('register')->first() }}
                @else
                  {{ $errors->first() }}
                @endif
              </span>
            </div>
          @endif

          <form id="form-register" action="{{ route('register.post') }}" method="POST">
            @csrf

            <!-- Nom complet -->
            <div class="mb-3">
              <label class="form-label">Nom complet <span class="text-danger">*</span></label>
              <div class="input-icon">
                <i class="bi bi-person"></i>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       placeholder="Ex : Hery Rakoto" value="{{ old('name') }}" required>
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
                       placeholder="nom@cadastre.mg" value="{{ old('email') }}" required>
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

            <!-- Rôle -->
            <div class="mb-3">
              <label class="form-label">Je suis <span class="text-danger">*</span></label>
              <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Choisir...</option>
                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Propriétaire</option>
                <option value="tenant" {{ old('role') == 'tenant' ? 'selected' : '' }}>Locataire</option>
                <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>Client (recherche de bien)</option>
              </select>
              @error('role')
                <span class="text-danger small">{{ $message }}</span>
              @enderror
            </div>

            <!-- Mot de passe -->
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

            <!-- Conditions -->
            <div class="form-check mb-4">
              <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" required>
              <label class="form-check-label" for="terms">J'accepte les conditions d'utilisation du registre <span class="text-danger">*</span></label>
              @error('terms')
                <span class="text-danger small d-block">{{ $message }}</span>
              @enderror
            </div>

            <button type="submit" class="btn btn-brass w-100">
              <i class="bi bi-person-plus me-1"></i> Créer le compte
            </button>
          </form>

          <div class="switch-line">Déjà inscrit ? <a href="{{ route('login') }}" data-tab-link="login">Se connecter</a></div>
        </div>

      </div>
    </main>
  </div>
@endsection