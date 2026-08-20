<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropertyContactMail;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $client = Auth::user()->client;

        abort_if(! $client, 403, 'Aucun profil client associé à ce compte.');

        $requests = $client->requests()->with('property')->latest()->get();
        $activeRequest = $requests->first(fn ($request) => ! in_array($request->status, ['refuse', 'contrat_signe']))
            ?? $requests->first();

        $stats = [
            'dossiers_total' => $requests->count(),
            'dossiers_actifs' => $requests->whereNotIn('status', ['refuse', 'contrat_signe'])->count(),
            'visites_prevues' => $requests->where('status', 'visite_planifiee')->count(),
        ];

        return view('client.dashboard', compact('client', 'requests', 'activeRequest', 'stats'));
    }

    public function browseProperties(Request $request)
    {
        $query = Property::query()->where('status', 'disponible')->with('owner');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('min_price')) {
            $query->where('rent_amount', '>=', (float) $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('rent_amount', '<=', (float) $request->max_price);
        }

        $properties = $query->latest()->paginate(9)->appends($request->query());

        return view('client.browse', compact('properties'));
    }

    public function show(Property $property)
    {
        $client = Auth::user()?->client;

        abort_if(! $client, 403, 'Aucun profil client associé à ce compte.');

        $property->load('owner');

        $existingRequest = $client->requests()
            ->where('property_id', $property->id)
            ->whereNotIn('status', ['refuse', 'contrat_signe'])
            ->first();

        return view('client.property-detail', compact('property', 'client', 'existingRequest'));
    }

    public function rent(Property $property)
    {
        $client = Auth::user()->client;
        abort_if(!$client, 403, "Aucun profil client associé à ce compte.");
    
        if ($property->status !== 'disponible') {
            return back()->with('error', "Ce bien n'est pas disponible à la location.");
        }
    
        $already = $client->requests()
            ->where('property_id', $property->id)
            ->whereNotIn('status', ['refuse'])
            ->exists();
    
        if ($already) {
            return back()->with('error', "Vous avez déjà une demande en cours pour ce bien.");
        }
    
        $client->requests()->create([
            'property_id' => $property->id,
            'status'      => 'en_attente',
            'reference'   => 'DOS-' . strtoupper(uniqid()),
            ]);
    
        return redirect()
            ->route('client.properties.show', $property)
            ->with('success', "Votre demande de location a été envoyée avec succès.");
    }
    public function contactOwner(Request $request, Property $property)
{
    $client = Auth::user()->client;
    abort_if(!$client, 403, "Aucun profil client associé à ce compte.");

    $request->validate([
        'message' => 'required|string|max:2000',
    ]);

    if (!$property->owner || !$property->owner->email) {
        return back()->with('error', "Ce propriétaire n'a pas d'adresse email renseignée.");
    }

    $senderName  = $client->name ?? Auth::user()->name ?? Auth::user()->email;
    $senderEmail = Auth::user()->email;

    if (!$senderEmail) {
        return back()->with('error', "Votre compte n'a pas d'adresse email valide.");
    }

    Mail::to($property->owner->email)->send(new PropertyContactMail(
        property: $property,
        senderName: $senderName,
        senderEmail: $senderEmail,
        messageBody: $request->message,
    ));

    return back()->with('success', "Votre message a été envoyé au propriétaire.");
}
}
