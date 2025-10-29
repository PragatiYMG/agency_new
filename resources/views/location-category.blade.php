@extends('layout')

@section('title', 'Best ' . (isset($subcategory) ? $subcategory->name : $category->name) . ' Agencies in ' . (isset($selectedLocation) ? $selectedLocation->city : $location->city))
@section('description', 'Find the best ' . (isset($subcategory) ? $subcategory->name : $category->name) . ' agencies in ' . (isset($selectedLocation) ? $selectedLocation->city : $location->city) . '. Get matched with verified local experts — 100% FREE!')
@section('keywords', $category->name . ', agencies, ' . $location->city . ', ' . $location->country)

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Best {{ isset($subcategory) ? $subcategory->name : $category->name }} Agencies in {{ isset($selectedLocation) ? $selectedLocation->city : $location->city }}</h1>
        <p class="text-xl mb-8 text-blue-50">{{ $agencies->total() }} verified {{ isset($subcategory) ? $subcategory->name : $category->name }} agencies serving {{ isset($selectedLocation) ? $selectedLocation->city : $location->city }}. Get matched with local experts — 100% FREE!</p>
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

<!-- Value Proposition -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">🎯</div>
        <h3 class="font-semibold text-text-gray mb-2">Local Expertise</h3>
        <p class="text-sm text-gray-600">Agencies with proven success in {{ $location->city }} market</p>
    </div>
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">💼</div>
        <h3 class="font-semibold text-text-gray mb-2">Verified Partners</h3>
        <p class="text-sm text-gray-600">All agencies are thoroughly vetted with verified portfolios</p>
    </div>
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">🤝</div>
        <h3 class="font-semibold text-text-gray mb-2">Perfect Match</h3>
        <p class="text-sm text-gray-600">We match your budget and requirements with ideal agencies</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <div class="lg:col-span-3">
        <h2 class="text-3xl font-bold text-text-gray mb-8">{{ $agencies->total() }} {{ $category->name }} Agencies in {{ $location->city }}</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            @forelse($agencies as $agency)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 hover:shadow-md hover:border-primary transition-all">
                <div class="flex items-start justify-between mb-3">
                    <h3 class="text-xl font-semibold text-text-gray">{{ $agency->name }}</h3>
                    @if($agency->approval_status === 'approved')
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-medium flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Verified
                    </span>
                    @endif
                </div>
                
                <p class="text-primary mb-2 font-medium">{{ $agency->industry?->name }}</p>
                
                @if($agency->service_categories && count($agency->service_categories) > 0)
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach(array_slice($agency->service_categories, 0, 3) as $service)
                    <span class="bg-primary text-white px-2 py-1 rounded text-xs">{{ $service }}</span>
                    @endforeach
                </div>
                @endif
                
                @if($agency->company_size)
                <p class="text-gray-500 text-sm mb-3">{{ $agency->company_size }} employees</p>
                @endif
                
                <p class="text-gray-600 mb-6 leading-relaxed">{{ Str::limit($agency->description, 120) }}</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="/ann/public/agency/{{ $agency->id }}/{{ Str::slug($agency->name) }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
                    <a href="/agency/{{ $agency->id }}/{{ Str::slug($agency->name) }}#contact" class="bg-primary text-white px-4 py-2 rounded-custom hover:bg-blue-700 text-sm font-medium transition-all">
                        Contact
                    </a>
                </div>
            </div>
            @empty
            <p class="text-gray-500 col-span-2">No {{ $category->name }} agencies in {{ $location->city }} yet.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $agencies->links() }}
        </div>
    </div>

    <div class="lg:col-span-1">
        @if($industryCloud->count() > 0)
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8 sticky top-8">
            <h2 class="text-xl font-semibold text-text-gray mb-4">Industries Served</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($industryCloud as $ind)
                <a href="/best-{{ Str::slug($category->name) }}-agencies-in-{{ Str::slug($location->city . '-' . $location->country) }}-for-{{ Str::slug($ind->name) }}" 
                   class="inline-block text-text-gray hover:text-primary text-sm"
                   style="font-size: {{ 12 + min($ind->agencies_count * 2, 8) }}px">
                    {{ $ind->name }}
                </a>
                @endforeach
            </div>
        </div>
        @endif
        
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8 sticky top-8">
            <h2 class="text-xl font-semibold text-text-gray mb-4">Other Cities</h2>
            <div class="flex flex-wrap gap-2">
                @php
                    $maxCount = $allLocations->max('agencies_count');
                    $serviceName = isset($subcategory) ? $subcategory->name : $category->name;
                @endphp
                @foreach($allLocations as $loc)
                @php
                    $fontSize = $maxCount > 0 ? 12 + (($loc->agencies_count / $maxCount) * 4) : 12;
                @endphp
                <a href="/best-{{ Str::slug($serviceName) }}-agencies-in-{{ Str::slug($loc->city) }}" class="inline-block text-text-gray hover:text-primary text-sm {{ $loc->id == $location->id ? 'font-bold text-primary' : '' }}" style="font-size: {{ round($fontSize) }}px">
                    {{ $loc->city }}
                </a>
                @endforeach
            </div>
        </div>

        <div class="bg-gradient-to-br from-primary to-blue-700 text-white rounded-custom p-6">
            <h3 class="text-xl font-bold mb-3">Need Help?</h3>
            <p class="text-blue-50 mb-4">Get free consultation and find the perfect {{ $category->name }} agency in {{ $location->city }}</p>
            <button onclick="openContactModal()" class="w-full bg-white text-primary px-6 py-3 rounded-custom hover:bg-gray-100 font-bold transition-all">
                Get Free Quote
            </button>
        </div>
    </div>
</div>

<!-- Bottom CTA -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white rounded-custom p-12 mt-16 text-center">
    <h2 class="text-3xl font-bold mb-4">Ready to Find Your Perfect {{ $category->name }} Agency in {{ $location->city }}?</h2>
    <p class="text-xl text-blue-50 mb-8 max-w-2xl mx-auto">Tell us about your project and we'll match you with the best local agencies — completely free!</p>
    <button onclick="openContactModal()" class="inline-block bg-white text-primary px-10 py-4 rounded-custom hover:bg-gray-100 font-bold text-lg shadow-xl">
        Get Started Now
    </button>
</div>
@endsection
