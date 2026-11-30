<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GateScannerController extends Controller
{
    /**
     * Venue Check-in & Auto-Print Scanner view.
     * Focused on the active single event (SNMIP 2026).
     */
    public function scanVenue(Request $request)
    {
        $activeEvent = Event::where('is_active', true)->first();
        $events = Event::all();
        $selectedEventId = $activeEvent?->id ?? $events->first()?->id;

        return view('panitia.scan_venue', compact('events', 'activeEvent', 'selectedEventId'));
    }

    /**
     * API: Process Barcode / QR Code Scan.
     * Changes participant status directly to "selesai", checks merchandise, and prepares 80x40mm print.
     */
    public function processScanVenue(Request $request)
    {
        $rawCode = trim($request->input('code', ''));
        $eventId = $request->input('event_id');

        if (empty($rawCode)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode Barcode / QR kosong atau tidak terbaca.',
            ], 422);
        }

        // Clean code: if scanned URL, extract ticket code or numeric barcode
        $cleanCode = $rawCode;
        if (preg_match('/(TKT-[A-Z0-9\-]+)/i', $rawCode, $matches)) {
            $cleanCode = strtoupper($matches[1]);
        }

        $query = Participant::with('event')
            ->where(function ($q) use ($cleanCode) {
                $q->where('ticket_code', $cleanCode)
                  ->orWhere('barcode_number', $cleanCode);
            });

        if (!empty($eventId)) {
            $query->where('event_id', $eventId);
        }

        $participant = $query->first();

        // Fallback: if not found by barcode/ticket code, search by Name or Email
        // (helpful when guests uploaded from Excel do not have their barcode with them)
        if (!$participant) {
            $nameQuery = Participant::with('event')
                ->where(function ($q) use ($cleanCode) {
                    $q->where('name', 'LIKE', "%{$cleanCode}%")
                      ->orWhere('email', 'LIKE', "%{$cleanCode}%");
                });

            if (!empty($eventId)) {
                $nameQuery->where('event_id', $eventId);
            }

            $participant = $nameQuery->first();
        }

        if (!$participant) {
            return response()->json([
                'status' => 'error',
                'message' => "Data tamu atau barcode tidak ditemukan dalam sistem. (Pencarian: '{$cleanCode}')",
            ], 404);
        }

        $event = $participant->event;
        $campus = $participant->campus ?? $participant->getCustomValue('campus', 'MNC UNIVERSITY');
        $role = $participant->formatted_role;

        // Check if already completed
        if ($participant->isCompleted()) {
            // Jika sebelumnya belum klaim merchandise tapi berhak, otomatis klaim saat di-scan ulang
            if ($participant->isMerchandiseEligible() && !$participant->isMerchandiseClaimed()) {
                $participant->update([
                    'merchandise_claimed' => true,
                    'merchandise_claimed_at' => now(),
                ]);
            }

            return response()->json([
                'status' => 'already_checked_in',
                'message' => "STATUS: SELESAI. Peserta sudah pernah melakukan verifikasi tiket sebelumnya!",
                'checked_in_at' => $participant->venue_checked_in_at?->translatedFormat('d F Y, H:i:s') ?? '-',
                'participant' => [
                    'id' => $participant->id,
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'campus' => $campus,
                    'role' => $role,
                    'ticket_code' => $participant->ticket_code,
                    'barcode_number' => $participant->barcode_number,
                    'event_title' => $event->title,
                    'merchandise_eligible' => $participant->isMerchandiseEligible(),
                    'merchandise_claimed' => $participant->isMerchandiseClaimed(),
                    'merchandise_claimed_at' => $participant->merchandise_claimed_at?->format('H:i') ?? null,
                ],
                'print_url' => route('panitia.print-label', ['ticket_code' => $participant->ticket_code]),
            ]);
        }

        // Update status to "selesai" dan otomatis ceklis klaim merchandise jika berhak
        $updateData = [
            'status_venue' => 'selesai',
            'status_attendance' => 'selesai',
            'venue_checked_in_at' => now(),
            'attended_at' => now(),
        ];

        if ($participant->isMerchandiseEligible() && !$participant->isMerchandiseClaimed()) {
            $updateData['merchandise_claimed'] = true;
            $updateData['merchandise_claimed_at'] = now();
        }

        $participant->update($updateData);

        return response()->json([
            'status' => 'success',
            'message' => 'Verifikasi Berhasil! Status peserta berubah menjadi: SELESAI.' . ($participant->isMerchandiseClaimed() ? ' Merchandise otomatis terceklis (Sudah Diambil).' : ''),
            'checked_in_at' => $participant->venue_checked_in_at->translatedFormat('d F Y, H:i:s'),
            'participant' => [
                'id' => $participant->id,
                'name' => $participant->name,
                'email' => $participant->email,
                'campus' => $campus,
                'role' => $role,
                'ticket_code' => $participant->ticket_code,
                'barcode_number' => $participant->barcode_number,
                'event_title' => $event->title,
                'merchandise_eligible' => $participant->isMerchandiseEligible(),
                'merchandise_claimed' => $participant->isMerchandiseClaimed(),
                'merchandise_claimed_at' => $participant->merchandise_claimed_at?->format('H:i') ?? null,
            ],
            'print_url' => route('panitia.print-label', ['ticket_code' => $participant->ticket_code]),
        ]);
    }

    /**
     * API: Claim merchandise directly from scanner.
     */
    public function claimMerchandise(Request $request)
    {
        $ticketCode = trim($request->input('ticket_code', ''));
        $participant = Participant::where('ticket_code', $ticketCode)->first();

        if (!$participant) {
            return response()->json([
                'status' => 'error',
                'message' => 'Peserta tidak ditemukan.',
            ], 404);
        }

        if (!$participant->merchandise_eligible) {
            return response()->json([
                'status' => 'error',
                'message' => 'Peserta ini tidak tercatat berhak mendapatkan merchandise.',
            ], 400);
        }

        $participant->update([
            'merchandise_claimed' => true,
            'merchandise_claimed_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Merchandise berhasil diserahkan kepada ' . $participant->name,
            'claimed_at' => now()->format('H:i'),
        ]);
    }

    /**
     * Dedicated printable 80x40mm sticker/badge view.
     */
    public function printLabel(Request $request, string $ticket_code)
    {
        $participant = Participant::with('event')
            ->where('ticket_code', $ticket_code)
            ->firstOrFail();

        $event = $participant->event;
        $config = $event->resolved_label_config;

        $campus = $participant->campus ?? $participant->getCustomValue('campus', 'MNC UNIVERSITY');
        $role = $participant->formatted_role;
        $autoPrint = $request->query('auto', '1') === '1';

        return view('panitia.print_label', compact('participant', 'event', 'config', 'campus', 'role', 'autoPrint'));
    }

    /**
     * Gate 2: Inside venue attendance scanner view.
     */
    public function scanAbsensi(Request $request)
    {
        $activeEvent = Event::where('is_active', true)->first();
        $events = Event::all();
        $selectedEventId = $activeEvent?->id ?? $events->first()?->id;

        return view('panitia.scan_absensi', compact('events', 'activeEvent', 'selectedEventId'));
    }

    /**
     * API: Process Gate 2 Barcode Scan.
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
                'message' => "Barcode tidak ditemukan pada kegiatan ini. ({$barcode})",
            ], 404);
        }

        $participant->update([
            'status_venue' => 'selesai',
            'status_attendance' => 'selesai',
            'attended_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Status peserta telah SELESAI & terverifikasi.',
            'attended_at' => $participant->attended_at->translatedFormat('d F Y, H:i:s'),
            'participant' => [
                'id' => $participant->id,
                'name' => $participant->name,
                'campus' => $participant->campus ?? $participant->getCustomValue('campus', '-'),
                'role' => $participant->formatted_role,
                'ticket_code' => $participant->ticket_code,
                'barcode_number' => $participant->barcode_number,
                'merchandise_eligible' => $participant->isMerchandiseEligible(),
            ],
        ]);
    }

    /**
     * Display QR Code for Online Participants to scan (Panitia Screen Share).
     */
    public function qrOnline(Request $request)
    {
        $event = Event::where('is_active', true)->first() ?? Event::first();

        if (!$event) {
            return redirect()->route('admin.dashboard')->with('error', 'Belum ada event aktif.');
        }

        if (empty($event->online_checkin_token)) {
            $event->update(['online_checkin_token' => Str::random(24)]);
        }

        $checkinUrl = route('public.online-checkin', [
            'slug' => $event->slug,
            'token' => $event->online_checkin_token,
        ]);

        $totalOnlineRegistered = Participant::where('event_id', $event->id)
            ->where('attendance_mode', 'online')
            ->count();

        $totalOnlineAttended = Participant::where('event_id', $event->id)
            ->where('attendance_mode', 'online')
            ->whereIn('status_attendance', ['present', 'selesai'])
            ->count();

        return view('panitia.qr_online', compact(
            'event',
            'checkinUrl',
            'totalOnlineRegistered',
            'totalOnlineAttended'
        ));
    }

    /**
     * Toggle Online Check-in open/closed.
     */
    public function toggleOnlineCheckin(Event $event)
    {
        $event->update([
            'online_checkin_active' => !$event->online_checkin_active,
        ]);

        $statusText = $event->online_checkin_active ? 'DIBUKA' : 'DITUTUP';
        return back()->with('success', "Absensi Online berhasil {$statusText}.");
    }

    /**
     * Regenerate QR Token for Online Check-in (invalidates old shared links/screenshots).
     */
    public function regenerateOnlineToken(Event $event)
    {
        $event->update([
            'online_checkin_token' => Str::random(24),
        ]);

        return back()->with('success', 'Token & QR Code Absensi Online berhasil diperbarui. QR lama tidak lagi berlaku.');
    }
}
