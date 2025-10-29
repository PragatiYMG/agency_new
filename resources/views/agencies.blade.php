@extends('layout')

@section('title', 'Find the Perfect Agency Partner for Your Business')

@section('content')
<!-- Hero Header with Lead Generation -->
<div class="bg-gradient-to-br from-primary to-blue-700 text-white py-20 mb-16 -mt-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-5xl font-bold mb-6 leading-tight">Find Your Perfect Agency Partner</h1>
                <p class="text-xl mb-8 text-blue-50">Connect with verified agencies specializing in software, design, marketing, and consulting. Get matched with the right partner for your business needs.</p>
                <div class="flex flex-wrap gap-4 mb-8">
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-blue-50">500+ Verified Agencies</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-blue-50">Free Consultation</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-blue-50">No Hidden Fees</span>
                    </div>
                </div>
                <a href="#callback-form" class="inline-block bg-white text-primary px-8 py-4 rounded-custom hover:bg-blue-50 font-bold text-lg transition-all shadow-lg">
                    Get Free Consultation →
                </a>
            </div>
            
            <!-- Callback Form -->
            <div class="bg-white rounded-custom shadow-2xl p-6" id="callback-form">
                <h2 class="text-xl font-bold text-text-gray mb-1">Request a Callback</h2>
                <p class="text-gray-600 text-sm mb-3">Fill out the form and we'll help you find the perfect agency match</p>
                
                <form method="POST" action="/callback-request" class="space-y-2">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-text-gray mb-0.5">Full Name *</label>
                        <input type="text" name="name" required class="w-full px-3 py-1.5 text-sm rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-text-gray mb-0.5">Email *</label>
                            <input type="email" name="email" required class="w-full px-3 py-1.5 text-sm rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-gray mb-0.5">Phone *</label>
                            <input type="tel" name="phone" required class="w-full px-3 py-1.5 text-sm rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-text-gray mb-0.5">Company Name *</label>
                            <input type="text" name="company_name" required class="w-full px-3 py-1.5 text-sm rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-gray mb-0.5">Designation *</label>
                            <input type="text" name="designation" required class="w-full px-3 py-1.5 text-sm rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-text-gray mb-0.5">Your Requirement *</label>
                        <textarea name="requirement" required rows="2" class="w-full px-3 py-1.5 text-sm rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-text-gray mb-0.5">Good Time to Call *</label>
                        <select name="good_time_to_call" required class="w-full px-3 py-1.5 text-sm rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Select a time</option>
                            <option value="Morning (9 AM - 12 PM)">Morning (9 AM - 12 PM)</option>
                            <option value="Afternoon (12 PM - 4 PM)">Afternoon (12 PM - 4 PM)</option>
                            <option value="Evening (4 PM - 7 PM)">Evening (4 PM - 7 PM)</option>
                            <option value="Anytime">Anytime</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-primary text-white px-6 py-2.5 rounded-custom hover:bg-blue-700 font-bold transition-all">
                        Request Callback
                    </button>
                    
                    <p class="text-xs text-gray-500 text-center">By submitting, you agree to receive confirmation via Email/SMS/WhatsApp</p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Category & Subcategory Cloud -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-text-gray mb-3 text-center">Browse by Service Category</h2>
    <p class="text-gray-600 text-center mb-6 text-sm">Find agencies specializing in your required services</p>
    
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($categories as $category)
            <div>
                <h3 class="text-base font-semibold text-text-gray mb-2">
                    <a href="/best-{{ Str::slug($category->name) }}-agencies" class="hover:text-primary transition-all">
                        {{ $category->name }}
                    </a>
                </h3>
                <div class="flex flex-wrap gap-1">
                    @if($category->subcategories && count($category->subcategories) > 0)
                        @foreach($category->subcategories->take(4) as $subcategory)
                        <a href="/best-{{ Str::slug($subcategory->name) }}-agencies" class="bg-soft-gray hover:bg-primary hover:text-white text-text-gray px-2 py-1 rounded text-xs transition-all">
                            {{ $subcategory->name }}
                        </a>
                        @endforeach
                        @if($category->subcategories->count() > 4)
                        <a href="/best-{{ Str::slug($category->name) }}-agencies" class="text-primary hover:underline text-xs px-2 py-1">
                            +{{ $category->subcategories->count() - 4 }} more
                        </a>
                        @endif
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Search Bar -->
<div class="mb-8">
    <form method="GET" action="/agencies" class="max-w-2xl mx-auto">
        <div class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search agencies by name, services, or technologies..." class="flex-1 px-4 py-3 rounded-custom bg-white border border-gray-200 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary shadow-sm">
            <button type="submit" class="bg-primary text-white px-8 py-3 rounded-custom hover:bg-blue-700 font-medium">
                Search
            </button>
        </div>
        @foreach(request()->except(['search', 'page']) as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
    </form>
</div>

<div class="mb-8">
    <h2 class="text-2xl font-semibold text-text-gray mb-2">All Agencies</h2>
    <p class="text-gray-600">{{ $agencies->total() }} agencies available</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Filters Sidebar -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 sticky top-8">
            <h3 class="text-xl font-semibold text-text-gray mb-6">Filters</h3>
            
            <form method="GET" action="/agencies" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Service Category</label>
                    <select name="category_id" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">All Services</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Industry</label>
                    <select name="industry_id" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">All Industries</option>
                        @foreach($industries as $industry)
                        <option value="{{ $industry->id }}" {{ request('industry_id') == $industry->id ? 'selected' : '' }}>
                            {{ $industry->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Location</label>
                    <select name="location_id" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">All Locations</option>
                        @foreach($locations as $location)
                        <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->city }}, {{ $location->country }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Company Size</label>
                    <select name="company_size" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">All Sizes</option>
                        <option value="10-20" {{ request('company_size') == '10-20' ? 'selected' : '' }}>10-20</option>
                        <option value="20-50" {{ request('company_size') == '20-50' ? 'selected' : '' }}>20-50</option>
                        <option value="50-100" {{ request('company_size') == '50-100' ? 'selected' : '' }}>50-100</option>
                        <option value="100-200" {{ request('company_size') == '100-200' ? 'selected' : '' }}>100-200</option>
                        <option value="200+" {{ request('company_size') == '200+' ? 'selected' : '' }}>200+</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Sort By</label>
                    <select name="sort" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                    </select>
                </div>

                <input type="hidden" name="search" value="{{ request('search') }}">
                
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-medium">
                        Apply
                    </button>
                    <a href="/agencies" class="flex-1 bg-soft-gray text-text-gray px-6 py-3 rounded-custom hover:bg-gray-200 font-medium text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Agencies Grid -->
    <div class="lg:col-span-3">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($agencies as $agency)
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
                <div class="flex items-center gap-3 text-gray-500 text-sm mb-3">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $agency->location?->city }}, {{ $agency->location?->country }}
                    </span>
                    @if($agency->company_size)
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        {{ $agency->company_size }} employees
                    </span>
                    @endif
                </div>
                
                @if($agency->service_categories && count($agency->service_categories) > 0)
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach(array_slice($agency->service_categories, 0, 3) as $service)
                    <span class="bg-primary text-white px-2 py-1 rounded text-xs">{{ $service }}</span>
                    @endforeach
                </div>
                @endif
                
                @if($agency->tech_capabilities && count($agency->tech_capabilities) > 0)
                <div class="flex flex-wrap gap-1 mb-4">
                    @foreach(array_slice($agency->tech_capabilities, 0, 3) as $tech)
                    <span class="bg-soft-gray text-text-gray px-2 py-1 rounded text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                @endif
                
                <p class="text-gray-600 mb-6 leading-relaxed">{{ Str::limit($agency->description, 120) }}</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="/ann/public/agency/{{ $agency->id }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
                    <a href="/agency/{{ $agency->id }}#contact" class="bg-primary text-white px-4 py-2 rounded-custom hover:bg-blue-700 text-sm font-medium transition-all">
                        Contact
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $agencies->links() }}
        </div>
    </div>
</div>

<!-- Bottom CTA -->
<div class="mt-16 bg-gradient-to-r from-primary to-blue-700 text-white rounded-custom p-12 text-center">
    <h2 class="text-3xl font-bold mb-4">Can't Find the Right Agency?</h2>
    <p class="text-xl text-blue-50 mb-8">Let our experts help you find the perfect match for your business needs</p>
    <a href="#callback-form" class="inline-block bg-white text-primary px-8 py-4 rounded-custom hover:bg-blue-50 font-bold text-lg transition-all shadow-lg">
        Request Free Consultation
    </a>
</div>
@endsection
