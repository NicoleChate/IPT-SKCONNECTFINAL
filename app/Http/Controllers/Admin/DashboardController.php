<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Inquiry;
use App\Models\EventRegistration;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvents = Event::count();
        $upcomingEvents = Event::where('event_date', '>=', now())->count();
        $totalRegistrations = EventRegistration::count();
        $unreadInquiries = Inquiry::where('status', 'unread')->count();
        
        $recentEvents = Event::orderBy('created_at', 'desc')->take(5)->get();
        $recentInquiries = Inquiry::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalEvents', 'upcomingEvents', 'totalRegistrations', 
            'unreadInquiries', 'recentEvents', 'recentInquiries'
        ));
    }
}