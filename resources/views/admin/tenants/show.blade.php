@extends('layouts.app')

@section('title', 'Locataire')

@section('content')
<main class="content container py-4">
	<div class="page-head"><div><span class="eyebrow">Détail locataire</span><h2>{{ $tenant->full_name }}</h2><p>{{ $tenant->email ?? 'Aucun e-mail renseigné' }}</p></div><a href="{{ route('admin.dashboard') }}#tenants" class="btn-outline-ledger">Retour</a></div>
	<div class="dossier-card p-4"><div class="row g-4">
		<div class="col-md-6"><strong>Téléphone</strong><div>{{ $tenant->phone ?? '—' }}</div></div>
		<div class="col-md-6"><strong>Profession</strong><div>{{ $tenant->profession ?? '—' }}</div></div>
		<div class="col-md-6"><strong>Adresse</strong><div>{{ $tenant->address ?? '—' }}</div></div>
		<div class="col-md-6"><strong>Contrats</strong><div>{{ $tenant->contracts()->count() }}</div></div>
		<div class="col-md-6"><strong>Contact d’urgence</strong><div>{{ $tenant->emergency_contact_name ?? '—' }}</div></div>
		<div class="col-md-6"><strong>Téléphone d’urgence</strong><div>{{ $tenant->emergency_contact_phone ?? '—' }}</div></div>
	</div></div>
</main>
@endsection
