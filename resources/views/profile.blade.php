@extends('layout')

@section('title', 'My Profile - Agency Network')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-text-gray mb-6">My Profile</h1>
    
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-custom mb-6">
        {{ session('success') }}
    </div>
    @endif
    
    <div class="bg-white rounded-custom shadow-lg p-8">
        <form method="POST" action="/profile">
            @csrf
            
            <div class="mb-6">
                <h2 class="text-xl font-bold text-text-gray mb-4">Account Information</h2>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">Name *</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">Email *</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">Role</label>
                    <input type="text" value="{{ ucfirst(Auth::user()->role) }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-custom bg-gray-100 text-gray-600">
                </div>
            </div>
            
            @if(Auth::user()->role === 'customer' && Auth::user()->customer)
            <div class="mb-6 border-t pt-6">
                <h2 class="text-xl font-bold text-text-gray mb-4">Company Information</h2>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">Company Name</label>
                    <input type="text" name="company_name" value="{{ Auth::user()->customer->company_name }}" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">Phone</label>
                    <input type="tel" name="phone" value="{{ Auth::user()->customer->phone }}" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            @endif
            
            <div class="mb-6 border-t pt-6">
                <h2 class="text-xl font-bold text-text-gray mb-4">Change Password</h2>
                <p class="text-sm text-gray-600 mb-4">Leave blank to keep current password</p>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">New Password</label>
                    <input type="password" name="password" minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-custom hover:bg-blue-700 font-semibold">
                Update Profile
            </button>
        </form>
    </div>
</div>
@endsection
