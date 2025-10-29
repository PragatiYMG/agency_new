@extends('layout')

@section('title', 'Agency Dashboard - Agency Network')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-text-gray mb-6">Welcome, {{ Auth::user()->name }}</h1>
    
    <div class="bg-white rounded-custom shadow-lg p-8">
        <h2 class="text-xl font-bold text-text-gray mb-4">Agency Dashboard</h2>
        <p class="text-gray-600">Your agency profile is pending approval. You'll be able to access all features once approved by our team.</p>
    </div>
</div>
@endsection
