@extends('layouts.owner')

@section('title', 'Contrats')
@section('eyebrow', 'Suivi locatif')
@section('page-title', 'Mes contrats')

@section('content')
    <div class="stat-row">
        <div class="stat-card"><span class="stat-label">Contrats</span><div class="stat-value">{{ $contracts->total() }}</div></div>
        <div class="stat-card"><span class="stat-label">Actifs</span><div class="stat-value">{{ $contracts->getCollection()->where('status', 'actif')->count() }}</div></div>
    </div>

    <div class="ledger-block">
        <h2>Registre des contrats</h2>
        <div class="table-responsive">
            <table class="ledger-table">
                <thead><tr><th>Référence</th><th>Bien</th><th>Locataire</th><th>Période</th><th>Loyer</th><th>Statut</th></tr></thead>
                <tbody>
                    @forelse ($contracts as $contract)
                        <tr>
                            <td class="property-title">{{ $contract->reference }}</td>
                            <td>{{ $contract->property?->title ?? 'Bien supprimé' }}</td>
                            <td>{{ $contract->tenant?->full_name ?? '—' }}</td>
                            <td>{{ $contract->start_date?->format('d/m/Y') ?? '—' }}<br>{{ $contract->end_date?->format('d/m/Y') ?? 'En cours' }}</td>
                            <td>{{ number_format($contract->rent_amount, 0, ',', ' ') }} Ar</td>
                            <td><span class="status-pill {{ $contract->status }}">{{ ucfirst(str_replace('_', ' ', $contract->status)) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-row">Aucun contrat enregistré pour vos biens.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($contracts->hasPages())<div class="mt-3">{{ $contracts->links() }}</div>@endif
    </div>
@endsection