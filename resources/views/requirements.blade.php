@extends('layout')

@section('title', 'Open Projects')

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Browse Open Projects</h1>
        <p class="text-xl mb-8 text-blue-50">Find projects that match your expertise. Submit proposals and grow your business — 100% FREE!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button onclick="openContactModal()" class="bg-white text-primary px-10 py-4 rounded-custom hover:bg-gray-100 font-bold text-lg shadow-xl">
                Post Your Project
            </button>
            <a href="tel:+1234567890" class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-4 rounded-custom font-bold text-lg shadow-xl flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Call Us Now
            </a>
        </div>
    </div>
</div>

<h2 class="text-3xl font-bold text-text-gray mb-8">Available Projects</h2>

<div class="grid grid-cols-1 gap-6">
    @forelse($requirements as $requirement)
    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
        <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $requirement->title }}</h3>
        <div class="flex gap-4 text-sm text-gray-600 mb-3">
            <span>{{ $requirement->industry?->name }}</span>
            <span>•</span>
            <span>{{ $requirement->location?->city }}, {{ $requirement->location?->country }}</span>
            @if($requirement->budget)
            <span>•</span>
            <span>Budget: ${{ number_format($requirement->budget) }}</span>
            @endif
        </div>
        <p class="text-gray-700 mb-4">{{ Str::limit($requirement->description, 200) }}</p>
        <div class="flex items-center gap-4">
            <a href="/requirement/{{ $requirement->id }}" class="text-blue-600 hover:text-blue-800 font-semibold">View Details →</a>
            @auth
                @if(Auth::user()->role === 'agency')
                    <a href="/requirement/{{ $requirement->id }}/submit-quotation" class="bg-primary text-white px-6 py-2 rounded-custom hover:bg-blue-700 font-medium">
                        Submit Quotation
                    </a>
                @endif
            @else
                <a href="/login?redirect=/requirement/{{ $requirement->id }}/submit-quotation" class="bg-primary text-white px-6 py-2 rounded-custom hover:bg-blue-700 font-medium">
                    Submit Quotation
                </a>
            @endauth
        </div>
    </div>
    @empty
    <p class="text-gray-500">No open projects at the moment.</p>
    @endforelse
</div>

<div class="mt-8">
    {{ $requirements->links() }}
</div>
@endsection
