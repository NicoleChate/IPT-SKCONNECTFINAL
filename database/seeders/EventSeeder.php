<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Milon\Barcode\DNS2D;
use Illuminate\Support\Facades\Storage;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        
        $sampleImages = [
            'images/event_flyers/lnk.jpg',
            'images/event_flyers/symposium.jpg',
            'images/event_flyers/clean.jpg',
        ];

        $events = [
            [
                'title' => 'Barangay Basketball League 2026',
                'description' => 'Annual basketball league for youth ages 15-30. This is a 3-day tournament featuring teams from different puroks. Registration includes free jersey and snacks.',
                'event_date' => '2026-05-15',
                'venue' => 'Barangay Covered Court',
                'status' => 'upcoming',
            ],
            [
                'title' => 'SK Youth Summit 2026',
                'description' => 'A one-day leadership training and seminar for the youth. Topics include leadership skills, financial literacy, and community involvement. Free food and certificates will be provided.',
                'event_date' => '2026-05-20',
                'venue' => 'Barangay Hall Multi-Purpose Hall',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Clean-Up Drive: Kalikasan Para sa Kinabukasan',
                'description' => 'A community clean-up activity along the coastal area. Participants will receive free lunch and a certificate of participation. Bring your own gloves and reusable water bottle.',
                'event_date' => '2026-05-25',
                'venue' => 'Barangay Coastal Area',
                'status' => 'upcoming',
            ],
        ];

        foreach ($events as $index => $eventData) {
            $event = Event::create($eventData);
            
            // Set local image path
            try {
                if (file_exists(public_path($sampleImages[$index]))) {
                    $event->flyer_image = $sampleImages[$index];
                    $event->save();
                }
            } catch (\Exception $e) {
                \Log::error('Failed to set image for event ' . $event->id . ': ' . $e->getMessage());
            }
            
            // Generate QR code for each event
            try {
                $qrToken = Str::random(32);
                $qrLink = url('/youth/events/' . $event->id . '/scan/' . $qrToken);
                
                $barcode = new DNS2D();
                $qrImage = $barcode->getBarcodePNG($qrLink, 'QRCODE');
                
                $qrPath = 'qrcodes/event_' . $event->id . '.png';
                Storage::disk('public')->put($qrPath, base64_decode($qrImage));
                
                $event->update([
                    'qr_code' => $qrPath,
                    'qr_text' => $qrLink
                ]);
                
            } catch (\Exception $e) {
                \Log::error('Event QR Code generation failed for event ' . $event->id . ': ' . $e->getMessage());
            }
        }
    }
}