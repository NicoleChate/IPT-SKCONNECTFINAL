@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">📬 Inquiries</h1>
                <span class="text-sm text-gray-500">Total: {{ $inquiries->count() }} inquiries</span>
            </div>
            
            @foreach($inquiries as $inquiry)
            <div class="border rounded-lg p-5 mb-5 hover:shadow-lg transition-shadow duration-200">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="font-bold text-lg text-gray-800">{{ $inquiry->subject }}</h3>
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                @if($inquiry->status == 'unread') bg-red-100 text-red-700
                                @elseif($inquiry->status == 'read') bg-yellow-100 text-yellow-700
                                @else bg-green-100 text-green-700 @endif">
                                {{ ucfirst($inquiry->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">
                            From: <span class="font-medium">{{ $inquiry->user->name }}</span> 
                            <span class="text-gray-400">({{ $inquiry->user->email }})</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ $inquiry->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                    
                    <!-- Delete Button -->
                    <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this inquiry? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="flex items-center gap-1 px-3 py-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition duration-200 text-sm shadow-sm hover:shadow">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
                
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-700 leading-relaxed">{{ $inquiry->message }}</p>
                </div>
                
                @if($inquiry->reply)
                    <div class="mt-4 p-4 bg-green-50 rounded-lg border-l-4 border-green-500">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                            </svg>
                            <strong class="text-green-700">Your Reply:</strong>
                        </div>
                        <p class="text-gray-700">{{ $inquiry->reply }}</p>
                        <p class="text-xs text-gray-500 mt-2">Replied on: {{ \Carbon\Carbon::parse($inquiry->replied_at)->format('F d, Y h:i A') }}</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.inquiries.reply', $inquiry) }}" class="mt-4">
                        @csrf
                        <label class="block mb-2 font-semibold text-gray-700">Reply to this inquiry:</label>
                        <textarea name="reply" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" rows="3" placeholder="Type your reply here..." required></textarea>
                        <button type="submit" class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition duration-200 flex items-center gap-2 shadow-sm hover:shadow">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                            </svg>
                            Send Reply
                        </button>
                    </form>
                @endif
            </div>
            @endforeach
            
            @if($inquiries->isEmpty())
                <div class="text-center py-12 bg-gray-50 rounded-lg">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    <p class="text-gray-500">No inquiries yet.</p>
                    <p class="text-sm text-gray-400 mt-1">When youth send inquiries, they will appear here.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection