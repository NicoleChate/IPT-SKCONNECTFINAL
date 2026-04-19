@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold">My Inquiries</h1>
                <a href="{{ route('youth.inquiries.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    + New Inquiry
                </a>
            </div>
            
            @foreach($inquiries as $inquiry)
            <div class="border rounded-lg p-4 mb-4 hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="font-bold text-lg">{{ $inquiry->subject }}</h3>
                        <p class="text-sm text-gray-500">{{ $inquiry->created_at->format('F d, Y h:i A') }}</p>
                        <p class="mt-2 text-gray-700">{{ $inquiry->message }}</p>
                        
                        @if($inquiry->reply)
                            <div class="mt-3 p-3 bg-green-50 rounded border-l-4 border-green-500">
                                <strong class="text-green-700">Admin's Reply:</strong>
                                <p class="mt-1 text-gray-700">{{ $inquiry->reply }}</p>
                                <p class="text-xs text-gray-500 mt-1">Replied on: {{ \Carbon\Carbon::parse($inquiry->replied_at)->format('F d, Y h:i A') }}</p>
                            </div>
                        @else
                            <div class="mt-3 p-3 bg-yellow-50 rounded">
                                <p class="text-yellow-700 text-sm">⏳ Waiting for admin's reply...</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="ml-4">
                        <span class="px-2 py-1 rounded text-xs 
                            @if($inquiry->status == 'unread') bg-red-500 text-white
                            @elseif($inquiry->status == 'read') bg-yellow-500 text-white
                            @else bg-green-500 text-white @endif">
                            {{ ucfirst($inquiry->status) }}
                        </span>
                    </div>
                </div>
                
                <div class="mt-3 text-right">
                    <form method="POST" action="{{ route('youth.inquiries.destroy', $inquiry) }}" class="inline" onsubmit="return confirm('Delete this inquiry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 text-sm hover:underline">Delete</button>
                    </form>
                </div>
            </div>
            @endforeach
            
            @if($inquiries->isEmpty())
                <div class="text-center py-12 text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    <p>You haven't sent any inquiries yet.</p>
                    <a href="{{ route('youth.inquiries.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">Send your first inquiry →</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection