@extends('client.index')

@section('client-content')

<div class="page-head">
  <div>
    <span class="eyebrow">Dépôt de dossier</span>
    <h2>{{ $property->title }}</h2>
    <p>{{ $property->commune ?? $property->address }} — {{ number_format($property->rent_amount, 0, ',', ' ') }} Ar / mois</p>
  </div>
</div>

@if ($existing)
  <div class="dossier-card p-4">
    <div class="alert-ledger mb-0">
      <i class="bi bi-info-circle"></i>
      <span>
        Vous avez déjà un dossier en cours pour ce bien
        (référence {{ $existing->reference }}, statut : {{ $existing->statusLabel() }}).
      </span>
    </div>
    <a href="{{ route('client.dashboard') }}" class="btn btn-outline-ledger mt-3">
      <i class="bi bi-arrow-left me-1"></i> Retour à mon dossier
    </a>
  </div>
@else
  <div class="dossier-card p-4" style="max-width:560px;">
    @if ($errors->any())
      <div class="alert-ledger mb-3">
        <i class="bi bi-exclamation-triangle"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form action="{{ route('client.properties.request.store', $property) }}" method="POST">
      @csrf

      <div class="mb-3">
        <label class="form-label">Message pour l'agence (optionnel)</label>
        <textarea name="message" class="form-control" rows="4"
                  placeholder="Précisez votre situation, date d'emménagement souhaitée, questions éventuelles...">{{ old('message') }}</textarea>
      </div>

      <button type="submit" class="btn btn-brass w-100">
        <i class="bi bi-send me-1"></i> Déposer mon dossier
      </button>
    </form>
  </div>
@endif

@endsection