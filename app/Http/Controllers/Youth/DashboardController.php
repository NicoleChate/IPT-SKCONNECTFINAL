<?php

namespace App\Http\Controllers\Youth;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Inquiry;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $myRegistrations = EventRegistration::where('user_id', $user->id)->count();
        $myInquiries = Inquiry::where('user_id', $user->id)->count();
        $upcomingEvents = Event::where('event_date', '>=', now())->count();
        $myUpcomingEvents = EventRegistration::where('user_id', $user->id)
            ->whereHas('event', function($q) {
                $q->where('event_date', '>=', now());
            })
            ->count();
            
        $recentEvents = Event::where('event_date', '>=', now())
            ->orderBy('event_date', 'asc')
            ->take(5)
            ->get();

        return view('youth.dashboard', compact(
            'myRegistrations', 'myInquiries', 'upcomingEvents', 
            'myUpcomingEvents', 'recentEvents'
        ));
    }
}