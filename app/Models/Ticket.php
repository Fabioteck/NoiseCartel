<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'telefono',
        'note',
        'tipo_tariffa',
        'prezzo_totale',
        'stripe_session_id',
        'ticket_code',
        'is_checked_in',
        'status',
    ];

    protected $casts = [
        'is_checked_in' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
