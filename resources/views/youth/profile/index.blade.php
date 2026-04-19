@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-4">My Profile</h1>
            
            <form method="POST" action="{{ route('youth.profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                
                <div class="mb-6 text-center">
                    @if(auth()->user()->profile_image)
                        <img src="{{ Storage::url(auth()->user()->profile_image) }}" class="w-32 h-32 object-cover rounded-full mx-auto mb-2">
                    @else
                        <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto flex items-center justify-center mb-2">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    @endif
                    <label class="block mb-2 text-sm text-gray-600">Profile Image</label>
                    <input type="file" name="profile_image" class="text-sm" accept="image/*">
                </div>
                
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Full Name</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full border rounded px-3 py-2" required>
                </div>
                
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Email Address</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full border rounded px-3 py-2" required>
                </div>
                
                <div class="mb-4">
                    <label class="block mb-2 font-bold">Barangay</label>
                    <input type="text" name="barangay" value="{{ auth()->user()->barangay }}" class="w-full border rounded px-3 py-2" placeholder="Enter your barangay">
                </div>
                
                <div class="border-t pt-4 mt-4">
                    <h3 class="font-bold text-lg mb-4">Change Password (Optional)</h3>
                    <div class="mb-4">
                        <label class="block mb-2">New Password</label>
                        <input type="password" name="password" class="w-full border rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
                    </div>
                </div>
                
                <div class="flex gap-2 mt-4">
                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection