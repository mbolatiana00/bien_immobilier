@extends('layouts.owner')

@section('title', 'Demandes reçues')
@section('eyebrow', 'Suivi locatif')
@section('page-title', 'Demandes reçues')
@section('content')
<div class="ledger-block">
    <h2>Demandes de location</h2>
    <p class="text-muted">Examinez les demandes reçues pour vos biens et faites avancer leur statut.</p>
    <div class="table-responsive">
    <table class="ledger-table">
        <thead>
            <tr>
                <th>Bien</th>
                <th>Client</th>
                <th>Référence</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
                <tr>
                    <td class="property-title">{{ $req->property->title }}</td>
                    <td>{{ $req->client->user->name ?? $req->client->name ?? 'N/A' }}</td>
                    <td>{{ $req->reference }}</td>
                    <td><span class="status-pill {{ $req->status }}">{{ $req->statusLabel() }}</span></td>
                    <td>
                        @php
                            $next = match($req->status) {
                                'en_attente'       => 'visite_planifiee',
                                'visite_planifiee' => 'dossier_valide',
                                'dossier_valide'   => 'contrat_signe',
                                default             => null,
                            };
                            $nextLabel = match($next) {
                                'visite_planifiee' => 'Planifier la visite',
                                'dossier_valide'   => 'Valider le dossier',
                                'contrat_signe'    => 'Signer le contrat',
                                default             => null,
                            };
                        @endphp

                        @if($next)
                            <form action="{{ route('owner.requests.advance', $req) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="{{ $next }}">
                                <button type="submit" class="btn btn-sm btn-brass">{{ $nextLabel }}</button>
                            </form>
                            <form action="{{ route('owner.requests.advance', $req) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="refuse">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Refuser</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection