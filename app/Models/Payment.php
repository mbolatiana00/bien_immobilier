<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'contract_id', 'amount', 'due_date', 'paid_date',
        'method', 'status', 'reference', 'notes',
    ];

    protected $casts = [
        'amount'    => 'decimal:2',
        'due_date'  => 'date',
        'paid_date' => 'date',
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function scopeLate($query)
    {
        return $query->where('status', 'retard');
    }

    public function scopeUnpaid($query)
    {
        return $query->whereIn('status', ['en_attente', 'retard']);
    }
}