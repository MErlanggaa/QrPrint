<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /**
     * Public landing page: list active events.
     */
    public function index()
    {
        $events = Event::where('is_active', true)
            ->withCount('participants')
            ->orderBy('event_date', 'asc')
            ->get();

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
     * Process participant registration.
     */
    public function store(Request $request, string $slug)
    {
        $event = Event::where('slug', $slug)
            ->with('fields')
            ->firstOrFail();

        if (!$event->is_active) {
            return back()->with('error', 'Pendaftaran untuk kegiatan ini sudah ditutup.');
        }

        // Base validation rules: Nama and Email are compulsory core fields
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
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
            'email.required' => 'Email wajib diisi untuk mendaftar.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $cleanEmail = strtolower(trim($validated['email']));

        // Check if this email is already registered for this specific event
        $existing = Participant::where('event_id', $event->id)
            ->where('email', $cleanEmail)
            ->first();

        if ($existing) {
            return redirect()->route('public.ticket', ['slug' => $event->slug, 'ticket_code' => $existing->ticket_code])
                ->with('info', "Email '{$cleanEmail}' sudah terdaftar pada kegiatan ini! Tiket QR Anda telah dimuat di bawah ini.");
        }

        // Collect custom data
        $customData = [];
        foreach ($event->fields as $field) {
            $fieldKey = 'field_' . $field->field_name;
            $customData[$field->field_name] = $request->input($fieldKey, null);
        }

        // Generate unique ticket code and numeric barcode
        $slugPrefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $event->slug), 0, 4));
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
            'name' => $validated['name'],
            'email' => $cleanEmail,
            'custom_data' => $customData,
            'status_venue' => 'unattended',
            'status_attendance' => 'absent',
        ]);

        return redirect()->route('public.ticket', ['slug' => $event->slug, 'ticket_code' => $participant->ticket_code])
            ->with('success', 'Pendaftaran berhasil! Simpan atau unduh kode QR tiket Anda di bawah ini.');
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
                      ->orWhere('barcode_number', 'LIKE', "%{$query}%");
                })
                ->latest()
                ->take(10)
                ->get();
        }

        return view('public.ticket_lookup', compact('query', 'results'));
    }
}
