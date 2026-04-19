@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            @if($event->flyer_image)
                <img src="{{ Storage::url($event->flyer_image) }}" class="w-full h-64 object-cover rounded-lg mb-6">
            @endif
            
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $event->title }}</h1>
                    <div class="flex flex-wrap gap-4 text-gray-600">
                        <p>
                            <svg class="inline w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}
                        </p>
                        <p>
                            <svg class="inline w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $event->venue }}
                        </p>
                    </div>
                </div>
                
                @if($event->qr_code)
                    <div class="text-center">
                        <img src="{{ Storage::url($event->qr_code) }}" class="w-24 h-24">
                        <p class="text-xs text-gray-500 mt-1">Scan to Register</p>
                    </div>
                @endif
            </div>
            
            <div class="border-t border-b py-4 my-4">
                <h2 class="font-bold text-lg mb-2">About this event</h2>
                <p class="text-gray-700">{{ $event->description }}</p>
            </div>
            
            <div class="mt-6">
                @if(!$registered)
                    <form method="POST" action="{{ route('youth.events.register', $event) }}">
                        @csrf
                        <button type="submit" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 font-bold text-lg">
                            Register for this Event
                        </button>
                    </form>
                @else
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <strong>✓ You are registered for this event!</strong>
                        <p class="text-sm mt-1">Check your email for the QR ticket.</p>
                    </div>
                    
                    @php
                        $userRegistration = App\Models\EventRegistration::where('user_id', auth()->id())
                            ->where('event_id', $event->id)
                            ->first();
                    @endphp
                    
                    @if($userRegistration && $userRegistration->ticket_qr)
                        <div class="mt-4 p-4 bg-gray-100 rounded text-center">
                            <h3 class="font-bold mb-2">Your Ticket QR Code</h3>
                            <img src="{{ Storage::url($userRegistration->ticket_qr) }}" class="mx-auto w-48 border-2 border-white rounded-lg shadow-md">
                            <p class="text-sm text-gray-500 mt-2">Present this QR code on event day</p>
                        </div>
                    @endif
                @endif
            </div>
            
            <div class="mt-6">
                <a href="{{ route('youth.events.index') }}" class="text-blue-500 hover:underline">← Back to Events</a>
            </div>
        </div>
    </div>
</div>
@endsection