<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PropertyRequestController extends Controller
{
    /**
     * Affiche le formulaire de dépôt de dossier pour un bien donné.
     */
    public function create(Property $property)
    {
        $client = Auth::user()->client;

        abort_if(!$client, 403, "Aucun profil client associé à ce compte.");
        abort_if($property->status !== 'disponible', 422, "Ce bien n'est plus disponible.");

        // Empêche un doublon de dossier actif sur le même bien
        $existing = $client->requests()
            ->where('property_id', $property->id)
            ->whereNotIn('status', ['refuse', 'contrat_signe'])
            ->first();

        return view('client.request-form', compact('property', 'existing'));
    }

    /**
     * Enregistre le dossier.
     */
    public function store(Request $request, Property $property)
    {
        $client = Auth::user()->client;

        abort_if(!$client, 403, "Aucun profil client associé à ce compte.");
        abort_if($property->status !== 'disponible', 422, "Ce bien n'est plus disponible.");

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $alreadyExists = $client->requests()
            ->where('property_id', $property->id)
            ->whereNotIn('status', ['refuse', 'contrat_signe'])
            ->exists();

        if ($alreadyExists) {
            return back()->withErrors(['message' => 'Vous avez déjà un dossier en cours pour ce bien.']);
        }

        $propertyRequest = DB::transaction(function () use ($client, $property, $validated) {
            return PropertyRequest::create([
                'reference'   => $this->generateReference(),
                'client_id'   => $client->id,
                'property_id' => $property->id,
                'status'      => 'en_attente',
                'message'     => $validated['message'] ?? null,
            ]);
        });

        return redirect()
            ->route('client.dashboard')
            ->with('success', "Votre dossier {$propertyRequest->reference} a bien été déposé.");
    }

    /**
     * Génère une référence unique du type DOS-2026-0001.
     */
    private function generateReference(): string
    {
        $year = now()->year;

        return DB::transaction(function () use ($year) {
            $count = PropertyRequest::whereYear('created_at', $year)->lockForUpdate()->count() + 1;

            return sprintf('DOS-%d-%04d', $year, $count);
        });
    }
}