@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-2 text-gray-800"> Reports Dashboard</h1>
            <p class="text-gray-600 mb-6">Generate and export reports</p>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm">Total Events</p>
                            <p class="text-4xl font-bold mt-2">{{ $totalEvents }}</p>
                        </div>
                        <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm">Upcoming Events</p>
                            <p class="text-4xl font-bold mt-2">{{ $upcomingEvents }}</p>
                        </div>
                        <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-sm">Completed Events</p>
                            <p class="text-4xl font-bold mt-2">{{ $completedEvents }}</p>
                        </div>
                        <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm">Total Registrations</p>
                            <p class="text-4xl font-bold mt-2">{{ $totalRegistrations }}</p>
                        </div>
                        <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <!-- Most Popular Event -->
            @if($mostPopularEvent)
                <div class="mb-8 p-5 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                    <div class="flex items-center gap-3">
                        <div class="bg-green-500 p-2 rounded-full">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Most Popular Event</h3>
                            <p class="text-gray-700">{{ $mostPopularEvent->title }} - <span class="font-semibold text-green-600">{{ $mostPopularEvent->registrations_count }} registrations</span></p>
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Filter Form -->
            <div class="mb-8 p-5 bg-gray-50 rounded-xl border border-gray-200">
                <h3 class="font-bold text-lg mb-4 text-gray-800"> Filter Reports</h3>
                <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Event (for Registrations)</label>
                        <select name="event_filter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Events</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_filter') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Event Status</label>
                        <select name="status_filter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Status</option>
                            <option value="upcoming" {{ request('status_filter') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="ongoing" {{ request('status_filter') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ request('status_filter') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="md:col-span-4 flex gap-3">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">Apply Filters</button>
                        <a href="{{ route('admin.reports.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg transition">Reset</a>
                    </div>
                </form>
            </div>
            
            <!-- Display Events Report -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800"> Events Report</h2>
                    <a href="{{ route('admin.reports.events.pdf', request()->all()) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                        </svg>
                        Export Events PDF
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3 text-left">Title</th>
                                <th class="border p-3 text-left">Date</th>
                                <th class="border p-3 text-left">Venue</th>
                                <th class="border p-3 text-left">Registrations</th>
                                <th class="border p-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($displayEvents as $event)
                            <tr class="hover:bg-gray-50">
                                <td class="border p-3">{{ $event->title }}</td>
                                <td class="border p-3">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</td>
                                <td class="border p-3">{{ $event->venue }}</td>
                                <td class="border p-3">{{ $event->registrations_count }}</td>
                                <td class="border p-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        @if($event->status == 'upcoming') bg-blue-100 text-blue-700
                                        @elseif($event->status == 'ongoing') bg-green-100 text-green-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="border p-4 text-center text-gray-500">No events found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Display Registrations Report -->
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800"> Registrations Report</h2>
                    <a href="{{ route('admin.reports.registrations.pdf', request()->all()) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                        </svg>
                        Export Registrations PDF
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3 text-left">Event</th>
                                <th class="border p-3 text-left">User Name</th>
                                <th class="border p-3 text-left">Email</th>
                                <th class="border p-3 text-left">Registered Date</th>
                                <th class="border p-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($displayRegistrations as $reg)
                            <tr class="hover:bg-gray-50">
                                <td class="border p-3">{{ $reg->event->title }}</td>
                                <td class="border p-3">{{ $reg->user->name }}</td>
                                <td class="border p-3">{{ $reg->user->email }}</td>
                                <td class="border p-3">{{ $reg->created_at->format('M d, Y') }}</td>
                                <td class="border p-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        @if($reg->attendance_status == 'registered') bg-yellow-100 text-yellow-700
                                        @elseif($reg->attendance_status == 'attended') bg-green-100 text-green-700
                                        @else bg-red-100 text-red-700 @endif">
                                        {{ ucfirst($reg->attendance_status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="border p-4 text-center text-gray-500">No registrations found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection