<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;

class AdminParticipantController extends Controller
{
    /**
     * List participants for a specific event with filters.
     */
    public function index(Request $request, Event $event)
    {
        $status = $request->query('status', 'all');
        $search = $request->query('q');

        $query = $event->participants()->latest();

        if ($status === 'venue_checked_in') {
            $query->where('status_venue', 'checked_in');
        } elseif ($status === 'venue_unattended') {
            $query->where('status_venue', 'unattended');
        } elseif ($status === 'attended') {
            $query->where('status_attendance', 'present');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('ticket_code', 'LIKE', "%{$search}%")
                  ->orWhere('barcode_number', 'LIKE', "%{$search}%");
            });
        }

        $participants = $query->paginate(20)->withQueryString();
        $fields = $event->fields()->get();

        $stats = [
            'total' => $event->participants()->count(),
            'venue' => $event->participants()->where('status_venue', 'checked_in')->count(),
            'attended' => $event->participants()->where('status_attendance', 'present')->count(),
        ];

        return view('admin.participants.index', compact('event', 'participants', 'fields', 'status', 'search', 'stats'));
    }

    /**
     * Toggle Gate 1 (Venue Check-in) status manually.
     */
    public function toggleVenue(Participant $participant)
    {
        if ($participant->isCheckedInVenue()) {
            $participant->update([
                'status_venue' => 'unattended',
                'venue_checked_in_at' => null,
            ]);
            $msg = "Status Venue peserta '{$participant->name}' diubah menjadi: Belum Masuk.";
        } else {
            $participant->update([
                'status_venue' => 'checked_in',
                'venue_checked_in_at' => now(),
            ]);
            $msg = "Status Venue peserta '{$participant->name}' diubah menjadi: SUDAH MASUK VENUE.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Toggle Gate 2 (Absensi) status manually.
     */
    public function toggleAttendance(Participant $participant)
    {
        if ($participant->isAttended()) {
            $participant->update([
                'status_attendance' => 'absent',
                'attended_at' => null,
            ]);
            $msg = "Status Absensi peserta '{$participant->name}' diubah menjadi: Belum Absen.";
        } else {
            // Also ensure venue is checked in
            $participant->update([
                'status_venue' => 'checked_in',
                'venue_checked_in_at' => $participant->venue_checked_in_at ?? now(),
                'status_attendance' => 'present',
                'attended_at' => now(),
            ]);
            $msg = "Status Absensi peserta '{$participant->name}' diubah menjadi: SUDAH HADIR.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete participant record.
     */
    public function destroy(Participant $participant)
    {
        $name = $participant->name;
        $participant->delete();

        return back()->with('success', "Peserta '{$name}' berhasil dihapus.");
    }
}
