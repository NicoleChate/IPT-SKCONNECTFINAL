@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            @if($event->flyer_image)
                <img src="{{ Storage::url($event->flyer_image) }}" class="w-full h-64 object-cover rounded mb-4">
            @endif
            
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold">{{ $event->title }}</h1>
                    <p class="text-gray-600 mb-2">
                        <svg class="inline w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}
                    </p>
                    <p class="text-gray-600 mb-4">
                        <svg class="inline w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        {{ $event->venue }}
                    </p>
                </div>
                <div>
                    <span class="px-3 py-1 rounded text-sm font-semibold
                        @if($event->status == 'upcoming') bg-blue-100 text-blue-800
                        @elseif($event->status == 'ongoing') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
            </div>
            
            <div class="border-t border-b py-4 my-4">
                <h2 class="font-bold text-lg mb-2">About this event</h2>
                <p class="text-gray-700">{{ $event->description }}</p>
            </div>
            
            @if($event->qr_code)
                <div class="mb-4 p-4 bg-gray-100 rounded-lg text-center">
                    <h3 class="font-bold mb-2 text-lg">Event QR Code</h3>
                    <img src="{{ Storage::url($event->qr_code) }}" class="mx-auto w-48 border-2 border-white rounded-lg shadow-md">
                    <p class="text-sm text-gray-500 mt-2">Scan this QR code to get event details</p>
                </div>
            @else
                <div class="mb-4 p-4 bg-yellow-50 rounded-lg text-center">
                    <p class="text-yellow-600">No QR code generated for this event.</p>
                </div>
            @endif
            
            <h2 class="text-xl font-bold mt-6 mb-4">Registrations ({{ $registrations->count() }})</h2>
            
            @if($registrations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3 text-left">#</th>
                                <th class="border p-3 text-left">Name</th>
                                <th class="border p-3 text-left">Email</th>
                                <th class="border p-3 text-left">Barangay</th>
                                <th class="border p-3 text-left">Registered On</th>
                                <th class="border p-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registrations as $index => $reg)
                            <tr>
                                <td class="border p-2">{{ $index + 1 }}</td>
                                <td class="border p-2">{{ $reg->user->name }}</td>
                                <td class="border p-2">{{ $reg->user->email }}</td>
                                <td class="border p-2">{{ $reg->user->barangay ?? 'N/A' }}</td>
                                <td class="border p-2">{{ $reg->created_at->format('M d, Y h:i A') }}</td>
                                <td class="border p-2">
                                    <span class="px-2 py-1 rounded text-xs
                                        @if($reg->attendance_status == 'registered') bg-yellow-100 text-yellow-800
                                        @elseif($reg->attendance_status == 'attended') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($reg->attendance_status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8 bg-gray-50 rounded-lg">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <p class="text-gray-500">No registrations yet for this event.</p>
                </div>
            @endif
            
            <div class="mt-6 flex gap-2">
                <a href="{{ route('admin.events.edit', $event) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Edit Event
                </a>
                <a href="{{ route('admin.events.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back to Events
                </a>
            </div>
        </div>
    </div>
</div>
@endsection