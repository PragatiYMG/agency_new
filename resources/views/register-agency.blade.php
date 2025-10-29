@extends('layout')

@section('title', 'Agency Registration - Agency Network')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-custom shadow-lg p-8">
        <h1 class="text-3xl font-bold text-text-gray mb-2">Register Your Agency</h1>
        <p class="text-gray-600 mb-6">Complete the registration in 3 simple steps</p>
        
        <!-- Progress Indicator -->
        <div class="flex items-center justify-center mb-8">
            <div class="flex items-center">
                <div id="step-indicator-1" class="flex items-center justify-center w-10 h-10 rounded-full bg-primary text-white font-bold">1</div>
                <div class="w-20 h-1 bg-gray-300" id="line-1"></div>
                <div id="step-indicator-2" class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-300 text-gray-600 font-bold">2</div>
                <div class="w-20 h-1 bg-gray-300" id="line-2"></div>
                <div id="step-indicator-3" class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-300 text-gray-600 font-bold">3</div>
            </div>
        </div>
        <div class="text-center mb-6">
            <p id="step-title" class="text-lg font-semibold text-text-gray">Step 1: Basic Information</p>
        </div>
        

        
        <!-- Stage 1: Basic Information -->
        <form method="POST" action="/register/agency/step1" id="agency-form-step1" style="display: block;">
            @csrf
            
            <h2 class="text-2xl font-bold text-text-gray mb-4">Basic Information</h2>
                

            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">Agency/Brand Name *</label>
                <input type="text" name="agency_name" required placeholder="Public facing business name" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                <p class="text-xs text-gray-500 mt-1">This is how your agency will appear to clients</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Contact Person Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Designation *</label>
                    <input type="text" name="designation" required placeholder="CEO, Founder, Manager" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Email *</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Phone *</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">Website</label>
                <input type="url" name="website" placeholder="https://" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">Service Categories *</label>
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary text-left bg-white flex justify-between items-center">
                        <span id="selected-categories-text" class="text-gray-500">Select service categories</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-custom shadow-lg max-h-60 overflow-y-auto">
                        @foreach(\App\Models\Category::orderBy('name')->get() as $category)
                        <label class="flex items-center px-4 py-2 hover:bg-soft-gray cursor-pointer">
                            <input type="checkbox" name="service_categories[]" value="{{ $category->name }}" class="mr-2 category-checkbox">
                            <span>{{ $category->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">Clients Served in Industries *</label>
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary text-left bg-white flex justify-between items-center">
                        <span id="selected-industries-text" class="text-gray-500">Select industries</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-custom shadow-lg max-h-60 overflow-y-auto">
                        @foreach(\App\Models\Industry::orderBy('name')->get() as $industry)
                        <label class="flex items-center px-4 py-2 hover:bg-soft-gray cursor-pointer">
                            <input type="checkbox" name="industry_ids[]" value="{{ $industry->id }}" class="mr-2 industry-checkbox">
                            <span>{{ $industry->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <input type="hidden" name="industry_id" id="primary_industry_id">
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div style="display:none;">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Country *</label>
                    <select name="country" id="country" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Select Country</option>
                        @foreach(\App\Models\Location::select('country')->distinct()->orderBy('country')->get() as $loc)
                        <option value="{{ $loc->country }}">{{ $loc->country }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">City *</label>
                <select name="location_id" id="city" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Select country first</option>
                </select>
            </div>
            
            <div id="custom-city-field" class="mb-4 hidden">
                <label class="block text-text-gray font-medium mb-2">Enter Your City *</label>
                <input type="text" name="custom_city" id="custom_city" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Company Size</label>
                    <select name="company_size" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Select Size</option>
                        <option value="1-10">1-10 employees</option>
                        <option value="11-50">11-50 employees</option>
                        <option value="51-200">51-200 employees</option>
                        <option value="201-500">201-500 employees</option>
                        <option value="500+">500+ employees</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Founded Year</label>
                    <input type="number" name="founded_year" min="1900" max="{{ date('Y') }}" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Password *</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="terms" required class="mt-1">
                    <span class="text-sm text-gray-700">I agree to the Terms of Service and Privacy Policy</span>
                </label>
            </div>
            
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-custom hover:bg-blue-700 font-semibold">
                Continue to Step 2
            </button>
        </form>
        
        <!-- Stage 2: Plan Selection -->
        <form method="POST" action="/register/agency/step2" id="agency-form-step2" style="display: none;">
            @csrf
            <input type="hidden" name="temp_agency_id" id="temp_agency_id" value="">
            
            <h2 class="text-2xl font-bold text-text-gray mb-4">Choose Your Plan</h2>
            
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                @php
                    try {
                        $plansStep2 = \App\Models\SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
                    } catch (\Exception $e) {
                        $plansStep2 = collect();
                    }
                @endphp
                @foreach($plansStep2 as $plan)
                <div class="border-2 rounded-custom p-6 {{ $plan->slug === 'gold' ? 'border-yellow-500 bg-yellow-50' : ($plan->slug === 'silver' ? 'border-gray-400 bg-gray-50' : 'border-gray-300') }}">
                    <div class="text-center mb-4">
                        <h3 class="text-2xl font-bold text-text-gray mb-2">{{ $plan->name }}</h3>
                        <div class="text-4xl font-bold text-primary mb-1">
                            @if($plan->price == 0)
                            Free
                            @else
                            ${{ number_format($plan->price, 0) }}
                            @endif
                        </div>
                        <p class="text-sm text-gray-600">per {{ $plan->billing_cycle === 'yearly' ? 'year' : 'month' }}</p>
                    </div>
                    
                    <ul class="space-y-2 mb-6 text-sm">
                        @if($plan->profile_views_limit > 0)
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>{{ number_format($plan->profile_views_limit) }} profile views/month</span>
                        </li>
                        @else
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Unlimited profile views</span>
                        </li>
                        @endif
                        
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>{{ $plan->projects_limit > 0 ? $plan->projects_limit . ' project bids/month' : 'Unlimited project bids' }}</span>
                        </li>
                        
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>{{ $plan->portfolio_items_limit }} portfolio items</span>
                        </li>
                        
                        @if($plan->featured_listing)
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Featured listing</span>
                        </li>
                        @endif
                        
                        @if($plan->verified_badge)
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Verified badge</span>
                        </li>
                        @endif
                        
                        @if($plan->analytics_access)
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Advanced analytics</span>
                        </li>
                        @endif
                        
                        @if($plan->priority_support)
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Priority support</span>
                        </li>
                        @endif
                    </ul>
                    
                    <input type="radio" name="plan_id" value="{{ $plan->id }}" id="plan_step2_{{ $plan->id }}" class="hidden peer" {{ $plan->slug === 'free' ? 'checked' : '' }}>
                    <label for="plan_step2_{{ $plan->id }}" class="block w-full text-center py-2 rounded-custom border-2 cursor-pointer peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary hover:border-primary">
                        Select {{ $plan->name }}
                    </label>
                </div>
                @endforeach
            </div>
            
            <div class="flex gap-4">
                <button type="button" onclick="showStep1()" class="flex-1 bg-gray-300 text-text-gray py-3 rounded-custom hover:bg-gray-400 font-semibold">
                    Back
                </button>
                <button type="submit" class="flex-1 bg-primary text-white py-3 rounded-custom hover:bg-blue-700 font-semibold">
                    Continue to Step 3
                </button>
            </div>
        </form>
        
        <!-- Stage 3: KYC Details -->
        <form method="POST" action="/register/agency/step3" id="agency-form-step3" style="display: none;">
            @csrf
            <input type="hidden" name="temp_agency_id" id="temp_agency_id_step3" value="">
            
            <h2 class="text-2xl font-bold text-text-gray mb-4">Company KYC Details</h2>
            
            <div class="bg-blue-50 border border-blue-200 rounded-custom p-4 mb-6">
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-text-gray font-medium mb-2">Registered Company Name *</label>
                        <input type="text" name="registered_name" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    
                    <div>
                        <label class="block text-text-gray font-medium mb-2">Entity Type *</label>
                        <select name="entity_type" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Select Entity Type</option>
                            <option value="Sole Proprietorship">Sole Proprietorship</option>
                            <option value="Partnership">Partnership</option>
                            <option value="LLP">Limited Liability Partnership (LLP)</option>
                            <option value="Private Limited">Private Limited Company</option>
                            <option value="Public Limited">Public Limited Company</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-text-gray font-medium mb-2">GST Number</label>
                        <input type="text" name="gst_number" placeholder="22AAAAA0000A1Z5" maxlength="15" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    
                    <div>
                        <label class="block text-text-gray font-medium mb-2">PAN Number</label>
                        <input type="text" name="pan_number" placeholder="AAAAA0000A" maxlength="10" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-text-gray font-medium mb-2">Company Registration Number (CIN/LLPIN)</label>
                        <input type="text" name="registration_number" placeholder="U74999MH2020PTC123456" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    
                    <div>
                        <label class="block text-text-gray font-medium mb-2">Date of Incorporation</label>
                        <input type="date" name="incorporation_date" max="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-text-gray font-medium mb-2">Registered Address *</label>
                    <textarea name="registered_address" rows="2" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                </div>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-text-gray font-medium mb-2">Authorized Signatory Name *</label>
                        <input type="text" name="signatory_name" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    
                    <div>
                        <label class="block text-text-gray font-medium mb-2">Signatory Designation *</label>
                        <input type="text" name="signatory_designation" placeholder="Director, Partner, Proprietor" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>
            </div>
            
            <div class="flex gap-4">
                <button type="button" onclick="showStep2()" class="flex-1 bg-gray-300 text-text-gray py-3 rounded-custom hover:bg-gray-400 font-semibold">
                    Back
                </button>
                <button type="submit" class="flex-1 bg-primary text-white py-3 rounded-custom hover:bg-blue-700 font-semibold">
                    Complete Registration
                </button>
            </div>
        </form>
        
        <p class="text-center text-gray-600 mt-6">
            Already have an account? <a href="/login" class="text-primary hover:underline font-medium">Login</a>
        </p>
    </div>
</div>

<script>
document.querySelectorAll('input[name="plan_id"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('selected_plan_id').value = this.value;
    });
});

function showStep1() {
    document.getElementById('agency-form-step1').style.display = 'block';
    document.getElementById('agency-form-step2').style.display = 'none';
    document.getElementById('agency-form-step3').style.display = 'none';
    updateProgress(1);
    window.scrollTo(0, 0);
}

function showStep2(agencyId) {
    document.getElementById('agency-form-step1').style.display = 'none';
    document.getElementById('agency-form-step2').style.display = 'block';
    document.getElementById('agency-form-step3').style.display = 'none';
    if (agencyId) {
        document.getElementById('temp_agency_id').value = agencyId;
        document.getElementById('temp_agency_id_step3').value = agencyId;
    }
    updateProgress(2);
    window.scrollTo(0, 0);
}

function showStep3() {
    document.getElementById('agency-form-step1').style.display = 'none';
    document.getElementById('agency-form-step2').style.display = 'none';
    document.getElementById('agency-form-step3').style.display = 'block';
    updateProgress(3);
    window.scrollTo(0, 0);
}

function updateProgress(step) {
    const steps = [1, 2, 3];
    const titles = ['Step 1: Basic Information', 'Step 2: Choose Your Plan', 'Step 3: Company KYC'];
    
    steps.forEach(s => {
        const indicator = document.getElementById('step-indicator-' + s);
        if (s < step) {
            indicator.className = 'flex items-center justify-center w-10 h-10 rounded-full bg-green-500 text-white font-bold';
        } else if (s === step) {
            indicator.className = 'flex items-center justify-center w-10 h-10 rounded-full bg-primary text-white font-bold';
        } else {
            indicator.className = 'flex items-center justify-center w-10 h-10 rounded-full bg-gray-300 text-gray-600 font-bold';
        }
        
        if (s < 3) {
            const line = document.getElementById('line-' + s);
            line.className = s < step ? 'w-20 h-1 bg-green-500' : 'w-20 h-1 bg-gray-300';
        }
    });
    
    document.getElementById('step-title').textContent = titles[step - 1];
}

// Handle step 1 form submission
document.getElementById('agency-form-step1').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/register/agency/step1', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.text())
    .then(text => {
        console.log('Server response:', text);
        try {
            const data = JSON.parse(text);
            if (data.success) {
                showStep2(data.agency_id);
            } else {
                alert(data.message || 'Error submitting form');
            }
        } catch (e) {
            console.error('Response is not JSON:', text);
            alert('Server error. Check console for details.');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        alert('Network error: ' + error.message);
    });
});

// Handle step 2 form submission
document.getElementById('agency-form-step2').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/register/agency/step2', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showStep3();
        } else {
            alert(data.message || 'Error submitting form');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
});

