@extends('layout')

@section('title', 'Agency Network - Find Top Agencies & Software Solutions for Your Business')
@section('description', 'Connect with 500+ verified agencies specializing in design, development, marketing, and consulting. Discover software solutions tailored to your business needs.')
@section('keywords', 'agencies, software solutions, design agencies, development agencies, marketing agencies, consulting, business software, SaaS')

@section('structured_data')
@php
$websiteData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'Agency Network',
    'url' => url('/'),
    'description' => 'Connect with verified agencies and discover software solutions for your business',
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => url('/search') . '?q={search_term_string}',
        'query-input' => 'required name=search_term_string'
    ]
];

$orgData = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Agency Network',
    'url' => url('/'),
    'logo' => asset('images/logo.png'),
    'description' => 'Professional network connecting businesses with top agencies and software solutions',
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => '4.8',
        'reviewCount' => '1200',
        'bestRating' => '5'
    ]
];
@endphp
<script type="application/ld+json">{!! json_encode($websiteData) !!}</script>
<script type="application/ld+json">{!! json_encode($orgData) !!}</script>
@endsection

@section('content')
<!-- Hero Header with CTA -->
<div class="bg-gradient-to-br from-primary via-blue-600 to-blue-800 text-white -mt-8 mb-16 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold mb-3 leading-tight">Find Agencies & Software Solutions for Your Business</h1>
                <p class="text-base md:text-lg mb-4 text-blue-50">Connect with 500+ verified agencies and discover software/hardware products to achieve your business goals — 100% FREE!</p>
                <div class="flex flex-col sm:flex-row gap-2 mb-3">
                    <a href="tel:+1234567890" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2.5 rounded-custom font-bold shadow-xl flex items-center justify-center gap-2 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        Call Us Now
                    </a>
                    <a href="https://wa.me/1234567890" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-custom font-bold shadow-xl flex items-center justify-center gap-2 transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp Us
                    </a>
                </div>
                <div class="flex flex-wrap gap-3 text-blue-100 text-xs">
                    <div class="flex items-center gap-1"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> 500+ Agencies</div>
                    <div class="flex items-center gap-1"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Software & Hardware</div>
                    <div class="flex items-center gap-1"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> 100% Free</div>
                </div>
            </div>
            
            <div class="bg-white rounded-custom shadow-2xl p-4">
                <h2 class="text-lg font-bold text-text-gray mb-1">Get Free Consultation</h2>
                <p class="text-gray-600 text-xs mb-3">Tell us your needs and we'll connect you with the perfect agency</p>
                <form method="POST" action="/ann/public/callback-request" class="space-y-2">
                    @csrf
                    <input type="text" name="name" required placeholder="Your Name *" class="w-full px-3 py-1.5 text-xs rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                    <input type="email" name="email" required placeholder="Email *" class="w-full px-3 py-1.5 text-xs rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                    <input type="tel" name="phone" required placeholder="Phone *" class="w-full px-3 py-1.5 text-xs rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                    <input type="text" name="company_name" required placeholder="Company Name *" class="w-full px-3 py-1.5 text-xs rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                    <input type="text" name="designation" required placeholder="Designation *" class="w-full px-3 py-1.5 text-xs rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                    <textarea name="requirement" required rows="2" placeholder="Your Requirement *" class="w-full px-3 py-1.5 text-xs rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    <select name="good_time_to_call" required class="w-full px-3 py-1.5 text-xs rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Best Time to Call *</option>
                        <option value="Morning (9 AM - 12 PM)">Morning (9 AM - 12 PM)</option>
                        <option value="Afternoon (12 PM - 4 PM)">Afternoon (12 PM - 4 PM)</option>
                        <option value="Evening (4 PM - 7 PM)">Evening (4 PM - 7 PM)</option>
                        <option value="Anytime">Anytime</option>
                    </select>
                    <button type="submit" class="w-full bg-primary text-white px-6 py-2 rounded-custom hover:bg-blue-700 font-bold text-sm transition-all">
                        Get Free Consultation →
                    </button>
                    <p class="text-xs text-gray-500 text-center">We'll contact you via Email/SMS/WhatsApp</p>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="text-center mb-16 max-w-5xl mx-auto">
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center">
            <div class="text-4xl font-bold text-primary mb-2">500+</div>
            <div class="text-gray-600">Verified Agencies</div>
        </div>
        <div class="text-center">
            <div class="text-4xl font-bold text-primary mb-2">1,200+</div>
            <div class="text-gray-600">Successful Matches</div>
        </div>
        <div class="text-center">
            <div class="text-4xl font-bold text-primary mb-2">98%</div>
            <div class="text-gray-600">Client Satisfaction</div>
        </div>
        <div class="text-center">
            <div class="text-4xl font-bold text-primary mb-2">$0</div>
            <div class="text-gray-600">Consultation Fee</div>
        </div>
    </div>
