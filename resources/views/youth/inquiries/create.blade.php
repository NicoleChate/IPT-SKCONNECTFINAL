@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-4">Send New Inquiry</h1>
            
            <form method="POST" action="{{ route('youth.inquiries.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Subject</label>
                    <input type="text" name="subject" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="e.g., Question about upcoming event">
                </div>
                
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Message</label>
                    <textarea name="message" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" rows="6" required placeholder="Type your question or concern here..."></textarea>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Send Inquiry</button>
                    <a href="{{ route('youth.inquiries.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection