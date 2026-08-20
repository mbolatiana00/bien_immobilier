@extends('layouts.app')

@section('title', 'Propriétaire')

@section('content')
<main class="content container py-4">
	<div class="page-head">
		<div><span class="eyebrow">Détail propriétaire</span><h2>{{ $owner->full_name }}</h2><p>{{ $owner->email ?? 'Aucun e-mail renseigné' }}</p></div>
		<div class="d-flex gap-2"><a href="{{ route('admin.owners.edit', $owner) }}" class="btn btn-brass"><i class="bi bi-pencil"></i> Modifier</a><a href="{{ route('admin.dashboard') }}#owners" class="btn-outline-ledger">Retour</a></div>
	</div>
	<div class="dossier-card p-4"><div class="row g-4">
		<div class="col-md-6"><strong>Téléphone</strong><div>{{ $owner->phone ?? '—' }}</div></div>
		<div class="col-md-6"><strong>CIN</strong><div>{{ $owner->cin ?? '—' }}</div></div>
		<div class="col-md-6"><strong>Adresse</strong><div>{{ $owner->address ?? '—' }}</div></div>
		<div class="col-md-6"><strong>Commune</strong><div>{{ $owner->commune ?? '—' }}</div></div>
		<div class="col-md-6"><strong>Biens gérés</strong><div>{{ $owner->properties()->count() }}</div></div>
		<div class="col-12"><strong>Notes</strong><div>{{ $owner->notes ?? '—' }}</div></div>
	</div></div>
</main>
@endsection
