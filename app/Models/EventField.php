<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventField extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'label',
        'field_name',
        'field_type',
        'options',
        'is_required',
        'placeholder',
        'order_index',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'order_index' => 'integer',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get array of options if field_type is select.
     */
    public function getParsedOptionsAttribute(): array
    {
        if (empty($this->options)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->options))));
    }
}