</div>

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-4 text-center">Why Choose Us?</h2>
    <div class="bg-soft-gray rounded-custom p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <svg class="w-8 h-8 text-primary mx-auto mb-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <h3 class="font-semibold text-text-gray mb-2">Budget-Matched Partners</h3>
                <p class="text-sm text-gray-600">Match your budget with the right agency</p>
            </div>
            <div class="text-center">
                <svg class="w-8 h-8 text-primary mx-auto mb-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <h3 class="font-semibold text-text-gray mb-2">Needs-Based Matching</h3>
                <p class="text-sm text-gray-600">Connect with agencies that fit your needs</p>
            </div>
            <div class="text-center">
                <svg class="w-8 h-8 text-primary mx-auto mb-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <h3 class="font-semibold text-text-gray mb-2">Save Time & Effort</h3>
                <p class="text-sm text-gray-600">We've vetted the best agencies for you</p>
            </div>
            <div class="text-center">
                <svg class="w-8 h-8 text-primary mx-auto mb-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <h3 class="font-semibold text-text-gray mb-2">Best Value Guaranteed</h3>
                <p class="text-sm text-gray-600">Highest quality at the best price</p>
            </div>
        </div>
    </div>
</div>

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-4 text-center">Industries We Serve</h2>
    <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">We connect businesses across diverse industries with specialized agencies</p>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-16">
        <a href="/ann/public" class="bg-soft-gray rounded-custom p-6 text-center hover:bg-white hover:shadow-sm border border-transparent hover:border-primary">
            <div class="text-3xl mb-2">💻</div>
            <div class="text-sm font-medium text-text-gray">Technology</div>
        </a>
        <a href="/ann/public" class="bg-soft-gray rounded-custom p-6 text-center hover:bg-white hover:shadow-sm border border-transparent hover:border-primary">
            <div class="text-3xl mb-2">🏥</div>
            <div class="text-sm font-medium text-text-gray">Healthcare</div>
        </a>
        <a href="/ann/public" class="bg-soft-gray rounded-custom p-6 text-center hover:bg-white hover:shadow-sm border border-transparent hover:border-primary">
            <div class="text-3xl mb-2">💰</div>
            <div class="text-sm font-medium text-text-gray">Finance</div>
        </a>
        <a href="/ann/public" class="bg-soft-gray rounded-custom p-6 text-center hover:bg-white hover:shadow-sm border border-transparent hover:border-primary">
            <div class="text-3xl mb-2">🛒</div>
            <div class="text-sm font-medium text-text-gray">E-Commerce</div>
        </a>
        <a href="/ann/public" class="bg-soft-gray rounded-custom p-6 text-center hover:bg-white hover:shadow-sm border border-transparent hover:border-primary">
            <div class="text-3xl mb-2">🎓</div>
            <div class="text-sm font-medium text-text-gray">Education</div>
        </a>
        <a href="/ann/public" class="bg-soft-gray rounded-custom p-6 text-center hover:bg-white hover:shadow-sm border border-transparent hover:border-primary">
            <div class="text-3xl mb-2">🏢</div>
            <div class="text-sm font-medium text-text-gray">Real Estate</div>
        </a>
    </div>
