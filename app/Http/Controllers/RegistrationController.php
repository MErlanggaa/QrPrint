<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationTicketMail;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /**
     * Public landing page:
     * In single event mode, directly redirect to the active event's registration page.
     */
    public function index()
    {
        $event = Event::where('is_active', true)->first();

        if ($event) {
            return redirect()->route('public.register', $event->slug);
        }

        $events = Event::withCount('participants')->orderBy('event_date', 'asc')->get();
        return view('public.events_index', compact('events'));
    }

    /**
     * Show registration form for a specific event.
     */
    public function showForm(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->with('fields')
            ->firstOrFail();

        if (!$event->is_active) {
            return view('public.event_closed', compact('event'));
        }

        return view('public.register', compact('event'));
    }

    /**
     * Process participant registration with strict duplicate checks for Email and Name,
     * and automatically sends e-ticket with barcode via email.
     */
    public function store(Request $request, string $slug)
    {
        $event = Event::where('slug', $slug)
            ->with('fields')
            ->firstOrFail();

        if (!$event->is_active) {
            return back()->with('error', 'Pendaftaran untuk kegiatan ini sudah ditutup.');
        }

        // Base validation rules: Nama, Email, and Mode Kehadiran are compulsory core fields
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'attendance_mode' => ['required', 'in:offline,online'],
        ];

        // Dynamic validation rules from event fields
        foreach ($event->fields as $field) {
            $fieldKey = 'field_' . $field->field_name;
            $fieldRules = [];

            if ($field->is_required) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            if ($field->field_type === 'email') {
                $fieldRules[] = 'email';
            } elseif ($field->field_type === 'number') {
                $fieldRules[] = 'numeric';
            } else {
                $fieldRules[] = 'string';
            }

            $rules[$fieldKey] = $fieldRules;
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi untuk pengiriman barcode tiket.',
            'email.email' => 'Format alamat email tidak valid.',
            'attendance_mode.required' => 'Pilih mode kehadiran (Offline atau Online).',
            'attendance_mode.in' => 'Mode kehadiran tidak valid.',
        ]);

        $cleanEmail = strtolower(trim($validated['email']));
        $cleanName = trim($validated['name']);

        // 1. Strict Duplicate Check: Email
        $existingEmail = Participant::where('event_id', $event->id)
            ->whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])
            ->first();

        if ($existingEmail) {
            return back()->withInput()->with('error', "Pendaftaran Gagal: Email '{$cleanEmail}' sudah terdaftar pada kegiatan ini! Anda tidak dapat mendaftar dua kali.");
        }

        // 2. Strict Duplicate Check: Name
        $existingName = Participant::where('event_id', $event->id)
            ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($cleanName)])
            ->first();

        if ($existingName) {
            // If this participant was pre-registered via Excel without an email,
            // link this email to them and send their barcode (preserving their role & merchandise!)
            if (empty($existingName->email)) {
                $existingName->email = $cleanEmail;
                $existingName->attendance_mode = $validated['attendance_mode'];
                if (!empty($campus) && $existingName->campus === 'MNC UNIVERSITY') {
                    $existingName->campus = $campus;
                }
                $existingName->save();

                $emailSentMessage = '';
                try {
                    Mail::to($cleanEmail)->send(new RegistrationTicketMail($existingName, $event));
                    $emailSentMessage = " Barcode e-tiket resmi telah dikirim ke Gmail Anda ({$cleanEmail}).";
                } catch (\Throwable $e) {
                    Log::warning("Gagal mengirim email e-tiket ke {$cleanEmail}: " . $e->getMessage());
                    $emailSentMessage = " (Simulasi pengiriman email berhasil dicatat).";
                }

                return redirect()->route('public.ticket', ['slug' => $event->slug, 'ticket_code' => $existingName->ticket_code])
                    ->with('success', "Pendaftaran berhasil! Anda terverifikasi sebagai {$existingName->formatted_role}.{$emailSentMessage} Simpan barcode tiket Anda di bawah ini.");
            }

            return back()->withInput()->with('error', "Pendaftaran Gagal: Nama '{$cleanName}' sudah terdaftar pada kegiatan ini! Anda tidak dapat mendaftar dengan nama yang sama.");
        }

        // Collect custom data
        $customData = [];
        foreach ($event->fields as $field) {
            $fieldKey = 'field_' . $field->field_name;
            $customData[$field->field_name] = $request->input($fieldKey, null);
        }

        // Resolve campus and role
        $campus = $request->input('field_campus') 
            ?? $request->input('campus') 
            ?? $request->input('field_instansi') 
            ?? 'MNC UNIVERSITY';

        $role = $request->input('field_role') 
            ?? $request->input('role') 
            ?? 'Peserta';

        // Generate unique ticket code and numeric barcode
        $slugPrefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $event->slug), 0, 5));
        do {
            $ticketCode = 'TKT-' . $slugPrefix . '-' . strtoupper(Str::random(6));
        } while (Participant::where('ticket_code', $ticketCode)->exists());

        do {
            $barcodeNumber = date('ymd') . rand(1000, 9999);
        } while (Participant::where('barcode_number', $barcodeNumber)->exists());

        $participant = Participant::create([
            'event_id' => $event->id,
            'ticket_code' => $ticketCode,
            'barcode_number' => $barcodeNumber,
            'name' => $cleanName,
            'email' => $cleanEmail,
            'campus' => $campus,
            'role' => $role,
            'attendance_mode' => $validated['attendance_mode'],
            'merchandise_eligible' => false,
            'merchandise_claimed' => false,
            'custom_data' => $customData,
            'status_venue' => 'unattended',
            'status_attendance' => 'absent',
        ]);

        // Send Email with Barcode & QR Code
        $emailSentMessage = '';
        try {
            Mail::to($cleanEmail)->send(new RegistrationTicketMail($participant, $event));
            $emailSentMessage = " Barcode e-tiket resmi telah dikirim ke Gmail Anda ({$cleanEmail}).";
        } catch (\Throwable $e) {
            Log::warning("Gagal mengirim email e-tiket ke {$cleanEmail}: " . $e->getMessage());
            $emailSentMessage = " (Simulasi pengiriman email berhasil dicatat ke sistem).";
        }

        return redirect()->route('public.ticket', ['slug' => $event->slug, 'ticket_code' => $participant->ticket_code])
            ->with('success', 'Pendaftaran berhasil!' . $emailSentMessage . ' Simpan barcode tiket Anda di bawah ini.');
    }

    /**
     * Show participant ticket and QR code.
     */
    public function showTicket(string $slug, string $ticket_code)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $participant = Participant::where('event_id', $event->id)
            ->where('ticket_code', $ticket_code)
            ->firstOrFail();

        return view('public.ticket', compact('event', 'participant'));
    }

    /**
     * Search and retrieve participant ticket.
     */
    public function searchTicket(Request $request)
    {
        $query = trim($request->input('q', ''));
        $results = collect();

        if (!empty($query)) {
            $results = Participant::with('event')
                ->where(function ($q) use ($query) {
                    $q->where('ticket_code', 'LIKE', "%{$query}%")
                      ->orWhere('name', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%")
                      ->orWhere('campus', 'LIKE', "%{$query}%")
                      ->orWhere('barcode_number', 'LIKE', "%{$query}%");
                })
                ->latest()
                ->take(10)
                ->get();
        }

        return view('public.ticket_lookup', compact('query', 'results'));
    }

    /**
     * Show Online Self Check-in page (opened by scanning Panitia's QR Code).
     */
    public function showOnlineCheckin(Request $request, string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $token = (string) $request->query('token', '');

        $isTokenValid = !empty($event->online_checkin_token) && hash_equals($event->online_checkin_token, $token);
        $cookieKey = 'online_checkin_event_' . $event->id;
        $lockedTicketCode = $request->cookie($cookieKey);
        $lockedParticipant = null;

        if ($lockedTicketCode) {
            $lockedParticipant = Participant::where('event_id', $event->id)
                ->where('ticket_code', $lockedTicketCode)
                ->first();
        }

        return view('public.online_checkin', compact(
            'event',
            'token',
            'isTokenValid',
            'lockedParticipant'
        ));
    }

    /**
     * Process Online Self Check-in (Nama, Email, Asal, Breakout Room, Nomor Artikel + 1-Device Lock).
     */
    public function processOnlineCheckin(Request $request, string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $token = (string) $request->input('token', '');

        if (empty($event->online_checkin_token) || !hash_equals($event->online_checkin_token, $token)) {
            return back()->with('error', 'QR Code atau link absensi tidak valid / sudah diperbarui oleh panitia. Silakan scan ulang QR terbaru.');
        }

        if (!$event->online_checkin_active) {
            return back()->with('error', 'Absensi Online sedang ditutup oleh panitia.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'campus' => ['required', 'string', 'max:255'],
            'breakout_room' => ['required', 'string', 'max:100'],
            'article_number' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'campus.required' => 'Asal kampus / instansi wajib diisi.',
            'breakout_room.required' => 'Breakout room wajib diisi.',
            'article_number.required' => 'Nomor artikel wajib diisi.',
        ]);

        $cleanName = trim($validated['name']);
        $cleanEmail = strtolower(trim($validated['email']));
        $cleanCampus = trim($validated['campus']);
        $cleanRoom = trim($validated['breakout_room']);
        $cleanArticle = trim($validated['article_number']);

        // 1. Find existing participant by email in this event
        $participant = Participant::where('event_id', $event->id)
            ->whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])
            ->first();

        // 2. Device Lock check via cookie
        $cookieKey = 'online_checkin_event_' . $event->id;
        $existingDeviceTicket = $request->cookie($cookieKey);
        if ($existingDeviceTicket && (!$participant || strtoupper($existingDeviceTicket) !== strtoupper($participant->ticket_code))) {
            return back()->withInput()->with('error', 'Perangkat ini sudah digunakan untuk absensi online peserta lain (1 perangkat = 1 absen).');
        }

        // 3. Check if already checked in offline at venue
        if ($participant && $participant->isCompleted()) {
            return back()->withInput()->with('error', 'Anda sudah tercatat hadir secara Offline di lokasi acara.');
        }

        if ($participant) {
            $participant->update([
                'name' => $cleanName,
                'campus' => $cleanCampus,
                'attendance_mode' => 'online',
                'breakout_room' => $cleanRoom,
                'article_number' => $cleanArticle,
                'status_attendance' => 'present',
                'attended_at' => $participant->attended_at ?? now(),
            ]);
        } else {
            $slugPrefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $event->slug), 0, 5));
            do {
                $ticketCode = 'TKT-' . $slugPrefix . '-' . strtoupper(Str::random(6));
            } while (Participant::where('ticket_code', $ticketCode)->exists());

            do {
                $barcodeNumber = date('ymd') . rand(1000, 9999);
            } while (Participant::where('barcode_number', $barcodeNumber)->exists());

            $participant = Participant::create([
                'event_id' => $event->id,
                'ticket_code' => $ticketCode,
                'barcode_number' => $barcodeNumber,
                'name' => $cleanName,
                'email' => $cleanEmail,
                'campus' => $cleanCampus,
                'role' => 'Peserta',
                'attendance_mode' => 'online',
                'breakout_room' => $cleanRoom,
                'article_number' => $cleanArticle,
                'merchandise_eligible' => false,
                'merchandise_claimed' => false,
                'status_venue' => 'unattended',
                'status_attendance' => 'present',
                'attended_at' => now(),
            ]);
        }

        $cookie = cookie($cookieKey, $participant->ticket_code, 60 * 24);

        return redirect()->route('public.online-checkin', ['slug' => $event->slug, 'token' => $token])
            ->withCookie($cookie)
            ->with('success', "Absensi Online berhasil! Terima kasih {$participant->name}, kehadiran Anda telah dicatat.");
    }
}
