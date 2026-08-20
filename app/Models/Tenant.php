<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'phone', 'email', 'cin',
        'address', 'emergency_contact_name', 'emergency_contact_phone',
        'profession', 'notes',
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }
 
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
