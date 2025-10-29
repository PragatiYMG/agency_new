@extends('layout')

@section('title', $product->name)

@section('content')
<div class="bg-white rounded-lg shadow-lg p-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $product->company_name }}</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div>
            <p class="text-gray-600 font-semibold">Category</p>
            <p class="text-gray-800">{{ $product->category?->name ?? 'N/A' }}</p>
        </div>
        @if($product->subcategory)
        <div>
            <p class="text-gray-600 font-semibold">Subcategory</p>
            <p class="text-gray-800">{{ $product->subcategory->name }}</p>
        </div>
        @endif
        @if($product->vendor)
        <div>
            <p class="text-gray-600 font-semibold">Vendor</p>
            <p class="text-gray-800">{{ $product->vendor }}</p>
        </div>
        @endif
    </div>

    @if($product->price)
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-3">Pricing</h2>
        <p class="text-blue-600 text-2xl font-bold">${{ number_format($product->price, 2) }}</p>
        <p class="text-gray-600">{{ $product->pricing_model }}</p>
    </div>
    @endif

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-3">Description</h2>
        <p class="text-gray-700">{{ $product->description ?? 'No description available.' }}</p>
    </div>

    @if($product->features && count($product->features) > 0)
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-3">Features</h2>
        <ul class="list-disc list-inside text-gray-700">
            @foreach($product->features as $feature)
            <li>{{ $feature }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if($product->website_url)
    <div class="mb-6">
        <a href="{{ $product->website_url }}" target="_blank" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">Visit Website →</a>
    </div>
    @endif

    <div class="mt-8">
        <a href="/ann/public/software" class="text-blue-600 hover:text-blue-800">← Back to Software</a>
    </div>
</div>
@endsection
