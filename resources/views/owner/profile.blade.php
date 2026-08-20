@extends('layouts.owner')

@section('title', 'Profil')
@section('eyebrow', 'Compte propriétaire')
@section('page-title', 'Mon profil')

@section('content')
    <div class="ledger-block">
        <h2>Informations du propriétaire</h2>
        <div class="row g-4 mt-1">
            <div class="col-md-6"><span class="stat-label">Nom complet</span><div>{{ $owner?->full_name ?? 'Profil non renseigné' }}</div></div>
            <div class="col-md-6"><span class="stat-label">E-mail</span><div>{{ $owner?->email ?? auth()->user()->email }}</div></div>
            <div class="col-md-6"><span class="stat-label">Téléphone</span><div>{{ $owner?->phone ?? '—' }}</div></div>
            <div class="col-md-6"><span class="stat-label">CIN</span><div>{{ $owner?->cin ?? '—' }}</div></div>
            <div class="col-md-6"><span class="stat-label">Adresse</span><div>{{ $owner?->address ?? '—' }}</div></div>
            <div class="col-md-6"><span class="stat-label">Commune</span><div>{{ $owner?->commune ?? '—' }}</div></div>
        </div>
    </div>
@endsection