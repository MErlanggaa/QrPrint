<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $eventsCount = Event::count();
        $totalRegistered = Participant::count();
        $totalVenueCheckedIn = Participant::where('status_venue', 'checked_in')->count();
        $totalAttended = Participant::where('status_attendance', 'present')->count();

        $recentParticipants = Participant::with('event')
            ->latest()
            ->take(8)
            ->get();

        $activeEvents = Event::withCount([
            'participants',
            'participants as venue_count' => function ($q) {
                $q->where('status_venue', 'checked_in');
            },
            'participants as attended_count' => function ($q) {
                $q->where('status_attendance', 'present');
            }
        ])->orderBy('event_date', 'asc')->get();

        return view('admin.dashboard', compact(
            'eventsCount',
            'totalRegistered',
            'totalVenueCheckedIn',
            'totalAttended',
            'recentParticipants',
            'activeEvents'
        ));
    }
}
