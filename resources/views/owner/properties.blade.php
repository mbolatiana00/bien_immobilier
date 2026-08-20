@extends('layouts.owner')

@section('title', 'Mes biens')
@section('eyebrow', 'Registre immobilier')
@section('page-title', 'Mes biens')

@section('content')
	<div class="stat-row">
		<div class="stat-card">
			<span class="stat-label">Biens enregistrés</span>
			<div class="stat-value">{{ $properties->total() }}</div>
		</div>
		<div class="stat-card">
			<span class="stat-label">Loués sur cette page</span>
			<div class="stat-value">{{ $properties->getCollection()->where('status', 'loue')->count() }}</div>
		</div>
	</div>

	<div class="ledger-block">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h2 class="mb-0">Inventaire de mes biens</h2>
			<a href="{{ route('owner.properties.create') }}" class="btn btn-brass"><i class="bi bi-plus-lg"></i> Ajouter un bien</a>
		</div>
		<div class="table-responsive">
			<table class="ledger-table">
				<thead>
					<tr>
						<th>Bien</th>
						<th>Adresse</th>
						<th>Statut</th>
						<th>Locataire actuel</th>
						<th>Loyer</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($properties as $property)
						@php $contract = $property->activeContract->first(); @endphp
						<tr>
							<td class="property-title">{{ $property->title }}</td>
							<td>{{ $property->address ?? '—' }}</td>
							<td><span class="status-pill {{ $property->status }}">{{ ucfirst($property->status) }}</span></td>
							<td>{{ $contract?->tenant?->full_name ?? '—' }}</td>
							<td>{{ number_format($property->rent_amount, 0, ',', ' ') }} Ar</td>
						</tr>
					@empty
						<tr><td colspan="5" class="empty-row">Aucun bien enregistré pour le moment.</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
		@if ($properties->hasPages())
			<div class="mt-3">{{ $properties->links() }}</div>
		@endif
	</div>
@endsection
