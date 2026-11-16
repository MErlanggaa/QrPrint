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
        'slug',
        'description',
        'location',
        'event_date',
        'is_active',
        'label_config',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'label_config' => 'array',
        'event_date' => 'date',
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(EventField::class)->orderBy('order_index');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    /**
     * Get label design configuration with sensible defaults.
     */
    public function getResolvedLabelConfigAttribute(): array
    {
        $default = [
            'header_title' => $this->title,
            'sub_header' => 'BADGE RESMI PESERTA',
            'show_event_name' => true,
            'show_participant_name' => true,
            'custom_field_key' => 'prodi',
            'show_barcode' => true,
            'show_timestamp' => true,
            'footer_note' => 'Scan barcode untuk absensi di dalam venue',
            'label_width_mm' => 58,
            'font_size' => 'normal',
            'alignment' => 'center',
        ];

        return array_merge($default, $this->label_config ?? []);
    }
}