</div>

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-4 text-center">Service Categories</h2>
    <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">Comprehensive services to meet all your business technology needs</p>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($categories as $category)
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary">
            <h3 class="text-lg font-semibold text-text-gray mb-3">{{ $category->name }}</h3>
            <div class="space-y-1">
                @foreach($category->subcategories->take(5) as $subcategory)
                <a href="/agencies?category_id={{ $category->id }}" class="block text-sm text-gray-600 hover:text-primary">• {{ $subcategory->name }}</a>
                @endforeach
                @if($category->subcategories->count() > 5)
                <a href="/agencies?category_id={{ $category->id }}" class="block text-sm text-primary hover:text-blue-700 font-medium">+ {{ $category->subcategories->count() - 5 }} more</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-8 text-center">Featured Agencies</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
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
            
            <p class="text-gray-600 mb-4 leading-relaxed text-sm">{{ Str::limit($agency->description, 80) }}</p>
            <a href="/agency/{{ $agency->id }}/{{ \Illuminate\Support\Str::slug($agency->name) }}" class="text-primary hover:text-blue-700 font-medium inline-flex items-center text-sm">
                View Details 
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
        @empty
        <p class="text-gray-500 col-span-3">No agencies available yet.</p>
        @endforelse
    </div>
</div>

@include('components.inline-cta', ['title' => 'Ready to Find Your Perfect Agency?', 'description' => 'Tell us about your project and we\'ll match you with the best agencies — completely free!'])

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-8 text-center">Featured Software</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-primary">
            <div class="text-4xl mb-3">💼</div>
            <h3 class="font-semibold text-text-gray mb-2">Salesforce</h3>
            <p class="text-sm text-gray-600 mb-2">CRM Platform</p>
            <p class="text-primary font-semibold">From $25/mo</p>
        </div>
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-primary">
            <div class="text-4xl mb-3">📊</div>
            <h3 class="font-semibold text-text-gray mb-2">Jira</h3>
            <p class="text-sm text-gray-600 mb-2">Project Management</p>
            <p class="text-primary font-semibold">From $7.75/mo</p>
        </div>
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-primary">
            <div class="text-4xl mb-3">🎯</div>
            <h3 class="font-semibold text-text-gray mb-2">HubSpot</h3>
            <p class="text-sm text-gray-600 mb-2">Marketing CRM</p>
            <p class="text-green-600 font-semibold">Free</p>
        </div>
        <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-primary">
            <div class="text-4xl mb-3">💰</div>
            <h3 class="font-semibold text-text-gray mb-2">QuickBooks</h3>
            <p class="text-sm text-gray-600 mb-2">Accounting</p>
            <p class="text-primary font-semibold">From $30/mo</p>
        </div>
    </div>
</div>

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-8 text-center">Our Expert Team</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center">
            <div class="w-24 h-24 bg-soft-gray rounded-full mx-auto mb-4 flex items-center justify-center text-4xl">👨‍💼</div>
            <h3 class="font-semibold text-text-gray mb-1">John Smith</h3>
            <p class="text-sm text-gray-600">CEO & Founder</p>
        </div>
        <div class="text-center">
            <div class="w-24 h-24 bg-soft-gray rounded-full mx-auto mb-4 flex items-center justify-center text-4xl">👩‍💻</div>
            <h3 class="font-semibold text-text-gray mb-1">Sarah Johnson</h3>
            <p class="text-sm text-gray-600">Head of Partnerships</p>
        </div>
        <div class="text-center">
            <div class="w-24 h-24 bg-soft-gray rounded-full mx-auto mb-4 flex items-center justify-center text-4xl">👨‍🔧</div>
            <h3 class="font-semibold text-text-gray mb-1">Mike Chen</h3>
            <p class="text-sm text-gray-600">Technical Director</p>
        </div>
        <div class="text-center">
            <div class="w-24 h-24 bg-soft-gray rounded-full mx-auto mb-4 flex items-center justify-center text-4xl">👩‍💼</div>
            <h3 class="font-semibold text-text-gray mb-1">Emily Davis</h3>
            <p class="text-sm text-gray-600">Client Success Manager</p>
        </div>
    </div>
