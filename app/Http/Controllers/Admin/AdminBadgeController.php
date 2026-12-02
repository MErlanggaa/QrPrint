<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminBadgeController extends Controller
{
    /**
     * Show badge designer for Blueprint barcode printer.
     */
    public function showDesigner(Event $event)
    {
        $config = $event->resolved_label_config;
        $fields = $event->fields()->get();

        return view('admin.badge.designer', compact('event', 'config', 'fields'));
    }

    /**
     * Save badge layout configuration.
     */
    public function saveConfig(Request $request, Event $event)
    {
        $validated = $request->validate([
            'header_title'          => ['nullable', 'string', 'max:150'],
            'sub_header'            => ['nullable', 'string', 'max:150'],
            'show_event_name'       => ['nullable', 'boolean'],
            'show_participant_name' => ['nullable', 'boolean'],
            'custom_field_key'      => ['nullable', 'string', 'max:50'],
            'show_barcode'          => ['nullable', 'boolean'],
            'show_timestamp'        => ['nullable', 'boolean'],
            'footer_note'           => ['nullable', 'string', 'max:255'],
            'label_width_mm'        => ['nullable', 'integer', 'in:58,80,100'],
            'font_size'             => ['required', 'in:small,normal,large,xlarge'],
            'campus_font_size'      => ['nullable', 'in:small,normal,large,xlarge'],
            'alignment'             => ['required', 'in:center,left'],
            'role_font_size'        => ['nullable', 'in:small,normal,large,xlarge'],
            'role_label_peserta'    => ['nullable', 'string', 'max:60'],
            'role_label_panitia'    => ['nullable', 'string', 'max:60'],
            'role_label_undangan'   => ['nullable', 'string', 'max:60'],
            'role_label_default'    => ['nullable', 'string', 'max:60'],
        ]);

        $existing = $event->resolved_label_config;

        $config = array_merge($existing, [
            'header_title'          => $validated['header_title'] ?? $existing['header_title'] ?? $event->title,
            'sub_header'            => $validated['sub_header'] ?? '',
            'show_event_name'       => $request->boolean('show_event_name'),
            'show_participant_name' => $request->boolean('show_participant_name', true),
            'custom_field_key'      => $validated['custom_field_key'] ?? 'prodi',
            'show_barcode'          => $request->boolean('show_barcode'),
            'show_timestamp'        => $request->boolean('show_timestamp'),
            'footer_note'           => $validated['footer_note'] ?? '',
            'label_width_mm'        => (int) ($validated['label_width_mm'] ?? 80),
            'font_size'             => $validated['font_size'],
            'campus_font_size'      => $validated['campus_font_size'] ?? 'normal',
            'alignment'             => $validated['alignment'],
            'role_font_size'        => $validated['role_font_size'] ?? 'normal',
            'role_label_peserta'    => strtoupper(trim($validated['role_label_peserta'] ?? 'PESERTA')) ?: 'PESERTA',
            'role_label_panitia'    => strtoupper(trim($validated['role_label_panitia'] ?? 'PANITIA')) ?: 'PANITIA',
            'role_label_undangan'   => strtoupper(trim($validated['role_label_undangan'] ?? 'UNDANGAN')) ?: 'UNDANGAN',
            'role_label_default'    => strtoupper(trim($validated['role_label_default'] ?? '')),
        ]);

        $event->update(['label_config' => $config]);

        return redirect()->route('admin.events.badge.designer', $event)
            ->with('success', 'Desain cetak stiker (80x40mm) berhasil disimpan!');
    }
}
