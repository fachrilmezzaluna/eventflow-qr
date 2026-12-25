<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'event_id',
        'attendee_name',
        'attendee_email',
        'ticket_code',
        'is_checked_in',
        'checked_in_at',
    ];

    // Mengubah format data otomatis saat dibaca PHP
    protected $casts = [
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    // Relasi: Satu Ticket dimiliki oleh satu Event
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}