// Category selection
document.querySelectorAll('.category-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const selected = Array.from(document.querySelectorAll('.category-checkbox:checked')).map(cb => cb.value);
        const text = selected.length > 0 ? selected.join(', ') : 'Select service categories';
        document.getElementById('selected-categories-text').textContent = text;
        document.getElementById('selected-categories-text').classList.toggle('text-gray-500', selected.length === 0);
        document.getElementById('selected-categories-text').classList.toggle('text-text-gray', selected.length > 0);
    });
});

// Industry selection
document.querySelectorAll('.industry-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const selected = Array.from(document.querySelectorAll('.industry-checkbox:checked'));
        const selectedIds = selected.map(cb => cb.value);
        const selectedNames = selected.map(cb => cb.parentElement.textContent.trim());
        const text = selectedNames.length > 0 ? selectedNames.join(', ') : 'Select industries';
        document.getElementById('selected-industries-text').textContent = text;
        document.getElementById('selected-industries-text').classList.toggle('text-gray-500', selectedNames.length === 0);
        document.getElementById('selected-industries-text').classList.toggle('text-text-gray', selectedNames.length > 0);
        document.getElementById('primary_industry_id').value = selectedIds.length > 0 ? selectedIds[0] : '';
    });
});

// Country/City selection
const locations = @json(\App\Models\Location::select('id', 'city', 'country')->orderBy('city')->get());

document.getElementById('country').addEventListener('change', function() {
    const country = this.value;
    const citySelect = document.getElementById('city');
    citySelect.innerHTML = '<option value="">Select City</option>';
    
    if (country) {
        const cities = locations.filter(loc => loc.country === country);
        cities.forEach(city => {
            const option = document.createElement('option');
            option.value = city.id;
            option.textContent = city.city;
            citySelect.appendChild(option);
        });
        
        const notInList = document.createElement('option');
        notInList.value = 'custom';
        notInList.textContent = 'My city is not in the list';
        citySelect.appendChild(notInList);
    }
});

document.getElementById('city').addEventListener('change', function() {
    const customField = document.getElementById('custom-city-field');
    const customInput = document.getElementById('custom_city');
    
    if (this.value === 'custom') {
        customField.classList.remove('hidden');
        customInput.required = true;
        this.required = false;
    } else {
        customField.classList.add('hidden');
        customInput.required = false;
        customInput.value = '';
        this.required = true;
    }
});
</script>
@endsection
