@extends('layout')

@section('title', 'Search Results')

@section('content')
<div class="mb-12">
    <h1 class="text-4xl font-semibold text-text-gray mb-4">Search Results for "{{ $query }}"</h1>
    <p class="text-gray-600">{{ $agencies->count() + $products->count() }} results found</p>
</div>

@if($categories->count() > 0 || $industries->count() > 0 || $locations->count() > 0)
<div class="mb-12">
    <div class="flex flex-wrap gap-2 items-center">
        @foreach($categories as $category)
        <a href="/agencies?category_id={{ $category->id }}" class="bg-primary text-white px-3 py-1.5 rounded-custom hover:bg-blue-700 text-sm">
            {{ $category->name }}
        </a>
        @endforeach
        @foreach($industries as $industry)
        <a href="/industry/{{ $industry->id }}" class="bg-soft-gray text-text-gray px-3 py-1.5 rounded-custom hover:bg-primary hover:text-white text-sm">
            {{ $industry->name }}
        </a>
        @endforeach
        @foreach($locations as $location)
        <a href="/location/{{ $location->id }}" class="bg-soft-gray text-text-gray px-3 py-1.5 rounded-custom hover:bg-primary hover:text-white text-sm">
            📍 {{ $location->city }}, {{ $location->country }}
        </a>
        @endforeach
    </div>
</div>
@endif

@if($agencies->count() > 0)
<div class="mb-12">
    <h2 class="text-2xl font-semibold text-text-gray mb-6">Agencies ({{ $agencies->count() }})</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($agencies as $agency)
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary">
            <h3 class="text-xl font-semibold text-text-gray mb-2">{{ $agency->name }}</h3>
            <p class="text-primary mb-2 font-medium">{{ $agency->industry?->name }}</p>
            <p class="text-gray-500 text-sm mb-3">{{ $agency->location?->city }}, {{ $agency->location?->country }}</p>
            
            @if($agency->service_categories && count($agency->service_categories) > 0)
            <div class="flex flex-wrap gap-1 mb-3">
                @foreach(array_slice($agency->service_categories, 0, 3) as $service)
                <span class="bg-primary text-white px-2 py-1 rounded text-xs">{{ $service }}</span>
                @endforeach
            </div>
            @endif
            
            <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($agency->description, 100) }}</p>
            <a href="/ann/public/agency/{{ $agency->id }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
        </div>
        @endforeach
    </div>
</div>
@endif

@if($products->count() > 0)
<div class="mb-12">
    <h2 class="text-2xl font-semibold text-text-gray mb-6">Software Products ({{ $products->count() }})</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary">
            @if($product->is_featured)
            <span class="inline-block bg-primary text-white text-xs px-2 py-1 rounded mb-2">Featured</span>
            @endif
            <h3 class="text-lg font-semibold text-text-gray mb-2">{{ $product->company_name }}</h3>
            <p class="text-primary mb-2 font-medium text-sm">{{ $product->category?->name }}</p>
            @if($product->website_url)
            <p class="text-gray-500 text-xs mb-2">{{ $product->website_url }}</p>
            @endif
            @if($product->price)
            <p class="text-primary font-semibold mb-3">${{ number_format($product->price, 2) }}</p>
            @else
            <p class="text-green-600 font-semibold mb-3">Free</p>
            @endif
            <a href="/software/{{ $product->id }}" class="text-primary hover:text-blue-700 font-medium text-sm">View Details →</a>
        </div>
        @endforeach
    </div>
</div>
@endif

@if($agencies->count() == 0 && $products->count() == 0 && $categories->count() == 0 && $industries->count() == 0 && $locations->count() == 0)
<div class="text-center py-12">
    <p class="text-gray-500 text-lg">No results found matching your search.</p>
    <p class="text-gray-400 mt-2">Try different keywords or browse our <a href="/ann/public/agencies" class="text-primary hover:text-blue-700">agencies</a> and <a href="/ann/public/software" class="text-primary hover:text-blue-700">software</a>.</p>
</div>
@endif
@endsection
