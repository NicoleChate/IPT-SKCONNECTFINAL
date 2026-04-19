<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Milon\Barcode\DNS2D;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount('registrations')->orderBy('created_at', 'desc')->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'event_date' => 'required|date',
            'venue' => 'required',
            'flyer_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $event = new Event($request->all());

        if ($request->hasFile('flyer_image')) {
            $path = $request->file('flyer_image')->store('event_flyers', 'public');
            $event->flyer_image = $path;
        }

        $event->save();

        // Generate QR Code that links to registration page
        try {
            // Create unique token for QR registration
            $qrToken = Str::random(32);
            $qrLink = url('/youth/events/' . $event->id . '/scan/' . $qrToken);
            
            $barcode = new DNS2D();
            $qrImage = $barcode->getBarcodePNG($qrLink, 'QRCODE');
            
            $qrPath = 'qrcodes/event_' . $event->id . '.png';
            Storage::disk('public')->put($qrPath, base64_decode($qrImage));

            $event->update([
                'qr_code' => $qrPath,
                'qr_text' => $qrLink  // Save the full URL link
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Event QR Code failed: ' . $e->getMessage());
        }

        return redirect()->route('admin.events.index')->with('success', 'Event created with QR registration link!');
    }

    public function show(Event $event)
    {
        $event->loadCount('registrations');
        $registrations = $event->registrations()->with('user')->get();
        return view('admin.events.show', compact('event', 'registrations'));
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'event_date' => 'required|date',
            'venue' => 'required',
        ]);

        $event->update($request->all());

        if ($request->hasFile('flyer_image')) {
            if ($event->flyer_image) {
                Storage::disk('public')->delete($event->flyer_image);
            }
            $path = $request->file('flyer_image')->store('event_flyers', 'public');
            $event->flyer_image = $path;
            $event->save();
        }

        return redirect()->route('admin.events.index')->with('success', 'Event updated');
    }

    public function destroy(Event $event)
    {
        if ($event->flyer_image) {
            Storage::disk('public')->delete($event->flyer_image);
        }
        if ($event->qr_code) {
            Storage::disk('public')->delete($event->qr_code);
        }
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted');
    }
}