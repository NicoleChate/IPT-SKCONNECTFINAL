<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $totalEvents = Event::count();
        $upcomingEvents = Event::where('event_date', '>=', now())->count();
        $completedEvents = Event::where('status', 'completed')->count();
        $totalRegistrations = EventRegistration::count();
        
        $eventsByMonth = Event::selectRaw('MONTH(event_date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->get();
            
        $mostPopularEvent = Event::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->first();

        // Get events for filter dropdown
        $events = Event::orderBy('event_date', 'desc')->get();
        
        // Get data for display based on filters
        $displayEvents = Event::withCount('registrations')->orderBy('event_date', 'desc');
        $displayRegistrations = EventRegistration::with(['user', 'event'])->orderBy('created_at', 'desc');
        
        // Apply filters
        if ($request->has('event_filter') && $request->event_filter) {
            $displayRegistrations->where('event_id', $request->event_filter);
        }
        
        if ($request->has('status_filter') && $request->status_filter) {
            $displayEvents->where('status', $request->status_filter);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $displayEvents->where('event_date', '>=', $request->date_from);
            $displayRegistrations->where('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $displayEvents->where('event_date', '<=', $request->date_to);
            $displayRegistrations->where('created_at', '<=', $request->date_to);
        }
        
        $displayEvents = $displayEvents->get();
        $displayRegistrations = $displayRegistrations->get();

        return view('admin.reports.index', compact(
            'totalEvents', 'upcomingEvents', 'completedEvents', 
            'totalRegistrations', 'eventsByMonth', 'mostPopularEvent',
            'events', 'displayEvents', 'displayRegistrations'
        ));
    }

    public function exportEvents(Request $request)
    {
        $events = Event::withCount('registrations');
        
        // Apply same filters
        if ($request->has('status_filter') && $request->status_filter) {
            $events->where('status', $request->status_filter);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $events->where('event_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $events->where('event_date', '<=', $request->date_to);
        }
        
        $events = $events->get();
        
        $pdf = Pdf::loadView('reports.pdf_events', compact('events'));
        return $pdf->download('events_report_' . date('Y-m-d') . '.pdf');
    }

    public function exportRegistrations(Request $request)
    {
        $registrations = EventRegistration::with(['user', 'event']);
        
        // Apply same filters
        if ($request->has('event_filter') && $request->event_filter) {
            $registrations->where('event_id', $request->event_filter);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $registrations->where('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $registrations->where('created_at', '<=', $request->date_to);
        }
        
        $registrations = $registrations->get();
        
        $pdf = Pdf::loadView('reports.pdf_registrations', compact('registrations'));
        return $pdf->download('registrations_report_' . date('Y-m-d') . '.pdf');
    }
}