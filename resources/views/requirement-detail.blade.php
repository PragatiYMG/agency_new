@extends('layout')

@section('title', $requirement->title)

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-4">{{ $requirement->title }}</h1>
        <p class="text-lg text-blue-50">Interested in this project? Contact us to submit your proposal!</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
            <button onclick="openContactModal()" class="bg-white text-primary px-8 py-3 rounded-custom hover:bg-gray-100 font-bold shadow-xl">
                Submit Proposal
            </button>
            <a href="tel:+1234567890" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-custom font-bold flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Call Us
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-custom shadow-lg p-8">
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div>
            <p class="text-gray-600 font-semibold">Industry</p>
            <p class="text-gray-800">{{ $requirement->industry?->name ?? 'N/A' }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Location</p>
            <p class="text-gray-800">{{ $requirement->location?->city }}, {{ $requirement->location?->country }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Budget</p>
            <p class="text-gray-800">${{ number_format($requirement->budget ?? 0) }}</p>
        </div>
    </div>

    @if($requirement->timeline)
    <div class="mb-6">
        <p class="text-gray-600 font-semibold">Timeline</p>
        <p class="text-gray-800">{{ $requirement->timeline }}</p>
    </div>
    @endif

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-3">Description</h2>
        <p class="text-gray-700">{{ $requirement->description }}</p>
    </div>

    <div class="mb-6">
        <span class="px-4 py-2 rounded-full text-sm font-semibold 
            {{ $requirement->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
            {{ ucfirst($requirement->status) }}
        </span>
    </div>

    <div class="mt-8">
        <a href="/ann/public/requirements" class="text-blue-600 hover:text-blue-800">← Back to Requirements</a>
    </div>
</div>
@endsection
