<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminEventController extends Controller
{
    public function index()
    {
        $events = Event::withCount([
            'participants',
            'participants as venue_count' => function ($q) {
                $q->where('status_venue', 'checked_in');
            },
            'participants as attended_count' => function ($q) {
                $q->where('status_attendance', 'present');
            }
        ])->latest()->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        if ($request->filled('slug')) {
            $request->merge(['slug' => Str::slug($request->input('slug'))]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:100', 'unique:events,slug'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = !empty($validated['slug']) 
            ? Str::slug($validated['slug']) 
            : Str::slug($validated['title']);

        if (empty($slug)) {
            $slug = 'event-' . time();
        }

        // Ensure unique slug
        $baseSlug = $slug;
        $counter = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $event = Event::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'label_config' => [
                'header_title' => strtoupper($validated['title']),
                'sub_header' => 'BADGE RESMI PESERTA',
                'show_event_name' => true,
                'show_participant_name' => true,
                'custom_field_key' => 'prodi',
                'show_barcode' => true,
                'show_timestamp' => true,
                'footer_note' => 'Tunjukkan barcode ini untuk absensi di dalam venue',
                'label_width_mm' => 58,
                'font_size' => 'normal',
                'alignment' => 'center',
            ],
        ]);

        // Create standard default fields: Prodi, Alamat, WhatsApp
        EventField::create([
            'event_id' => $event->id,
            'label' => 'Program Studi',
            'field_name' => 'prodi',
            'field_type' => 'text',
            'is_required' => true,
            'placeholder' => 'Contoh: Teknik Informatika',
            'order_index' => 1,
        ]);

        EventField::create([
            'event_id' => $event->id,
            'label' => 'Alamat Domisili',
            'field_name' => 'alamat',
            'field_type' => 'text',
            'is_required' => true,
            'placeholder' => 'Contoh: Kota Malang',
            'order_index' => 2,
        ]);

        EventField::create([
            'event_id' => $event->id,
            'label' => 'Nomor WhatsApp',
            'field_name' => 'whatsapp',
            'field_type' => 'tel',
            'is_required' => true,
            'placeholder' => 'Contoh: 08123456789',
            'order_index' => 3,
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', "Kegiatan '{$event->title}' berhasil dibuat dengan formulir awal!");
    }

    public function show(Event $event)
    {
        return redirect()->route('admin.events.participants.index', $event);
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        if ($request->filled('slug')) {
            $request->merge(['slug' => Str::slug($request->input('slug'))]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'unique:events,slug,' . $event->id],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['is_active'] = $request->boolean('is_active');

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', "Kegiatan '{$event->title}' berhasil diperbarui!");
    }

    public function destroy(Event $event)
    {
        $title = $event->title;
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', "Kegiatan '{$title}' beserta data terkait berhasil dihapus.");
    }
}
