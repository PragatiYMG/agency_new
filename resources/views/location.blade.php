@extends('layout')

@section('title', 'Best Agencies in ' . $location->city . ', ' . $location->country)

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Best Agencies in {{ $location->city }}, {{ $location->country }}</h1>
        <p class="text-xl mb-8 text-blue-50">{{ $agencies->total() }} verified agencies serving {{ $location->city }}. Get matched with local experts — 100% FREE!</p>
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

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <div class="lg:col-span-3">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            @forelse($agencies as $agency)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 hover:shadow-md hover:border-primary">
                <h3 class="text-xl font-semibold text-text-gray mb-3">{{ $agency->name }}</h3>
                <p class="text-primary mb-2 font-medium">{{ $agency->industry?->name }}</p>
                <p class="text-gray-600 mb-6 leading-relaxed">{{ Str::limit($agency->description, 100) }}</p>
                <a href="/ann/public/agency/{{ $agency->id }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
            </div>
            @empty
            <p class="text-gray-500 col-span-2">No agencies in this location yet.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $agencies->links() }}
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8 sticky top-8">
            @if($categories && $categories->count() > 0)
            <h2 class="text-xl font-semibold text-text-gray mb-4">Service Categories in {{ $location->city }}</h2>
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($categories as $category)
                <a href="/location/{{ $location->id }}/{{ Str::slug($location->city . '-' . $location->country) }}/category/{{ $category->id }}/{{ Str::slug($category->name) }}" 
                   class="inline-block bg-soft-gray text-text-gray px-4 py-2 rounded-custom hover:bg-primary hover:text-white transition"
                   style="font-size: {{ 13 + ($category->agencies_count * 0.5) }}px; font-weight: {{ $category->agencies_count > 3 ? '600' : '400' }}">
                    {{ $category->name }} ({{ $category->agencies_count }})
                </a>
                @endforeach
            </div>
            @endif
            
            @if($industries && $industries->count() > 0)
            <h2 class="text-xl font-semibold text-text-gray mb-4 {{ $categories && $categories->count() > 0 ? 'mt-6' : '' }}">Industries</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($industries as $industry)
                <a href="/industry/{{ $industry->id }}" class="inline-block bg-soft-gray text-text-gray px-4 py-2 rounded-custom text-sm hover:bg-primary hover:text-white">
                    {{ $industry->name }}
                </a>
                @endforeach
            </div>
            @endif
        </div>

        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-semibold text-text-gray mb-4">Popular Cities</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($allLocations as $loc)
                <a href="/location/{{ $loc->id }}" class="inline-block text-text-gray hover:text-primary text-sm {{ $loc->id == $location->id ? 'font-bold text-primary' : '' }}" style="font-size: {{ 12 + ($loc->agencies_count * 0.5) }}px">
                    {{ $loc->city }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
