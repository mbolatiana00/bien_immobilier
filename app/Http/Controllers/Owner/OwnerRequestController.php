<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\PropertyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\services\PropertyRequestWorkflowService;
class OwnerRequestController extends Controller
{
    public function index()
    {
        $owner = Auth::user()->owner; 

        abort_if(!$owner, 403, "Aucun profil propriétaire associé.");

        $requests = PropertyRequest::whereHas('property', fn ($q) => $q->where('owner_id', $owner->id))
            ->with(['property', 'client.user'])
            ->latest()
            ->get();

        return view('owner.requests', compact('requests'));
    }

    public function advance(Request $request, PropertyRequest $propertyRequest, PropertyRequestWorkflowService $workflow)
    {
        $owner = Auth::user()->owner;
        abort_if(!$owner || $propertyRequest->property->owner_id !== $owner->id, 403);

        $request->validate([
            'status' => 'required|in:visite_planifiee,dossier_valide,contrat_signe,refuse',
        ]);

        if (method_exists($workflow, 'transition')) {
            $workflow->transition($propertyRequest, $request->status);
        } else {
            $propertyRequest->update(['status' => $request->status]);
        }

        return back()->with('success', "Le dossier est passé à l'étape « " . str_replace('_', ' ', $request->status) . " ».");
    }
}