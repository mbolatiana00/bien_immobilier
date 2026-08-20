<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;
use App\Models\Contract;
class OwnerDashboardController extends Controller
{
    public function index()
    {
        $owner = Auth::user()->owner;

        $properties = $owner->properties()->with('activeContract.tenant')->get();

        $stats = [
            'properties_total' => $properties->count(),
            'properties_loue'  => $properties->where('status', 'loue')->count(),
            'reverse_mois'     => Payment::whereHas('contract.property', fn ($q) => $q->where('owner_id', $owner->id))
                                          ->where('status', 'paye')
                                          ->whereMonth('paid_date', now()->month)
                                          ->sum('amount'),
        ];

        return view('owner.dashboard', compact('properties', 'stats'));
    }

    public function properties()
    {
        $owner = Auth::user()->owner;
        $properties = $owner->properties()->with('activeContract.tenant')->paginate(10);

        return view('owner.properties', compact('properties'));
    }

    public function payments()
    {
        $owner = Auth::user()->owner;

        $payments = Payment::whereHas('contract.property', fn ($q) => $q->where('owner_id', $owner->id))
                            ->with('contract.property', 'contract.tenant')
                            ->latest('due_date')
                            ->paginate(15);

        return view('owner.payments', compact('payments'));
    }

    public function contracts()
    {
        $owner = Auth::user()->owner;

        $contracts = Contract::whereHas('property', fn ($q) => $q->where('owner_id', $owner->id))
            ->with(['property', 'tenant'])
            ->latest('start_date')
            ->paginate(15);

        return view('owner.contracts', compact('contracts'));
    }

    public function profile()
    {
        return view('owner.profile', ['owner' => Auth::user()->owner]);
    }
}