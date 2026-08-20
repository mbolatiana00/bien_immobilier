@extends('layouts.app')

@section('title', 'Modifier un propriétaire')

@section('content')
<main class="content container py-4">
	<div class="page-head"><div><span class="eyebrow">Propriétaire</span><h2>Modifier {{ $owner->full_name }}</h2></div><a href="{{ route('admin.owners.show', $owner) }}" class="btn-outline-ledger">Retour</a></div>
	<div class="dossier-card p-4"><div class="alert alert-info mb-0">La fiche est disponible en consultation. Aucun formulaire de mise à jour n’est encore relié à une route dédiée.</div></div>
</main>
@endsection
