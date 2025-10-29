@extends('layout')

@section('title', 'Best ' . $category->name . ' Software')
@section('description', 'Discover the best ' . $category->name . ' software solutions. Compare features, pricing, and reviews to find the perfect software for your business needs.')
@section('keywords', $category->name . ', software, tools, solutions, business software')

@section('content')
<!-- Hero CTA Section -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white rounded-custom p-12 mb-12">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-6">Find the Best {{ $category->name }} Software for Your Business</h1>
        <p class="text-xl mb-8 opacity-90">Not sure which {{ $category->name }} software is right for you? Our expert consultants will help you choose the perfect solution tailored to your needs and budget — completely free!</p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="/ann/public/requirements" class="bg-white text-primary px-8 py-4 rounded-custom hover:bg-gray-100 font-semibold text-lg shadow-lg">Get Free Consultation</a>
            <a href="#products" class="bg-blue-800 text-white px-8 py-4 rounded-custom hover:bg-blue-900 font-semibold text-lg border-2 border-white">Browse {{ $category->name }} Software</a>
        </div>
        <p class="text-sm mt-6 opacity-75">✓ Expert Guidance ✓ Best Price Guarantee ✓ Tailored Recommendations ✓ No Commitment</p>
    </div>
</div>

<!-- Value Proposition -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">🎯</div>
        <h3 class="font-semibold text-text-gray mb-2">Perfect Match</h3>
        <p class="text-sm text-gray-600">We analyze your requirements and match you with the ideal {{ $category->name }} software</p>
    </div>
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">💰</div>
        <h3 class="font-semibold text-text-gray mb-2">Best Pricing</h3>
        <p class="text-sm text-gray-600">Get exclusive deals and negotiate the best prices on your behalf</p>
    </div>
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center">
        <div class="text-4xl mb-3">⚡</div>
        <h3 class="font-semibold text-text-gray mb-2">Save Time</h3>
        <p class="text-sm text-gray-600">Skip hours of research — we've already vetted the best solutions</p>
    </div>
</div>

<div id="products" class="mb-12">
    <h2 class="text-3xl font-semibold text-text-gray mb-4">{{ $products->total() }} {{ $category->name }} Software Solutions</h2>
    <p class="text-gray-600 mb-6">Compare features, pricing, and reviews to find your perfect match</p>
    
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-text-gray mb-4">Browse by Category</h2>
        <div class="flex flex-wrap gap-3">
            @foreach($categoriesWithCount as $cat)
            <a href="/software/category/{{ $cat->id }}/{{ \Illuminate\Support\Str::slug($cat->name) }}" 
               class="inline-block bg-soft-gray text-text-gray px-4 py-2 rounded-custom hover:bg-primary hover:text-white transition {{ $cat->id == $category->id ? 'bg-primary text-white' : '' }}"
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
            
            <form method="GET" action="/software/category/{{ $category->id }}/{{ \Illuminate\Support\Str::slug($category->name) }}" class="space-y-6">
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
                    <a href="/software/category/{{ $category->id }}/{{ \Illuminate\Support\Str::slug($category->name) }}" class="flex-1 bg-soft-gray text-text-gray px-6 py-3 rounded-custom hover:bg-gray-200 font-medium text-center">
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
                <h3 class="text-xl font-semibold text-text-gray mb-2">{{ $product->name }}</h3>
                <p class="text-primary mb-2 font-medium">{{ $product->category?->name }}</p>
                @if($product->vendor)
                <p class="text-gray-500 text-sm mb-2">by {{ $product->vendor }}</p>
                @endif
                @if($product->price)
                <p class="text-primary font-semibold mb-3">${{ number_format($product->price, 2) }}/{{ $product->pricing_model }}</p>
                @else
                <p class="text-green-600 font-semibold mb-3">Free</p>
                @endif
                <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($product->description, 100) }}</p>
                <a href="/software/{{ $product->id }}/{{ \Illuminate\Support\Str::slug($product->name) }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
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
