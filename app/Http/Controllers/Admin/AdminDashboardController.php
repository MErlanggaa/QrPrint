<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $activeEvent = Event::where('is_active', true)->first() ?? Event::first();
        
        $totalRegistered = Participant::count();
        $totalCompleted = Participant::whereIn('status_venue', ['checked_in', 'selesai'])->count();
        $totalUnattended = Participant::where('status_venue', 'unattended')->count();
        $totalMerchandise = Participant::where('merchandise_eligible', true)->count();
        $totalMerchandiseClaimed = Participant::where('merchandise_claimed', true)->count();

        $recentParticipants = Participant::with('event')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'activeEvent',
            'totalRegistered',
            'totalCompleted',
            'totalUnattended',
            'totalMerchandise',
            'totalMerchandiseClaimed',
            'recentParticipants'
        ));
    }
}
