@extends('layouts.owner')

@section('title', 'Paiements')
@section('eyebrow', 'Registre financier')
@section('page-title', 'Paiements reçus')

@section('content')
	@php
		$totalPaid = $payments->getCollection()->where('status', 'paye')->sum('amount');
		$totalPending = $payments->getCollection()->whereIn('status', ['en_attente', 'retard'])->sum('amount');
	@endphp

	<div class="stat-row">
		<div class="stat-card">
			<span class="stat-label">Paiements affichés</span>
			<div class="stat-value">{{ $payments->total() }}</div>
		</div>
		<div class="stat-card">
			<span class="stat-label">Encaissé sur cette page</span>
			<div class="stat-value">{{ number_format($totalPaid, 0, ',', ' ') }} <small>Ar</small></div>
		</div>
		<div class="stat-card">
			<span class="stat-label">En attente ou en retard</span>
			<div class="stat-value">{{ number_format($totalPending, 0, ',', ' ') }} <small>Ar</small></div>
		</div>
	</div>

	<div class="ledger-block">
		<div class="section-heading">
			<div>
				<h2>Historique des paiements</h2>
				<p class="text-muted">Les paiements liés à vos biens, classés par échéance.</p>
			</div>
		</div>
		<div class="table-responsive">
			<table class="ledger-table">
				<thead>
					<tr>
						<th>Référence</th>
						<th>Bien</th>
						<th>Locataire</th>
						<th>Échéance</th>
						<th>Montant</th>
						<th>Statut</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($payments as $payment)
						@php
							$statusClass = match ($payment->status) {
								'paye' => 'paye',
								'retard', 'impaye' => 'retard',
								default => 'en_attente',
							};
						@endphp
						<tr>
							<td class="property-title">{{ $payment->reference ?? 'PAY-' . str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</td>
							<td>{{ $payment->contract?->property?->title ?? 'Bien supprimé' }}</td>
							<td>{{ $payment->contract?->tenant?->full_name ?? '—' }}</td>
							<td>{{ $payment->due_date?->format('d/m/Y') ?? '—' }}</td>
							<td>{{ number_format($payment->amount, 0, ',', ' ') }} Ar</td>
							<td><span class="status-pill {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $payment->status)) }}</span></td>
						</tr>
					@empty
						<tr><td colspan="6" class="empty-row">Aucun paiement enregistré pour le moment.</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
		@if ($payments->hasPages())
			<div class="mt-3">{{ $payments->links() }}</div>
		@endif
	</div>
@endsection
