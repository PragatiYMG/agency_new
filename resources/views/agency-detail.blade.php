<!-- Hero Header -->
<div class="bg-gradient-to-r from-primary to-blue-700 text-white -mt-8 mb-12 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <h1 class="text-5xl font-bold">{{ $agency->name }}</h1>
                    @if($agency->approval_status === 'approved')
                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Verified
                    </span>
                    @endif
                </div>
                <p class="text-xl text-blue-50 mb-6">{{ $agency->industry?->name }} • {{ $agency->location?->city }}, {{ $agency->location?->country }}</p>
                <div class="flex flex-wrap gap-4 mb-6">
                    @if($agency->company_size)
                    <div class="flex items-center gap-2 bg-white bg-opacity-20 px-4 py-2 rounded-custom">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        {{ $agency->company_size }} Employees
                    </div>
                    @endif
                    @if($agency->founded_year)
                    <div class="flex items-center gap-2 bg-white bg-opacity-20 px-4 py-2 rounded-custom">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Founded {{ $agency->founded_year }}
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="bg-white rounded-custom shadow-2xl p-6 text-text-gray">
                <h3 class="text-xl font-bold mb-4">Get in Touch</h3>
                <div class="space-y-3">
                    <button onclick="openContactModal()" class="w-full bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-bold transition-all">
                        Request Consultation
                    </button>
                    <a href="tel:+1234567890" class="w-full bg-orange-500 text-white px-6 py-3 rounded-custom hover:bg-orange-600 font-bold flex items-center justify-center gap-2 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        Call Now
                    </a>
                    <a href="https://wa.me/1234567890" target="_blank" class="w-full bg-green-500 text-white px-6 py-3 rounded-custom hover:bg-green-600 font-bold flex items-center justify-center gap-2 transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                </div>
                <p class="text-xs text-gray-500 text-center mt-4">100% Free Consultation</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- About -->
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
                <h2 class="text-3xl font-bold text-text-gray mb-6">About {{ $agency->name }}</h2>
                <p class="text-gray-600 leading-relaxed text-lg">{{ $agency->description ?? 'No description available.' }}</p>
            </div>

            <!-- Services -->
            @if($agency->services_offered)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
                <h2 class="text-3xl font-bold text-text-gray mb-6">Services Offered</h2>
                <p class="text-gray-600 leading-relaxed">{{ $agency->services_offered }}</p>
            </div>
            @endif

            <!-- Service Categories -->
            @if($agency->service_categories && count($agency->service_categories) > 0)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
                <h2 class="text-3xl font-bold text-text-gray mb-6">Service Categories</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($agency->service_categories as $service)
                    <span class="bg-primary text-white px-5 py-3 rounded-custom text-base font-medium">{{ $service }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Tech Capabilities -->
            @if($agency->tech_capabilities && count($agency->tech_capabilities) > 0)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
                <h2 class="text-3xl font-bold text-text-gray mb-6">Technologies & Tools</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($agency->tech_capabilities as $tech)
                    <span class="bg-soft-gray text-text-gray px-5 py-3 rounded-custom text-base border border-gray-200">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Industry Expertise -->
            @if($agency->industry_capabilities && count($agency->industry_capabilities) > 0)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
                <h2 class="text-3xl font-bold text-text-gray mb-6">Industry Expertise</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($agency->industry_capabilities as $ind)
                    <span class="bg-blue-50 text-primary px-5 py-3 rounded-custom text-base border border-primary font-medium">{{ $ind }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Reviews -->
            @if($agency->reviews && $agency->reviews->count() > 0)
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 mb-8">
                <h2 class="text-3xl font-bold text-text-gray mb-6">Client Reviews</h2>
                @foreach($agency->reviews as $review)
                <div class="bg-soft-gray rounded-custom p-6 mb-4">
                    <div class="flex items-center mb-3">
                        <div class="text-primary text-2xl">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)★@else☆@endif
                            @endfor
                        </div>
                        <span class="ml-3 text-text-gray font-semibold">{{ $review->rating }}/5</span>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-3">{{ $review->review }}</p>
                    <p class="text-sm text-gray-500 font-medium">— {{ $review->customer->name }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Quick Info -->
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8 sticky top-8">
                <h3 class="text-xl font-bold text-text-gray mb-4">Quick Info</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Industry</p>
                        <p class="text-text-gray font-semibold">{{ $agency->industry?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Location</p>
                        <p class="text-text-gray font-semibold">{{ $agency->location?->city }}, {{ $agency->location?->country }}</p>
                    </div>
                    @if($agency->company_size)
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Team Size</p>
                        <p class="text-text-gray font-semibold">{{ $agency->company_size }} Employees</p>
                    </div>
                    @endif
                    @if($agency->founded_year)
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Founded</p>
                        <p class="text-text-gray font-semibold">{{ $agency->founded_year }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- CTA Box -->
            <div class="bg-gradient-to-br from-primary to-blue-700 text-white rounded-custom p-6 mb-8">
                <h3 class="text-xl font-bold mb-3">Ready to Work Together?</h3>
                <p class="text-blue-50 mb-4">Get a free consultation and discuss your project requirements</p>
                <button onclick="openContactModal()" class="w-full bg-white text-primary px-6 py-3 rounded-custom hover:bg-gray-100 font-bold transition-all">
                    Get Free Quote
                </button>
            </div>

            <!-- Agency Actions -->
            <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 mb-8">
                <h3 class="text-lg font-bold text-text-gray mb-4">Agency Actions</h3>
                <div class="space-y-3">
                    <button onclick="openClaimModal()" class="w-full bg-green-500 text-white px-4 py-3 rounded-custom hover:bg-green-600 font-medium transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Claim This Agency
                    </button>
                    <button onclick="openReportModal()" class="w-full bg-orange-500 text-white px-4 py-3 rounded-custom hover:bg-orange-600 font-medium transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Report Error
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Similar Agencies by Category -->
    @if($similarByCategory && $similarByCategory->count() > 0)
    <div class="mt-16 mb-12">
        <h2 class="text-3xl font-bold text-text-gray mb-8">Similar Agencies in {{ $agency->service_categories[0] ?? 'Same Category' }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($similarByCategory as $similar)
            <a href="/agency/{{ $similar->id }}/{{ Str::slug($similar->name) }}" class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary transition-all">
                <h3 class="text-xl font-semibold text-text-gray mb-2">{{ $similar->name }}</h3>
                <p class="text-primary mb-2 font-medium">{{ $similar->industry?->name }}</p>
                <p class="text-gray-500 text-sm mb-3">{{ $similar->location?->city }}, {{ $similar->location?->country }}</p>
                <p class="text-gray-600 text-sm">{{ Str::limit($similar->description, 100) }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Similar Agencies by Location -->
    @if($similarByLocation && $similarByLocation->count() > 0)
    <div class="mb-12">
        <h2 class="text-3xl font-bold text-text-gray mb-8">More Agencies in {{ $agency->location?->city }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($similarByLocation as $similar)
            <a href="/agency/{{ $similar->id }}/{{ Str::slug($similar->name) }}" class="bg-white rounded-custom shadow-sm border border-gray-100 p-6 hover:shadow-md hover:border-primary transition-all">
                <h3 class="text-xl font-semibold text-text-gray mb-2">{{ $similar->name }}</h3>
                <p class="text-primary mb-2 font-medium">{{ $similar->industry?->name }}</p>
                @if($similar->service_categories && count($similar->service_categories) > 0)
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach(array_slice($similar->service_categories, 0, 2) as $service)
                    <span class="bg-primary text-white px-2 py-1 rounded text-xs">{{ $service }}</span>
                    @endforeach
                </div>
                @endif
                <p class="text-gray-600 text-sm">{{ Str::limit($similar->description, 100) }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Bottom CTA -->
    <div class="bg-gradient-to-r from-primary to-blue-700 text-white rounded-custom p-12 mb-12 text-center">
        <h2 class="text-3xl font-bold mb-4">Interested in Working with {{ $agency->name }}?</h2>
        <p class="text-xl text-blue-50 mb-8">Get a free consultation and discuss your project requirements today</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button onclick="openContactModal()" class="bg-white text-primary px-10 py-4 rounded-custom hover:bg-gray-100 font-bold text-lg shadow-xl">
                Request Consultation
            </button>
            <a href="tel:+1234567890" class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-4 rounded-custom font-bold text-lg shadow-xl flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Call Us Now
            </a>
        </div>
    </div>
</div>
