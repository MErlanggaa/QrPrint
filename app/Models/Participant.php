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
        'campus',
        'role',
        'attendance_mode',
        'breakout_room',
        'article_number',
        'merchandise_eligible',
        'merchandise_claimed',
        'merchandise_claimed_at',
        'custom_data',
        'status_venue',
        'venue_checked_in_at',
        'status_attendance',
        'attended_at',
        'notes',
    ];

    protected $casts = [
        'custom_data' => 'array',
        'merchandise_eligible' => 'boolean',
        'merchandise_claimed' => 'boolean',
        'merchandise_claimed_at' => 'datetime',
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

    /**
     * Check if check-in at venue / Gate 1 is finished.
     */
    public function isCheckedInVenue(): bool
    {
        return in_array($this->status_venue, ['checked_in', 'selesai']);
    }

    /**
     * Check if status is completed (Selesai).
     */
    public function isCompleted(): bool
    {
        return in_array($this->status_venue, ['checked_in', 'selesai']);
    }

    public function isAttended(): bool
    {
        return in_array($this->status_attendance, ['present', 'selesai']);
    }

    public function isMerchandiseEligible(): bool
    {
        return (bool) $this->merchandise_eligible;
    }

    public function isMerchandiseClaimed(): bool
    {
        return (bool) $this->merchandise_claimed;
    }

    /**
     * Get clean normalized role: Peserta, Panitia, Undangan, Narasumber
     */
    public function getFormattedRoleAttribute(): string
    {
        $role = trim($this->role ?? 'Peserta');
        $lower = strtolower($role);

        if (str_contains($lower, 'panitia')) return 'PANITIA';
        // Narasumber/Speaker dikategorikan sebagai UNDANGAN
        if (str_contains($lower, 'narasumber') || str_contains($lower, 'speaker')) return 'UNDANGAN';
        if (str_contains($lower, 'undangan') || str_contains($lower, 'vip') || str_contains($lower, 'guest')) return 'UNDANGAN';
        return 'PESERTA';
    }
}
