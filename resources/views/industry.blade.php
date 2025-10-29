@extends('layout')

@section('title', isset($serviceCategory) ? 'Best ' . $serviceCategory . ' Agencies for ' . $industry->name . ' Industry' . (isset($selectedLocation) ? ' in ' . $selectedLocation->city : '') : 'Best Agencies for ' . $industry->name . ' Industry')

@section('meta_description', isset($serviceCategory) ? 'Find top-rated ' . $serviceCategory . ' agencies specialized in ' . $industry->name . ' industry' . (isset($selectedLocation) ? ' in ' . $selectedLocation->city : '') . '. Compare verified agencies and get matched with the perfect partner.' : 'Find top-rated agencies specialized in ' . $industry->name . ' industry. Compare verified agencies and get matched with the perfect partner.')

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">
            @if(isset($serviceCategory))
                Best {{ $serviceCategory }} Agencies for {{ $industry->name }} Industry{{ isset($selectedLocation) ? ' in ' . $selectedLocation->city : '' }}
            @else
                Best Agencies for {{ $industry->name }} Industry
            @endif
        </h1>
        <p class="text-xl mb-8 text-blue-50">
            @if(isset($serviceCategory))
                Find top-rated {{ $serviceCategory }} agencies specialized in {{ $industry->name }} industry{{ isset($selectedLocation) ? ' in ' . $selectedLocation->city : '' }}. Get matched with the perfect partner — 100% FREE!
            @else
                Find top-rated agencies specialized in {{ $industry->name }} industry. Get matched with the perfect partner — 100% FREE!
            @endif
        </p>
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

<!-- Filters -->
<div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
            <select name="location_id" class="w-full px-4 py-2 border border-gray-300 rounded-custom" onchange="this.form.submit()">
                <option value="">All Locations</option>
                @foreach($locations as $location)
                <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                    {{ $location->city }} ({{ $location->agencies_count }})
                </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Company Size</label>
            <select name="company_size" class="w-full px-4 py-2 border border-gray-300 rounded-custom" onchange="this.form.submit()">
                <option value="">All Sizes</option>
                <option value="1-10" {{ request('company_size') == '1-10' ? 'selected' : '' }}>1-10 employees</option>
                <option value="11-50" {{ request('company_size') == '11-50' ? 'selected' : '' }}>11-50 employees</option>
                <option value="51-200" {{ request('company_size') == '51-200' ? 'selected' : '' }}>51-200 employees</option>
                <option value="201-500" {{ request('company_size') == '201-500' ? 'selected' : '' }}>201-500 employees</option>
                <option value="500+" {{ request('company_size') == '500+' ? 'selected' : '' }}>500+ employees</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select name="sort" class="w-full px-4 py-2 border border-gray-300 rounded-custom" onchange="this.form.submit()">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
            </select>
        </div>
        
        <div class="flex items-end">
            <a href="/ann/public/industry/{{ $industry->id }}/{{ Str::slug($industry->name) }}" class="w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-custom hover:bg-gray-300 text-center">
                Clear Filters
            </a>
        </div>
    </form>
</div>

<!-- Service Categories Tag Cloud -->
@if(count($serviceCategoryCounts) > 0)
<div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
    <h3 class="text-xl font-semibold text-text-gray mb-4">Popular Services in {{ $industry->name }}</h3>
    <div class="flex flex-wrap gap-3">
        @php
            $maxCount = max($serviceCategoryCounts);
        @endphp
        @foreach($serviceCategoryCounts as $category => $count)
        @php
            $fontSize = 12 + (($count / $maxCount) * 4);
            $serviceSlug = Str::slug($category);
            $industrySlug = Str::slug($industry->name);
            $seoUrl = '/best-' . $serviceSlug . '-agencies-for-' . $industrySlug . '-industry';
        @endphp
        <a href="{{ $seoUrl }}" 
           class="inline-block px-3 py-1 {{ isset($serviceCategory) && $serviceCategory == $category ? 'bg-primary text-white' : 'bg-soft-gray hover:bg-primary hover:text-white' }} rounded-custom transition"
           style="font-size: {{ round($fontSize) }}px">
            {{ $category }} ({{ $count }})
        </a>
        @endforeach
    </div>
</div>
@endif

<!-- Location Tag Cloud -->
@if($locations->count() > 0)
<div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
    <h3 class="text-xl font-semibold text-text-gray mb-4">{{ $industry->name }} Agencies by Location</h3>
    <div class="flex flex-wrap gap-3">
        @php
            $maxCount = $locations->max('agencies_count');
        @endphp
        @foreach($locations as $location)
        @php
            $fontSize = 12 + (($location->agencies_count / $maxCount) * 4);
            if (isset($serviceCategory)) {
                $serviceSlug = Str::slug($serviceCategory);
                $industrySlug = Str::slug($industry->name);
                $locationSlug = Str::slug($location->city);
                $locationUrl = '/best-' . $serviceSlug . '-agencies-for-' . $industrySlug . '-industry-in-' . $locationSlug;
            } else {
                $locationUrl = '?location_id=' . $location->id;
            }
        @endphp
        <a href="{{ $locationUrl }}" 
           class="inline-block px-3 py-1 {{ isset($selectedLocation) && $selectedLocation->id == $location->id ? 'bg-primary text-white' : 'bg-soft-gray hover:bg-primary hover:text-white' }} rounded-custom transition"
           style="font-size: {{ round($fontSize) }}px">
            {{ $location->city }} ({{ $location->agencies_count }})
        </a>
        @endforeach
    </div>
</div>
@endif

<h2 class="text-3xl font-bold text-text-gray mb-6">{{ $agencies->total() }} {{ Str::plural('Agency', $agencies->total()) }} Found</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($agencies as $agency)
    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $agency->name }}</h3>
        <p class="text-gray-500 text-sm mb-4">{{ $agency->location?->city }}, {{ $agency->location?->country }}</p>
        <p class="text-gray-700 mb-4">{{ Str::limit($agency->description, 100) }}</p>
        <a href="/ann/public/agency/{{ $agency->id }}" class="text-blue-600 hover:text-blue-800 font-semibold">View Details →</a>
    </div>
    @empty
    <p class="text-gray-500 col-span-3">No agencies found with the selected filters.</p>
    @endforelse
</div>

<div class="mt-8">
    {{ $agencies->links() }}
</div>
@endsection
