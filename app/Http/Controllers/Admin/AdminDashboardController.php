<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\User;

class AdminDashboardController extends Controller
{
    /**
     * Affiche la page unique du registre, avec toutes les données
     * nécessaires à chaque section (chargées en une fois).
     */
    public function index()
    {
        return view('admin.index', [
            'stats'      => $this->buildStats(),
            'properties' => Property::with('owner')->latest()->paginate(5, ['*'], 'properties_page'),
            'contracts'  => Contract::with(['property', 'tenant'])->latest()->paginate(5, ['*'], 'contracts_page'),
            'tenants'    => Tenant::withCount('contracts')->latest()->paginate(5, ['*'], 'tenants_page'),
            'owners'     => Owner::withCount('properties')->latest()->paginate(5, ['*'], 'owners_page'),
            'payments'   => Payment::with(['contract.property', 'contract.tenant'])->latest()->paginate(5, ['*'], 'payments_page'),
            'users'      => User::latest()->paginate(10, ['*'], 'users_page'),
        ]);
    }

    /**
     * Calcule les indicateurs affichés dans les cartes KPI de chaque section.
     */
    private function buildStats(): array
    {
        return [
            // Biens
            'properties_total'     => Property::count(),
            'properties_loue'      => Property::where('status', 'loue')->count(),
            'properties_dispo'     => Property::where('status', 'disponible')->count(),
            'properties_entretien' => Property::where('status', 'maintenance')->count(),
            'revenus_mois'         => Contract::where('status', 'actif')->sum('rent_amount'),

            // Contrats
            'contracts_total'    => Contract::count(),
            'contracts_actifs'   => Contract::where('status', 'actif')->count(),
            'contracts_resilies' => Contract::where('status', 'resilie')->count(),
            'contracts_valeur'   => Contract::where('status', 'actif')->sum('rent_amount'),

            // Locataires
            'tenants_total'  => Tenant::count(),
            'tenants_nouveaux_mois' => Tenant::whereMonth('created_at', now()->month)
                                              ->whereYear('created_at', now()->year)
                                              ->count(),
            'payments_retard' => Payment::where('status', 'retard')->count(),

            // Propriétaires
            'owners_total'   => Owner::count(),
            'owners_reverse_mois' => Payment::whereHas('contract', fn ($q) => $q->where('status', 'actif'))
                                             ->where('status', 'paye')
                                             ->whereMonth('paid_date', now()->month)
                                             ->sum('amount'),

            // Paiements
            'payments_encaisse_mois' => Payment::where('status', 'paye')
                                                ->whereMonth('paid_date', now()->month)
                                                ->sum('amount'),
            'payments_attente' => Payment::where('status', 'en_attente')->sum('amount'),
            'payments_taux_recouvrement' => $this->tauxRecouvrement(),

            // Utilisateurs
            'users_total'      => User::count(),
            'users_admins'     => User::where('role', 'admin')->count(),
            'users_suspendus'  => User::where('status', 'suspendu')->count(),
        ];
    }

    private function tauxRecouvrement(): int
    {
        $total = Payment::whereMonth('due_date', now()->month)->count();
        if ($total === 0) {
            return 100;
        }

        $payes = Payment::whereMonth('due_date', now()->month)
                         ->where('status', 'paye')
                         ->count();

        return (int) round(($payes / $total) * 100);
    }
}