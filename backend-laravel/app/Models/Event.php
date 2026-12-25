<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'location',
        'event_date',
        'quota',
    ];

    // Relasi: Satu event memiliki banyak tiket
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}

