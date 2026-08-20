<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class CreateOwnerPropertyController extends Controller
{
  
    public function index()
    {
        return view('owner.create-property');
    }

    
    public function create()
    {
        return $this->index();
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:appartement,maison,terrain,bureau,commerce,entrepot'],
            'address' => ['required', 'string', 'max:255'],
            'commune' => ['nullable', 'string', 'max:255'],
            'surface_m2' => ['nullable', 'numeric', 'min:0'],
            'rooms' => ['nullable', 'integer', 'min:0'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $owner = Auth::user()->owner;
        abort_if(!$owner, 403, 'Aucun profil propriétaire associé.');

        unset($data['image']);

        $property = $owner->properties()->create($data);

        if ($request->hasFile('image')) {
            $property->images()->create([
                'path' => $request->file('image')->store('properties', 'public'),
                'is_primary' => true,
            ]);
        }

        return redirect()->route('owner.properties')->with('success', 'Bien ajouté avec succès.');
    }

    
    public function show(string $id)
    {
        
    }

    
    public function edit(string $id)
    {
        
    }

    public function update(Request $request, string $id)
    {
        
    }

   
    public function destroy(string $id)
    {
        
    }
}
