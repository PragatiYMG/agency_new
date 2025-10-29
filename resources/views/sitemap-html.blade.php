@extends('layout')

@section('title', 'Sitemap - Agency Network')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-4xl font-bold text-text-gray mb-8">Sitemap</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Main Pages -->
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Main Pages</h2>
            <ul class="space-y-2 text-sm">
                <li><a href="/" class="text-primary hover:underline">Home</a></li>
                <li><a href="/best-agencies" class="text-primary hover:underline">Browse Agencies</a></li>
                <li><a href="/ann/public/software" class="text-primary hover:underline">Software Solutions</a></li>
                <li><a href="/ann/public/requirements" class="text-primary hover:underline">Browse Projects</a></li>
                <li><a href="/ann/public/industries" class="text-primary hover:underline">Industries</a></li>
                <li><a href="/ann/public/locations" class="text-primary hover:underline">Locations</a></li>
                <li><a href="/register/agency" class="text-primary hover:underline">Register as Agency</a></li>
                <li><a href="/register/client" class="text-primary hover:underline">Register as Client</a></li>
            </ul>
        </div>
        
        <!-- Service Categories -->
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Service Categories</h2>
            <ul class="space-y-2 text-sm max-h-96 overflow-y-auto">
                @foreach($categories as $category)
                <li>
                    <a href="/best-{{ Str::slug($category->name) }}-agencies" class="text-primary hover:underline">
                        {{ $category->name }}
                    </a>
                    @if($category->subcategories && count($category->subcategories) > 0)
                    <ul class="ml-4 mt-1 space-y-1">
                        @foreach($category->subcategories as $sub)
                        <li><a href="/best-{{ Str::slug($sub->name) }}-agencies" class="text-gray-600 hover:text-primary">{{ $sub->name }}</a></li>
                        @endforeach
                    </ul>
                    @endif
                </li>
                @endforeach
            </ul>
        </div>
        
        <!-- Industries -->
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Industries</h2>
            <ul class="space-y-2 text-sm max-h-96 overflow-y-auto">
                @foreach($industries as $industry)
                <li><a href="/best-agencies-for-{{ Str::slug($industry->name) }}-industry" class="text-primary hover:underline">{{ $industry->name }}</a></li>
                @endforeach
            </ul>
        </div>
        
        <!-- Locations -->
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Top Cities</h2>
            <ul class="space-y-2 text-sm max-h-96 overflow-y-auto">
                @foreach($locations as $location)
                <li><a href="/best-agencies-in-{{ Str::slug($location->city . '-' . $location->country) }}" class="text-primary hover:underline">{{ $location->city }}, {{ $location->country }}</a></li>
                @endforeach
            </ul>
        </div>
        
        <!-- Software Categories -->
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Software Categories</h2>
            <ul class="space-y-2 text-sm max-h-96 overflow-y-auto">
                @foreach($softwareCategories as $softCat)
                <li><a href="/software/category/{{ $softCat->id }}/{{ Str::slug($softCat->name) }}" class="text-primary hover:underline">{{ $softCat->name }}</a></li>
                @endforeach
            </ul>
        </div>
        
        <!-- Popular Combinations -->
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Popular Searches</h2>
            <ul class="space-y-2 text-sm max-h-96 overflow-y-auto">
                @foreach($categories->take(5) as $cat)
                    @foreach($locations->take(3) as $loc)
                    <li><a href="/best-{{ Str::slug($cat->name) }}-agencies-in-{{ Str::slug($loc->city) }}" class="text-primary hover:underline">{{ $cat->name }} in {{ $loc->city }}</a></li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
