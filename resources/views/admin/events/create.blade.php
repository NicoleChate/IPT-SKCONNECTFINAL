@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-4">Create Event</h1>
            <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Title</label>
                    <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Description</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2" rows="4" required></textarea>
                </div>
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Event Date</label>
                    <input type="date" name="event_date" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Venue</label>
                    <input type="text" name="venue" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Flyer Image</label>
                    <input type="file" name="flyer_image" class="w-full border rounded px-3 py-2" accept="image/*">
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Create Event</button>
                <a href="{{ route('admin.events.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 ml-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection