@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3">Espace locataire</h1>
            <p class="text-muted mb-0">Bienvenue, {{ auth()->user()->name }}</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-secondary btn-sm">Déconnexion</button>
        </form>
    </div>

    @if ($contract)
        <div class="card p-4 mb-4">
            <h2 class="h5 mb-3">Mon bail actuel</h2>
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Bien :</strong> {{ $contract->property->title }}</p>
                    <p class="mb-1"><strong>Adresse :</strong> {{ $contract->property->address }}</p>
                    <p class="mb-1"><strong>Loyer :</strong> {{ number_format($contract->rent_amount, 0, ',', ' ') }} Ar / mois</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Début :</strong> {{ $contract->start_date->format('d/m/Y') }}</p>
                    <p class="mb-1"><strong>Échéance :</strong> {{ $contract->end_date?->format('d/m/Y') ?? '—' }}</p>
                    <p class="mb-1"><strong>Statut :</strong> {{ ucfirst($contract->status) }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="card p-4 mb-4">
            <p class="text-muted mb-0">Aucun contrat actif pour le moment.</p>
        </div>
    @endif
</div>
@endsection