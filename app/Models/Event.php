<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'city',
        'location',
        'date',
        'price_cents',
        'tickets_limit',
        'flyer_path',
        'is_active',
        'prenotazioni_attive',
        'accetta_stripe',
        'accetta_paypal',
        'manager_name',
        'manager_email',
        'manager_phone',
        'manager_whatsapp',
        'manager_instagram',
        'manager_qr_path',
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_active' => 'boolean',
        'prenotazioni_attive' => 'boolean',
        'accetta_stripe' => 'boolean',
        'accetta_paypal' => 'boolean',
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
