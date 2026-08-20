<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\PropertyRequest;
use Illuminate\Http\Request;
use App\Http\services\PropertyRequestWorkflowService;
class OwnerRequestResponseController extends Controller
{
    public function respond(
        Request $request,
        PropertyRequest $propertyRequest,
        string $action,
        PropertyRequestWorkflowService $workflow
    ) {
        abort_unless($request->hasValidSignature(), 403, "Ce lien a expiré ou n'est plus valide.");
        abort_unless(in_array($action, ['accepter', 'refuser']), 404);

        if ($propertyRequest->status !== 'en_attente') {
            return view('owner.request-response', [
                'alreadyHandled'  => true,
                'propertyRequest' => $propertyRequest,
            ]);
        }

        $newStatus = $action === 'accepter' ? 'visite_planifiee' : 'refuse';

        $propertyRequest->status = $newStatus;

        $propertyRequest->save();

        return view('owner.request-response', [
            'alreadyHandled'  => false,
            'action'          => $action,
            'propertyRequest' => $propertyRequest->fresh(),
        ]);
    }
}
