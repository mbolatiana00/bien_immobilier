<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Rapport d'occupation mensuelle par type de bien.
     */
    public function occupancy(Request $request)
    {
        // TODO : générer un vrai PDF (skill "pdf" disponible pour ça)
        // Pour l'instant, on affiche juste les données en attendant.
        return "Rapport d'occupation — à implémenter.";
    }

    /**
     * Rapport financier : encaissements, reversements, impayés.
     */
    public function financial(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $encaisse = Payment::where('status', 'paye')
            ->whereMonth('paid_date', $month)
            ->whereYear('paid_date', $year)
            ->sum('amount');

        $impayes = Payment::where('status', 'impaye')
            ->whereMonth('due_date', $month)
            ->whereYear('due_date', $year)
            ->sum('amount');

        // TODO : générer un vrai PDF (skill "pdf" disponible pour ça)
        return "Encaissé : {$encaisse} Ar — Impayés : {$impayes} Ar — à implémenter en PDF.";
    }
    public function unpaid(Request $request)
    {
        $unpaidPayments = Payment::where('status', 'impaye')
            ->with(['contract.property', 'contract.tenant'])
            ->latest('due_date')
            ->get();

        // TODO : générer un vrai PDF (skill "pdf" disponible pour ça)
        return view('admin.reports.unpaid', compact('unpaidPayments'));
    }
}