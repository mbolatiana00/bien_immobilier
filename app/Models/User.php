<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'last_login_at'     => 'datetime',
        ];
    }

    /**
     * Fiche propriétaire liée à ce compte, si elle existe.
     */
    public function owner(): HasOne
    {
        return $this->hasOne(Owner::class ,'user_id');
    }

    /**
     * Fiche locataire liée à ce compte, si elle existe.
     */
    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class, 'user_id');
    }
    /**
     * Fiche client liée à ce compte, si elle existe.
     */
    public function client(): HasOne
    {
        return $this->hasOne(Client::class, 'user_id');
    }
    /**
     * Vérifie si l'utilisateur a le rôle donné (admin, owner, tenant).
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isOwner(): bool
    {
        return $this->hasRole('owner');
    }

    public function isTenant(): bool
    {
        return $this->hasRole('tenant');
    }
    public function isClient(): bool {

        return $this->hasRole('client');
    }
}