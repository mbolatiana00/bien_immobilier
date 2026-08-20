@extends('layouts.owner')

@section('title', 'Réponse à la demande')
@section('eyebrow', 'Demande de location')
@section('page-title', 'Réponse enregistrée')

@section('content')
	<div class="ledger-block response-panel">
		@if ($alreadyHandled ?? false)
			<div class="response-icon"><i class="bi bi-info-circle"></i></div>
			<h2>Cette demande a déjà été traitée</h2>
			<p class="text-muted">Son statut actuel est : <strong>{{ $propertyRequest->statusLabel() }}</strong>.</p>
		@else
			<div class="response-icon {{ ($action ?? '') === 'accepter' ? 'response-success' : 'response-danger' }}">
				<i class="bi {{ ($action ?? '') === 'accepter' ? 'bi-check2-circle' : 'bi-x-circle' }}"></i>
			</div>
			<h2>{{ ($action ?? '') === 'accepter' ? 'Demande acceptée' : 'Demande refusée' }}</h2>
			<p class="text-muted">La demande <strong>{{ $propertyRequest->reference }}</strong> concernant <strong>{{ $propertyRequest->property?->title ?? 'ce bien' }}</strong> a été mise à jour.</p>
			<div class="request-summary">
				<span>Nouveau statut</span>
				<strong>{{ $propertyRequest->statusLabel() }}</strong>
			</div>
		@endif

		<a href="{{ route('owner.dashboard') }}" class="btn-owner-primary">Retour au tableau de bord</a>
	</div>
@endsection
