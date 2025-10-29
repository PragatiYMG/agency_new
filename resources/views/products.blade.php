@extends('layout')

@section('title', 'Software')

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Find the Perfect Software for Your Business</h1>
        <p class="text-xl mb-8 text-blue-50">Browse {{ $products->total() }}+ software solutions. Get expert recommendations — 100% FREE!</p>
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

<div class="mb-12">
    
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-text-gray mb-4">Browse by Category</h2>
        <div class="flex flex-wrap gap-3">
            @foreach($categoriesWithCount as $cat)
            <a href="/software/category/{{ $cat->id }}/{{ \Illuminate\Support\Str::slug($cat->name) }}" 
               class="inline-block bg-soft-gray text-text-gray px-4 py-2 rounded-custom hover:bg-primary hover:text-white transition"
               style="font-size: {{ 13 + ($cat->products_count * 0.3) }}px; font-weight: {{ $cat->products_count > 10 ? '600' : '400' }}">
                {{ $cat->name }} <span class="text-xs opacity-75">({{ $cat->products_count }})</span>
            </a>
            @endforeach
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 sticky top-8">
            <h2 class="text-xl font-semibold text-text-gray mb-6">Filters</h2>
            
            <form method="GET" action="/software" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Category</label>
                    <select name="category_id" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Price Range</label>
                    <select name="price_range" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">All Prices</option>
                        <option value="free" {{ request('price_range') == 'free' ? 'selected' : '' }}>Free</option>
                        <option value="under_50" {{ request('price_range') == 'under_50' ? 'selected' : '' }}>Under $50</option>
                        <option value="50_100" {{ request('price_range') == '50_100' ? 'selected' : '' }}>$50 - $100</option>
                        <option value="over_100" {{ request('price_range') == 'over_100' ? 'selected' : '' }}>Over $100</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Pricing Model</label>
                    <select name="pricing_model" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">All Models</option>
                        <option value="Free" {{ request('pricing_model') == 'Free' ? 'selected' : '' }}>Free</option>
                        <option value="Monthly" {{ request('pricing_model') == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="Yearly" {{ request('pricing_model') == 'Yearly' ? 'selected' : '' }}>Yearly</option>
                        <option value="Per user/month" {{ request('pricing_model') == 'Per user/month' ? 'selected' : '' }}>Per User/Month</option>
                    </select>
                </div>

                <div>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_featured" value="1" {{ request('is_featured') ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                        <span class="text-sm font-medium text-text-gray">Featured Only</span>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-gray mb-2">Sort By</label>
                    <select name="sort" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-medium">
                        Apply Filters
                    </button>
                    <a href="/software" class="flex-1 bg-soft-gray text-text-gray px-6 py-3 rounded-custom hover:bg-gray-200 font-medium text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-3">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $product)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary">
                @if($product->is_featured)
                <span class="inline-block bg-primary text-white text-xs px-2 py-1 rounded mb-2">Featured</span>
                @endif
                <h3 class="text-xl font-semibold text-text-gray mb-2">{{ $product->company_name }}</h3>
                <p class="text-primary mb-2 font-medium">{{ $product->category?->name }}</p>
                @if($product->website_url)
                <p class="text-gray-500 text-sm mb-2">{{ $product->website_url }}</p>
                @endif
                @if($product->price)
                <p class="text-primary font-semibold mb-3">${{ number_format($product->price, 2) }}/{{ $product->pricing_model }}</p>
                @else
                <p class="text-green-600 font-semibold mb-3">Free</p>
                @endif
                <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($product->description, 100) }}</p>
                <a href="/software/{{ $product->id }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
            </div>
            @empty
            <p class="text-gray-500 col-span-3">No software available yet.</p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
