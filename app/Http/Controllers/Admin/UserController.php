<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'role'     => ['required', 'in:admin,owner,tenant'],
            'status'   => ['required', 'in:actif,suspendu'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'role'     => $data['role'],
            'status'   => $data['status'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'unique:users,email,' . $user->id],
            'role'   => ['required', 'in:admin,owner,tenant'],
            'status' => ['required', 'in:actif,suspendu'],
        ]);

        $user->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Utilisateur mis à jour.');
    }

    public function toggleStatus(User $user)
    {
        $user->update([
            'status' => $user->status === 'actif' ? 'suspendu' : 'actif',
        ]);

        return back()->with('success', 'Statut mis à jour.');
    }
}