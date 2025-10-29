@extends('layout')

@section('title', isset($subcategory) ? 'Best ' . $subcategory->name . ' Agencies' : 'Best ' . $category->name . ' Agencies')
@section('description', isset($subcategory) ? 'Find top-rated ' . $subcategory->name . ' agencies specialized in ' . $category->name . '. Get matched with the perfect agency for your needs.' : 'Find top-rated ' . $category->name . ' agencies that have successfully delivered projects for businesses in your industry. Get matched with the perfect agency for your needs.')
@section('keywords', $category->name . ', agencies, services, business solutions')

@section('content')
<!-- Hero CTA Section -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white rounded-custom p-12 mb-12">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-6">Find the Perfect {{ isset($subcategory) ? $subcategory->name : $category->name }} Agency for Your Project</h1>
        <p class="text-xl mb-8 opacity-90">Connect with verified {{ isset($subcategory) ? $subcategory->name : $category->name }} agencies that have successfully served clients in your industry. Our matchmaking service ensures you find the right partner at the right price — completely free!</p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="/ann/public/requirements" class="bg-white text-primary px-8 py-4 rounded-custom hover:bg-gray-100 font-semibold text-lg shadow-lg">Get Matched with Agencies</a>
            <a href="#agencies" class="bg-blue-800 text-white px-8 py-4 rounded-custom hover:bg-blue-900 font-semibold text-lg border-2 border-white">Browse {{ isset($subcategory) ? $subcategory->name : $category->name }} Agencies</a>
        </div>
        <p class="text-sm mt-6 opacity-75">✓ Industry-Specific Expertise ✓ Verified Track Records ✓ Budget-Friendly Options ✓ Free Consultation</p>
    </div>
</div>

<!-- Value Proposition -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">🎯</div>
        <h3 class="font-semibold text-text-gray mb-2">Industry Experience</h3>
        <p class="text-sm text-gray-600">Agencies with proven success in your specific industry and business requirements</p>
    </div>
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">💼</div>
        <h3 class="font-semibold text-text-gray mb-2">Verified Partners</h3>
        <p class="text-sm text-gray-600">All agencies are thoroughly vetted with verified portfolios and client reviews</p>
    </div>
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">🤝</div>
        <h3 class="font-semibold text-text-gray mb-2">Perfect Match</h3>
        <p class="text-sm text-gray-600">We match your budget, timeline, and requirements with the ideal agency</p>
    </div>
</div>

<div id="agencies" class="mb-12">
    <h2 class="text-3xl font-semibold text-text-gray mb-4">{{ $agencies->total() }} Verified {{ isset($subcategory) ? $subcategory->name : $category->name }} Agencies</h2>
    <p class="text-gray-600 mb-6">Browse agencies with proven expertise in {{ isset($subcategory) ? $subcategory->name : $category->name }}</p>
    
    @if($citiesWithAgencies->count() > 0)
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8">
        <h3 class="text-lg font-semibold text-text-gray mb-4">Browse by City</h3>
        <div class="flex flex-wrap gap-3">
            @foreach($citiesWithAgencies as $city)
            @php
                $serviceName = isset($subcategory) ? $subcategory->name : $category->name;
            @endphp
            <a href="/best-{{ \Illuminate\Support\Str::slug($serviceName) }}-agencies-in-{{ \Illuminate\Support\Str::slug($city->city) }}" 
               class="inline-block bg-soft-gray text-text-gray px-4 py-2 rounded-custom hover:bg-primary hover:text-white transition text-sm">
                {{ $city->city }} ({{ $city->agencies_count }})
            </a>
            @endforeach
        </div>
    </div>
    @endif
    
    @if(!isset($subcategory) && $category->subcategories->count() > 0)
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8">
        <h3 class="text-lg font-semibold text-text-gray mb-4">Filter by Service</h3>
        <div class="flex flex-wrap gap-3">
            @foreach($category->subcategories as $sub)
            <a href="/best-{{ Str::slug($sub->name) }}-agencies" 
               class="inline-block bg-soft-gray text-text-gray px-4 py-2 rounded-custom hover:bg-primary hover:text-white transition text-sm">
                {{ $sub->name }}
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 sticky top-8">
            <h2 class="text-xl font-semibold text-text-gray mb-6">Filters</h2>
            
            <form method="GET" action="/agencies" class="space-y-6">
                <input type="hidden" name="category_id" value="{{ $category->id }}">
                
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

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-medium">
                        Apply Filters
                    </button>
                    <a href="/agencies?category_id={{ $category->id }}" class="flex-1 bg-soft-gray text-text-gray px-6 py-3 rounded-custom hover:bg-gray-200 font-medium text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-3">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($agencies as $agency)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 hover:shadow-md hover:border-primary">
                <h3 class="text-xl font-semibold text-text-gray mb-3">{{ $agency->name }}</h3>
                <p class="text-primary mb-2 font-medium">{{ $agency->industry?->name }}</p>
                <p class="text-gray-500 text-sm mb-3">{{ $agency->location?->city }}, {{ $agency->location?->country }}</p>
                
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
                
                <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($agency->description, 100) }}</p>
                <a href="/ann/public/agency/{{ $agency->id }}/{{ \Illuminate\Support\Str::slug($agency->name) }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
            </div>
            @empty
            <p class="text-gray-500 col-span-2">No agencies available yet.</p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $agencies->links() }}
        </div>
    </div>
</div>

<!-- Bottom CTA -->
<div class="bg-primary text-white rounded-custom p-12 mt-16 text-center">
    <h2 class="text-3xl font-bold mb-4">Ready to Find Your Perfect {{ isset($subcategory) ? $subcategory->name : $category->name }} Agency?</h2>
    <p class="text-xl mb-8 opacity-90 max-w-2xl mx-auto">Tell us about your project and we'll match you with the best {{ isset($subcategory) ? $subcategory->name : $category->name }} agencies for your needs — completely free!</p>
    <a href="/ann/public/requirements" class="inline-block bg-white text-primary px-10 py-4 rounded-custom hover:bg-gray-100 font-semibold text-lg shadow-lg">Get Started Now</a>
</div>
@endsection
