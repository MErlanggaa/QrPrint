<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;

class GateScannerController extends Controller
{
    /**
     * Gate 1: Venue Check-in & Auto-Print Scanner view.
     */
    public function scanVenue(Request $request)
    {
        $events = Event::where('is_active', true)->get();
        $selectedEventId = $request->query('event_id', $events->first()?->id);

        return view('panitia.scan_venue', compact('events', 'selectedEventId'));
    }

    /**
     * API: Process Gate 1 QR Code Scan.
     */
    public function processScanVenue(Request $request)
    {
        $rawCode = trim($request->input('code', ''));
        $eventId = $request->input('event_id');

        if (empty($rawCode)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode QR kosong atau tidak terbaca.',
            ], 422);
        }

        // Clean code: if scanned URL, extract ticket code
        $ticketCode = $rawCode;
        if (preg_match('/(TKT-[A-Z0-9\-]+)/i', $rawCode, $matches)) {
            $ticketCode = strtoupper($matches[1]);
        }

        $query = Participant::with('event')->where('ticket_code', $ticketCode);
        if (!empty($eventId)) {
            $query->where('event_id', $eventId);
        }

        $participant = $query->first();

        if (!$participant) {
            return response()->json([
                'status' => 'error',
                'message' => "Tiket tidak terdaftar atau tidak sesuai kegiatan terpilih. (Kode: {$ticketCode})",
            ], 404);
        }

        $event = $participant->event;
        $labelConfig = $event->resolved_label_config;
        $customFieldKey = $labelConfig['custom_field_key'] ?? 'prodi';
        $customFieldValue = $participant->getCustomValue($customFieldKey, '-');

        // Check if already checked in at venue
        if ($participant->isCheckedInVenue()) {
            return response()->json([
                'status' => 'already_checked_in',
                'message' => 'Peserta sudah pernah ditukar tiket / masuk venue sebelumnya!',
                'checked_in_at' => $participant->venue_checked_in_at?->translatedFormat('d F Y, H:i:s') ?? '-',
                'participant' => [
                    'id' => $participant->id,
                    'name' => $participant->name,
                    'ticket_code' => $participant->ticket_code,
                    'barcode_number' => $participant->barcode_number,
                    'custom_value' => $customFieldValue,
                    'event_title' => $event->title,
                ],
                'print_url' => route('panitia.print-label', ['ticket_code' => $participant->ticket_code]),
            ]);
        }

        // Mark as checked in
        $participant->update([
            'status_venue' => 'checked_in',
            'venue_checked_in_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in Gate 1 berhasil! Menyiapkan cetak label barcode...',
            'checked_in_at' => $participant->venue_checked_in_at->translatedFormat('d F Y, H:i:s'),
            'participant' => [
                'id' => $participant->id,
                'name' => $participant->name,
                'ticket_code' => $participant->ticket_code,
                'barcode_number' => $participant->barcode_number,
                'custom_value' => $customFieldValue,
                'event_title' => $event->title,
            ],
            'label_config' => $labelConfig,
            'print_url' => route('panitia.print-label', ['ticket_code' => $participant->ticket_code]),
        ]);
    }

    /**
     * Dedicated printable thermal badge/label view for Blueprint printer.
     */
    public function printLabel(Request $request, string $ticket_code)
    {
        $participant = Participant::with('event')
            ->where('ticket_code', $ticket_code)
            ->firstOrFail();

        $event = $participant->event;
        $config = $event->resolved_label_config;

        $customFieldKey = $config['custom_field_key'] ?? 'prodi';
        $customFieldValue = $participant->getCustomValue($customFieldKey, '-');

        $autoPrint = $request->query('auto', '1') === '1';

        return view('panitia.print_label', compact('participant', 'event', 'config', 'customFieldValue', 'autoPrint'));
    }

    /**
     * Gate 2: Inside venue attendance scanner view.
     */
    public function scanAbsensi(Request $request)
    {
        $events = Event::where('is_active', true)->get();
        $selectedEventId = $request->query('event_id', $events->first()?->id);

        return view('panitia.scan_absensi', compact('events', 'selectedEventId'));
    }

    /**
     * API: Process Gate 2 Barcode Scan for inside venue attendance.
     */
    public function processScanAbsensi(Request $request)
    {
        $barcode = trim($request->input('barcode', ''));
        $eventId = $request->input('event_id');

        if (empty($barcode)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Barcode kosong atau tidak terbaca.',
            ], 422);
        }

        // Clean barcode or ticket code
        $cleanCode = $barcode;
        if (preg_match('/(TKT-[A-Z0-9\-]+)/i', $barcode, $matches)) {
            $cleanCode = strtoupper($matches[1]);
        }

        $query = Participant::with('event')
            ->where(function ($q) use ($cleanCode) {
                $q->where('barcode_number', $cleanCode)
                  ->orWhere('ticket_code', $cleanCode);
            });

        if (!empty($eventId)) {
            $query->where('event_id', $eventId);
        }

        $participant = $query->first();

        if (!$participant) {
            return response()->json([
                'status' => 'error',
                'message' => "Barcode tidak ditemukan atau tidak terdaftar pada kegiatan ini. ({$barcode})",
            ], 404);
        }

        // Gate 2 Rule: Participant MUST be checked in at Gate 1 first!
        if (!$participant->isCheckedInVenue()) {
            return response()->json([
                'status' => 'not_checked_in',
                'message' => 'PERINGATAN: Peserta ini BELUM melakukan check-in di Gate 1 / belum menukarkan tiket fisik!',
                'participant' => [
                    'id' => $participant->id,
                    'name' => $participant->name,
                    'ticket_code' => $participant->ticket_code,
                    'barcode_number' => $participant->barcode_number,
                ],
            ], 400);
        }

        // Check if already attended
        if ($participant->isAttended()) {
            return response()->json([
                'status' => 'already_attended',
                'message' => 'Peserta sudah melakukan absensi di dalam venue sebelumnya.',
                'attended_at' => $participant->attended_at?->translatedFormat('d F Y, H:i:s') ?? '-',
                'participant' => [
                    'id' => $participant->id,
                    'name' => $participant->name,
                    'ticket_code' => $participant->ticket_code,
                    'barcode_number' => $participant->barcode_number,
                ],
            ]);
        }

        // Mark attended
        $participant->update([
            'status_attendance' => 'present',
            'attended_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Absensi berhasil dicatat!',
            'attended_at' => $participant->attended_at->translatedFormat('d F Y, H:i:s'),
            'participant' => [
                'id' => $participant->id,
                'name' => $participant->name,
                'ticket_code' => $participant->ticket_code,
                'barcode_number' => $participant->barcode_number,
            ],
        ]);
    }
}
