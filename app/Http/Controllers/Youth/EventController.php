<?php

namespace App\Http\Controllers\Youth;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Milon\Barcode\DNS2D;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('event_date', '>=', now())
            ->orWhere('status', 'upcoming')
            ->orderBy('event_date', 'asc')
            ->get();
            
        return view('youth.events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $registered = EventRegistration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->exists();
            
        return view('youth.events.show', compact('event', 'registered'));
    }

    public function register(Event $event)
    {
        $existing = EventRegistration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->exists();

        if ($existing) {
            return redirect()->back()->with('error', 'Already registered for this event');
        }

        $registration = EventRegistration::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'attendance_status' => 'registered'
        ]);

        // Generate QR code for ticket
        $qrImagePath = null;
        
        try {
            $qrText = "TICKET-" . $registration->id . "-" . auth()->id() . "-" . $event->id;
            
            $barcode = new DNS2D();
            $qrImage = $barcode->getBarcodePNG($qrText, 'QRCODE');
            
            $qrImagePath = 'tickets/ticket_' . $registration->id . '.png';
            Storage::disk('public')->put($qrImagePath, base64_decode($qrImage));
            
            $registration->ticket_qr = $qrImagePath;
            $registration->save();
            
        } catch (\Exception $e) {
            \Log::error('QR Code failed: ' . $e->getMessage());
        }

        // Send email with QR as attachment
        Mail::send('emails.event_registration', [
            'event' => $event, 
            'user' => auth()->user()
        ], function ($mail) use ($event, $qrImagePath) {
            $mail->to(auth()->user()->email)
                ->subject('Registration Confirmed: ' . $event->title);
            
            // Attach QR code file
            if ($qrImagePath && Storage::disk('public')->exists($qrImagePath)) {
                $mail->attach(Storage::disk('public')->path($qrImagePath), [
                    'as' => 'qr_ticket.png',
                    'mime' => 'image/png',
                ]);
            }
        });

        return redirect()->route('youth.events.show', $event)->with('success', 'Successfully registered! Check your email confirmation.');
    }

    // NEW METHOD: Register via QR code scan
    public function scanRegister(Event $event, $token)
    {
        // Check if user is logged in
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first to register for this event.');
        }
        
        // Check if token matches the QR link stored in event
        $expectedUrl = url('/youth/events/' . $event->id . '/scan/' . $token);
        
        if ($event->qr_text != $expectedUrl) {
            abort(404, 'Invalid QR code.');
        }
        
        // Check if already registered
        $existing = EventRegistration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->exists();
            
        if ($existing) {
            return redirect()->route('youth.events.show', $event)
                ->with('error', 'You are already registered for this event.');
        }
        
        // Register the user
        $registration = EventRegistration::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'attendance_status' => 'registered'
        ]);
        
        // Generate ticket QR for the user
        try {
            $qrText = "TICKET-" . $registration->id . "-" . auth()->id() . "-" . $event->id;
            
            $barcode = new DNS2D();
            $qrImage = $barcode->getBarcodePNG($qrText, 'QRCODE');
            
            $qrImagePath = 'tickets/ticket_' . $registration->id . '.png';
            Storage::disk('public')->put($qrImagePath, base64_decode($qrImage));
            
            $registration->ticket_qr = $qrImagePath;
            $registration->save();
            
        } catch (\Exception $e) {
            \Log::error('Ticket QR Code failed: ' . $e->getMessage());
        }
        
        return redirect()->route('youth.events.show', $event)
            ->with('success', 'Successfully registered via QR code! Check your email for your ticket.');
    }
}