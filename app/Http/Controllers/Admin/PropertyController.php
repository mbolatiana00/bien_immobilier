<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {

        $properties = Property::with('owner', 'images')->paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    public function create(){
        $owners = Owner::all(['id', 'first_name', 'last_name','address', 'commune', 'fokontany','phone', 'email']);
      
        return view('admin.properties.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'type'        => ['required', 'in:appartement,maison,terrain,bureau,commerce,entrepot'],
            'status'      => ['required', 'in:disponible,loue,maintenance,indisponible'],
            'address'     => ['required', 'string', 'max:255'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'surface_m2'  => ['nullable', 'numeric', 'min:0'],
            'rooms'       => ['nullable', 'integer', 'min:0'],
            'owner_id'    => ['required', 'exists:owners,id'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('properties', 'public');
        }

        $property = Property::create($data);

        if (isset($path)) {
            $property->images()->create(['path' => $path, 'is_primary' => true]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Bien enregistré avec succès.');
    }

    public function show(Property $property)
    {
        $property->load('owner', 'images', 'contracts.tenant');
        $similarProperties = Property::where('type', $property->type)
            ->where('id', '!=', $property->id)
            ->take(3)
            ->get();

        return view('admin.properties.show', compact('property', 'similarProperties'));
    }

    public function edit(Property $property)
    {
        $owners = Owner::all(['id', 'first_name', 'last_name', 'address', 'commune', 'fokontany', 'phone', 'email']);
        return view('admin.properties.edit', compact('property', 'owners'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'type'        => ['required', 'in:appartement,maison,terrain,bureau,commerce,entrepot'],
            'status'      => ['required', 'in:disponible,loue,maintenance,indisponible'],
            'address'     => ['required', 'string', 'max:255'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'surface_m2'  => ['nullable', 'numeric', 'min:0'],
            'rooms'       => ['nullable', 'integer', 'min:0'],
            'owner_id'    => ['required', 'exists:owners,id'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:4096'],
        ]);

        $property->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Bien mis à jour.');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Bien supprimé.');
    }
}