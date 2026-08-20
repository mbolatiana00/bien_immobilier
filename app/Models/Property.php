<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id', 'title', 'type', 'address', 'commune', 'fokontany',
        'surface_m2', 'rooms', 'bathrooms', 'rent_amount', 'currency',
        'status', 'description', 'latitude', 'longitude',
    ];

    protected $casts = [
        'rent_amount' => 'decimal:2',
        'surface_m2'  => 'decimal:2',
        'latitude'    => 'decimal:7',
        'longitude'   => 'decimal:7',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function activeContract(): HasMany
    {
        return $this->hasMany(Contract::class)->where('status', 'actif');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'disponible');
    }
}