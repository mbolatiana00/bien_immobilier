@extends('layouts.owner')

@section('title', 'Tableau de bord')
@section('eyebrow', 'Registre du propriétaire')
@section('page-title', 'Tableau de bord')

@section('content')

    <div class="stat-row">
        <div class="stat-card">
            <span class="stat-label">Biens détenus</span>
            <div class="stat-value">{{ $stats['properties_total'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-label">Loués actuellement</span>
            <div class="stat-value">{{ $stats['properties_loue'] }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-label">Reversé ce mois</span>
            <div class="stat-value">{{ number_format($stats['reverse_mois'], 0, ',', ' ') }} <small>Ar</small></div>
        </div>
    </div>

    <div class="ledger-block">
        <h2>Mes biens</h2>
        <table class="ledger-table">
            <thead>
                <tr>
                    <th>Bien</th>
                    <th>Statut</th>
                    <th>Locataire actuel</th>
                    <th>Loyer</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($properties as $property)
                    <tr>
                        <td class="property-title">{{ $property->title }}</td>
                        <td><span class="status-pill {{ $property->status }}">{{ ucfirst($property->status) }}</span></td>
                        <td>
                            @if ($property->activeContract->first())
                                {{ $property->activeContract->first()->tenant->first_name }}
                                {{ $property->activeContract->first()->tenant->last_name }}
                            @else
                                <span class="tenant-dash">—</span>
                            @endif
                        </td>
                        <td>{{ number_format($property->rent_amount, 0, ',', ' ') }} Ar</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-row">Aucun bien enregistré pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection