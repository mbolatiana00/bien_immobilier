@extends('layouts.app')

@section('title', 'Contrat')

@section('content')
<main class="content container py-4">
	<div class="page-head">
		<div>
			<span class="eyebrow">Détail du contrat</span>
			<h2>Contrat #{{ $contract->id }}</h2>
			<p>{{ $contract->property?->title ?? 'Bien supprimé' }} · {{ $contract->tenant?->full_name ?? 'Locataire supprimé' }}</p>
		</div>
		<a href="{{ route('admin.dashboard') }}#contracts" class="btn-outline-ledger"><i class="bi bi-arrow-left"></i> Retour</a>
	</div>

	<div class="dossier-card p-4">
		<div class="row g-4">
			<div class="col-md-6"><strong>Bien</strong><div>{{ $contract->property?->title ?? '—' }}</div></div>
			<div class="col-md-6"><strong>Locataire</strong><div>{{ $contract->tenant?->full_name ?? '—' }}</div></div>
			<div class="col-md-4"><strong>Début</strong><div>{{ $contract->start_date?->format('d/m/Y') ?? '—' }}</div></div>
			<div class="col-md-4"><strong>Fin</strong><div>{{ $contract->end_date?->format('d/m/Y') ?? '—' }}</div></div>
			<div class="col-md-4"><strong>Statut</strong><div>{{ ucfirst($contract->status) }}</div></div>
			<div class="col-md-4"><strong>Loyer mensuel</strong><div>{{ number_format($contract->rent_amount, 0, ',', ' ') }} Ar</div></div>
		</div>
	</div>
</main>
@endsection
