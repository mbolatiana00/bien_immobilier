<?php

namespace App\Http\services;

use App\Models\PropertyRequest;
use Illuminate\Validation\ValidationException;
use App\Mail\ClientRequestDecisionMail;
use Illuminate\Support\Facades\Mail;

class PropertyRequestWorkflowService{


    private const TRANSACTIONS = [
        'en_attente'       => ['visite_planifiee', 'refuse'],
        'visite_planifiee' => ['dossier_valide', 'refuse'],
        'dossier_valide'   => ['contrat_signe', 'refuse'],
        'contrat_signe'    => [],
        'refuse'           => [],
    ];

    public function transaction (
        PropertyRequest $propertyRequest , string $newStatus 
        ){
            $current = $propertyRequest->statusLabel();
            if(!in_array($newStatus, self::TRANSACTIONS[$current] ?? [], false)){
                throw ValidationException::withMessages(
                    [
                        'status' => "Impossible de passer de « {$current} » à « {$newStatus} »."
                    ]
                );
            }
            $propertyRequest->update(['status' => $newStatus]);
            if ($newStatus === "contrat_signe") {
                $propertyRequest->property->update(['status' => 'loue']);

            }
            if($newStatus === 'refuse'){
                $propertyRequest->property->update(['status' => 'disponible']);
            }
        }
        private function notifyClient(PropertyRequest $propertyRequest): void
        {
            $email = $propertyRequest->client?->user?->email ?? $propertyRequest->client?->email ?? null;
    
            if ($email) {
                Mail::to($email)->send(new ClientRequestDecisionMail($propertyRequest));
            }
        }  
}