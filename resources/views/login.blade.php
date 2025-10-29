@extends('layout')

@section('title', 'Login - Agency Network')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-custom shadow-lg p-8">
        <h1 class="text-3xl font-bold text-text-gray mb-6">Login</h1>
        
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-custom mb-4">
            {{ session('success') }}
        </div>
        @endif
        
        @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-custom mb-4">
            {{ session('error') }}
        </div>
        @endif
        
        <form method="POST" action="/ann/public/login">
            @csrf
            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            
            <div class="mb-6">
                <label class="block text-text-gray font-medium mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-custom hover:bg-blue-700 font-semibold">
                Login
            </button>
        </form>
        
        <p class="text-center text-gray-600 mt-6">
            Don't have an account? <a href="/ann/public/register" class="text-primary hover:underline font-medium">Register</a>
        </p>
    </div>
</div>
@endsection