</div>

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-4 text-center">Agencies Across the Globe</h2>
    <p class="text-center text-gray-600 mb-8">Find expert agencies in cities worldwide</p>
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($locationsByCountry as $country => $locations)
            <div>
                <h3 class="text-lg font-semibold text-text-gray mb-3 flex items-center gap-2">
                    <span class="text-2xl">🌍</span> {{ $country }}
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($locations as $location)
                    @php
                        $maxCount = $locations->max('agencies_count');
                        $fontSize = $maxCount > 0 ? 12 + (($location->agencies_count / $maxCount) * 4) : 12;
                    @endphp
                    <a href="/location/{{ $location->id }}/{{ \Illuminate\Support\Str::slug($location->city . '-' . $location->country) }}" 
                       class="inline-block bg-soft-gray text-text-gray px-3 py-1.5 rounded-custom hover:bg-primary hover:text-white transition text-sm"
                       style="font-size: {{ round($fontSize) }}px">
                        {{ $location->city }} <span class="text-xs opacity-75">({{ $location->agencies_count }})</span>
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mb-16">
    <h2 class="text-3xl font-semibold text-text-gray mb-4 text-center">Trusted by Leading Companies</h2>
    <p class="text-center text-gray-600 mb-8">Join hundreds of satisfied clients who found their perfect partners through us</p>
    <div class="bg-soft-gray rounded-custom p-12">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8 items-center">
            <div class="text-center text-2xl font-bold text-gray-400">ACME Corp</div>
            <div class="text-center text-2xl font-bold text-gray-400">TechStart</div>
            <div class="text-center text-2xl font-bold text-gray-400">GlobalCo</div>
            <div class="text-center text-2xl font-bold text-gray-400">InnovateLab</div>
            <div class="text-center text-2xl font-bold text-gray-400">FutureWorks</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
    <div class="bg-soft-gray rounded-custom p-10">
        <h2 class="text-2xl font-semibold text-text-gray mb-4">Who We Are</h2>
        <p class="text-gray-600 leading-relaxed mb-6">We are a resourceful team of experts dedicated to connecting businesses with the perfect technology partners. With years of industry experience, we understand what makes a successful partnership.</p>
        <div class="flex items-start space-x-3 mb-4">
            <svg class="w-6 h-6 text-primary flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-gray-600 leading-relaxed"><strong class="text-text-gray">100% Free Consultation</strong> — No hidden fees, no obligations</p>
        </div>
        <div class="flex items-start space-x-3">
            <svg class="w-6 h-6 text-primary flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-gray-600 leading-relaxed"><strong class="text-text-gray">Expert Advice</strong> — Get professional guidance at no cost</p>
        </div>
    </div>
    
    <div class="bg-primary text-white rounded-custom p-10">
        <h2 class="text-2xl font-semibold mb-4">Get Free Advice Today</h2>
        <p class="text-lg mb-6 opacity-90">Tell us about your project and we'll help you find the perfect partner — completely free, no strings attached.</p>
        <div class="space-y-4">
            <a href="/ann/public/requirements" class="block bg-white text-primary px-8 py-4 rounded-custom hover:bg-gray-100 font-medium text-center shadow-sm">Tell Us About Your Project</a>
            <a href="/ann/public/agencies" class="block bg-blue-700 text-white px-8 py-4 rounded-custom hover:bg-blue-800 font-medium text-center border-2 border-white">Browse Agencies</a>
        </div>
        <p class="text-sm mt-6 opacity-75 text-center">✓ Free consultation ✓ No commitment ✓ Expert matching</p>
    </div>
</div>
@endsection
