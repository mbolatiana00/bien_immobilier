<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Owner;
use App\Models\Tenant;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth');
    }

    /**
     * Affiche le formulaire de connexion (GET /login).
     */
    public function showLogin()
    {
        return view('auth');
    }

    /**
     * Affiche le formulaire d'inscription (GET /register).
     */
    public function showRegister()
    {
        return view('auth');
    }

    /**
     * Traite la connexion (POST /login).
     */
    public function login(LoginRequest $request)
    {
        $request->authenticate();
        $user = Auth::user();

        if ($user instanceof User) {
            $user->last_login_at = now();
            $user->save();
        }

        $request->session()->regenerate();

        return redirect()->intended($this->dashboardRouteFor($user));
    }

    /**
     * Traite l'inscription (POST /register).
     * Crée le compte User + la fiche métier (Owner ou Tenant) associée.
     */
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $roleSlug = in_array($data['role'] ?? null, ['owner', 'tenant', 'client'], true)
            ? $data['role']
            : 'tenant';

        $user = DB::transaction(function () use ($data, $roleSlug) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => $roleSlug,
                'status'   => 'actif',
            ]);

            [$firstName, $lastName] = $this->splitName($data['name']);

            if ($roleSlug === 'owner') {
                Owner::create([
                    'user_id'    => $user->id,
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                    'phone'      => $data['phone'],
                    'email'      => $data['email'],
                    'cin'        => $data['cin'],
                    'address'    => $data['address'],
                    'commune'    => $data['commune'],
                ]);
            } elseif( $roleSlug === 'tenant') {
                Tenant::create([
                    'user_id'    => $user->id,
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                    'phone'      => $data['phone'],
                    'email'      => $data['email'],
                    'cin'        => $data['cin'],
                    'address'    => $data['address'],
                ]);
            }else if( $roleSlug === 'client') {
                Client::create([
                    'user_id'    => $user->id,
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                    'phone'      => $data['phone'],
                    'email'      => $data['email'],
                    'cin'        => $data['cin'],
                    'address'    => $data['address'],
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended($this->dashboardRouteFor($user));
    }

    /**
     * Déconnexion (POST /logout).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Détermine la route de redirection selon le rôle de l'utilisateur.
     */
    private function dashboardRouteFor(User $user): string
    {
        return match ($user->role) {
            'admin'  => route('admin.dashboard'),
            'owner'  => route('owner.dashboard'),
            'tenant' => route('tenant.dashboard'),
            'client' => route('client.dashboard'),
            default  => route('login'),
        };
    }

    /**
     * Sépare un nom complet en prénom / nom.
     */
    private function splitName(string $fullName): array
    {
        $parts = explode(' ', trim($fullName), 2);

        return [$parts[0], $parts[1] ?? ''];
    }
}