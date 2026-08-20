@extends('layouts.app')

@section('title', 'Modifier un contrat')

@section('content')
<main class="content container py-4">
	<div class="page-head">
		<div>
			<span class="eyebrow">Contrat #{{ $contract->id }}</span>
			<h2>Modifier le contrat</h2>
			<p>Les actions de modification seront disponibles depuis ce dossier.</p>
		</div>
		<a href="{{ route('admin.contracts.show', $contract) }}" class="btn-outline-ledger"><i class="bi bi-arrow-left"></i> Détail</a>
	</div>

	<div class="dossier-card p-4">
		<div class="alert alert-info mb-0">Ce contrat est actuellement consultable. Aucun formulaire de mise à jour n’est encore relié à une route dédiée.</div>
	</div>
</main>
@endsection
