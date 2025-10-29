@extends('layout')

@section('title', 'Locations')

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Find Agencies in Your City</h1>
        <p class="text-xl mb-8 text-blue-50">Connect with local agencies across the globe. Get matched with nearby experts — 100% FREE!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button onclick="openContactModal()" class="bg-white text-primary px-10 py-4 rounded-custom hover:bg-gray-100 font-bold text-lg shadow-xl">
                Get Free Consultation
            </button>
            <a href="tel:+1234567890" class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-4 rounded-custom font-bold text-lg shadow-xl flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Call Us Now
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-custom shadow-sm border border-gray-100 p-12 mb-12">
    <h2 class="text-2xl font-semibold text-text-gray mb-8 text-center">City Tag Cloud</h2>
    <div class="flex flex-wrap justify-center gap-4">
        @foreach($locations as $location)
        @php
            $maxCount = $locations->max('agencies_count');
            $minSize = 12;
            $maxSize = 16;
            $fontSize = $maxCount > 0 ? $minSize + (($location->agencies_count / $maxCount) * ($maxSize - $minSize)) : $minSize;
        @endphp
        <a href="/location/{{ $location->id }}" 
           class="inline-block text-text-gray hover:text-primary transition"
           style="font-size: {{ round($fontSize) }}px; font-weight: {{ $location->agencies_count > 5 ? 500 : 400 }}">
            {{ $location->city }}
        </a>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($locations as $location)
    <a href="/location/{{ $location->id }}" class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary">
        <h3 class="text-xl font-semibold text-text-gray mb-2">{{ $location->city }}</h3>
        <p class="text-gray-600 mb-2">{{ $location->state }}, {{ $location->country }}</p>
        <p class="text-primary font-medium">{{ $location->agencies_count }} {{ Str::plural('agency', $location->agencies_count) }}</p>
    </a>
    @endforeach
</div>
@endsection
