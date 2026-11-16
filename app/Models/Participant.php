<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'ticket_code',
        'barcode_number',
        'name',
        'email',
        'custom_data',
        'status_venue',
        'venue_checked_in_at',
        'status_attendance',
        'attended_at',
        'notes',
    ];

    protected $casts = [
        'custom_data' => 'array',
        'venue_checked_in_at' => 'datetime',
        'attended_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function getCustomValue(string $key, $default = '-'): mixed
    {
        if (!is_array($this->custom_data)) {
            return $default;
        }

        return $this->custom_data[$key] ?? $default;
    }

    public function isCheckedInVenue(): bool
    {
        return $this->status_venue === 'checked_in';
    }

    public function isAttended(): bool
    {
        return $this->status_attendance === 'present';
    }
}

