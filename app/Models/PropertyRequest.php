<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyRequest extends Model
{
    protected $table = 'property__requests';

    protected $fillable = [
        'reference',
        'client_id',
        'property_id',
        'status',
        'message',
        'visit_date',
        'admin_notes'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'en_attente'  => 'En attente',
            'visite_planifiee' => 'Visite planifiée',
            'dossier_valide' => 'Dossier valide',
            'contrat_signe' => 'Contrat signé',
            'refuse' => 'Refusé',
            default    => ucfirst($this->status),
        };
    }
    public function statusStep(): int
    {
        return match ($this->status) {
            'en_attente'  => 1,
            'visite_planifiee' => 2,
            'dossier_valide' => 3,
            'contrat_signe' => 4,
            'refuse' => 0,
            default    => 1,
        };
    }
}
