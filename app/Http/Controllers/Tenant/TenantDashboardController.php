<?php

namespace App\Http\Controllers\Tenant;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
class TenantDashboardController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;
        $contract = $tenant->activeContract; // ou ->contracts()->latest()->first(), selon ta relation

        $payments = $contract?->payments()->latest()->get();
        //$properties = $tenant->properties()->with('activeContract.owner')->get();
        return view('tenant.dashboard', compact('tenant', 'contract', 'payments'));
    }
    public function properties()
    {
        $tenant = Auth::user()->tenant;
        // Logique pour récupérer les propriétés du locataire
        return view('tenant.properties', compact('tenant'));
    }
}
