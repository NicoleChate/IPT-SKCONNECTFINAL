@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-2 text-gray-800">Admin Dashboard</h1>
            <p class="text-gray-600 mb-6">Welcome back, <span class="font-semibold text-blue-600">{{ auth()->user()->name }}</span>!</p>
            
            <!-- Stats Cards with Hover Effects -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Total Events Card -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Total Events</p>
                            <p class="text-4xl font-bold mt-2">{{ $totalEvents }}</p>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-blue-100 text-sm">All events created</span>
                    </div>
                </div>

                <!-- Upcoming Events Card -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Upcoming Events</p>
                            <p class="text-4xl font-bold mt-2">{{ $upcomingEvents }}</p>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-green-100 text-sm">Events happening soon</span>
                    </div>
                </div>

                <!-- Registrations Card -->
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-sm font-medium">Registrations</p>
                            <p class="text-4xl font-bold mt-2">{{ $totalRegistrations }}</p>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-yellow-100 text-sm">Total event registrations</span>
                    </div>
                </div>

                <!-- Unread Inquiries Card -->
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-100 text-sm font-medium">Unread Inquiries</p>
                            <p class="text-4xl font-bold mt-2">{{ $unreadInquiries }}</p>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-red-100 text-sm">Need your attention</span>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Recent Events -->
                <div>
                    <h2 class="text-xl font-bold mb-4 text-gray-800 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Recent Events
                    </h2>
                    <div class="space-y-2">
                        @foreach($recentEvents as $event)
                            <div class="border-l-4 border-blue-500 bg-gray-50 p-4 rounded-r-lg hover:shadow-md transition-all duration-200 hover:bg-white">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h3 class="font-semibold text-gray-800">{{ $event->title }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}
                                        </p>
                                    </div>
                                    <span class="text-xs px-2 py-1 rounded-full 
                                        @if($event->status == 'upcoming') bg-blue-100 text-blue-800
                                        @elseif($event->status == 'ongoing') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($recentEvents->isEmpty())
                            <div class="text-center py-8 bg-gray-50 rounded-lg">
                                <p class="text-gray-500">No events yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Recent Inquiries -->
                <div>
                    <h2 class="text-xl font-bold mb-4 text-gray-800 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        Recent Inquiries
                    </h2>
                    <div class="space-y-2">
                        @foreach($recentInquiries as $inquiry)
                            <div class="border-l-4 border-purple-500 bg-gray-50 p-4 rounded-r-lg hover:shadow-md transition-all duration-200 hover:bg-white">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-800">{{ $inquiry->subject }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            by <span class="font-medium text-gray-700">{{ $inquiry->user->name }}</span>
                                        </p>
                                    </div>
                                    <span class="text-xs px-2 py-1 rounded-full 
                                        @if($inquiry->status == 'unread') bg-red-100 text-red-800
                                        @elseif($inquiry->status == 'read') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($inquiry->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($recentInquiries->isEmpty())
                            <div class="text-center py-8 bg-gray-50 rounded-lg">
                                <p class="text-gray-500">No inquiries yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection