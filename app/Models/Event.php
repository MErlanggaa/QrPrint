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
        'online_checkin_active',
        'online_checkin_token',
        'label_config',
        'email_template',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'online_checkin_active' => 'boolean',
        'label_config' => 'array',
        'email_template' => 'array',
        'event_date' => 'date',
    ];

    /**
     * Get email template configuration with sensible defaults.
     */
    public function getResolvedEmailTemplateAttribute(): array
    {
        $default = [
            'subject' => 'E-Tiket & Barcode Registrasi SNMIP 2026 - {name}',
            'header_title' => 'SNMIP 2026',
            'header_subtitle' => 'Seminar Nasional Manajemen Industri dan Rantai Pasok',
            'venue_info' => '3 DESEMBER 2026 • AUDITORIUM MNC UNIVERSITY',
            'greeting_text' => "Yth. {name},\n\nTerima kasih telah melakukan registrasi pada SNMIP 2026. Simpan email ini dan tunjukkan Barcode / QR Code di bawah ini saat tiba di Meja Registrasi.",
            'instructions' => "1. Tunjukkan barcode ini di Meja Registrasi (Auditorium MNC University).\n2. Panitia akan men-scan barcode untuk mencetak Stiker ID Card (80x40 mm) Anda.\n3. Status kehadiran Anda otomatis berubah menjadi Selesai.",
            'footer_text' => 'Politeknik APP Jakarta • MNC University • MNP • UNIBI',
            'primary_color' => '#0f2b5c',
            'accent_color' => '#f59e0b',
        ];

        return array_merge($default, (array) ($this->email_template ?? []));
    }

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
            'label_width_mm' => 80,
            'font_size' => 'normal',
            'campus_font_size' => 'normal',
            'alignment' => 'left',
            'role_font_size' => 'normal',
            'role_label_peserta' => 'PESERTA',
            'role_label_panitia' => 'PANITIA',
            'role_label_undangan' => 'UNDANGAN',
            'role_label_default' => '',
        ];

        return array_merge($default, $this->label_config ?? []);
    }
}

