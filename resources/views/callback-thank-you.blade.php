@extends('layout')

@section('title', 'Thank You - Callback Request Submitted')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Thank You Message -->
        <div class="bg-white rounded-custom shadow-lg border border-gray-100 p-8 mb-12">
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0">
                    <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-text-gray mb-2">Thank You!</h1>
                    <p class="text-lg text-gray-600 mb-6">Your callback request has been submitted successfully.</p>
                    
                    <div class="bg-soft-gray rounded-custom p-4 mb-6">
                        <h2 class="text-base font-semibold text-text-gray mb-3">What Happens Next?</h2>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>You will receive a <strong>confirmation via Email, SMS, or WhatsApp</strong> shortly</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>Please <strong>confirm your availability</strong> by responding to the message</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>Our team will <strong>call you back</strong> at your preferred time</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-primary mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>We'll help you find the <strong>perfect agency match</strong> for your needs</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="flex gap-3">
                        <a href="/ann/public/agencies" class="bg-primary text-white px-6 py-2.5 rounded-custom hover:bg-blue-700 font-medium transition-all">
                            Browse Agencies
                        </a>
                        <a href="/ann/public" class="bg-soft-gray text-text-gray px-6 py-2.5 rounded-custom hover:bg-gray-200 font-medium transition-all">
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recently Added Agencies -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-text-gray mb-4">Recently Added Agencies</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($agencies as $agency)
                <a href="/agency/{{ $agency->id }}" class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary transition-all">
                    <h3 class="text-lg font-semibold text-text-gray mb-2">{{ $agency->name }}</h3>
                    <p class="text-primary text-sm mb-2">{{ $agency->industry?->name }}</p>
                    <p class="text-gray-500 text-sm">{{ $agency->location?->city }}, {{ $agency->location?->country }}</p>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Recently Added Software -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-text-gray mb-4">Recently Added Software</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <a href="/software/{{ $product->id }}" class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary transition-all">
                    <h3 class="text-lg font-semibold text-text-gray mb-2">{{ $product->name }}</h3>
                    <p class="text-primary text-sm mb-2">{{ $product->category?->name }}</p>
                    <p class="text-gray-600 text-sm">{{ $product->vendor }}</p>
                </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Agency Categories -->
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-text-gray mb-4">Popular Agency Categories</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $category)
                    <a href="/agencies/category/{{ $category->id }}/{{ Str::slug($category->name) }}" class="bg-soft-gray hover:bg-primary hover:text-white text-text-gray px-3 py-2 rounded-custom text-sm transition-all">
                        {{ $category->name }} ({{ $category->agencies_count }})
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Software Categories -->
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-text-gray mb-4">Popular Software Categories</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($softwareCategories as $category)
                    <a href="/software/category/{{ $category->id }}/{{ Str::slug($category->name) }}" class="bg-soft-gray hover:bg-primary hover:text-white text-text-gray px-3 py-2 rounded-custom text-sm transition-all">
                        {{ $category->name }} ({{ $category->products_count }})
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Top Locations -->
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-text-gray mb-4">Top Locations</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($locations as $location)
                    <a href="/location/{{ $location->id }}/{{ Str::slug($location->city . '-' . $location->country) }}" class="bg-soft-gray hover:bg-primary hover:text-white text-text-gray px-3 py-2 rounded-custom text-sm transition-all">
                        {{ $location->city }}, {{ $location->country }} ({{ $location->agencies_count }})
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Top Industries -->
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-text-gray mb-4">Top Industries</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($industries as $industry)
                    <a href="/industry/{{ $industry->id }}/{{ Str::slug($industry->name) }}" class="bg-soft-gray hover:bg-primary hover:text-white text-text-gray px-3 py-2 rounded-custom text-sm transition-all">
                        {{ $industry->name }} ({{ $industry->agencies_count }})
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
