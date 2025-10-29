@extends('layout')

@section('title', 'Request a Callback - Get Free Consultation')

@section('description', 'Request a free callback from our experts. Tell us about your business needs and we\'ll connect you with the perfect agencies and software solutions.')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-text-gray mb-4">Request a Free Callback</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Tell us about your business needs and our experts will call you back to connect you with the perfect agencies and software solutions — completely free!</p>
        </div>

        <!-- Main Form -->
        <div class="bg-white rounded-custom shadow-lg border border-gray-100 p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Form -->
                <div>
                    <h2 class="text-2xl font-semibold text-text-gray mb-6">Get Your Free Consultation</h2>

                    <form method="POST" action="/ann/public/callback-request" class="space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-text-gray mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="Enter your full name">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-text-gray mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="your.email@company.com">
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-text-gray mb-2">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required
                                   class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="+1 (555) 123-4567">
                        </div>

                        <div>
                            <label for="company_name" class="block text-sm font-medium text-text-gray mb-2">Company Name *</label>
                            <input type="text" id="company_name" name="company_name" required
                                   class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="Your Company Name">
                        </div>

                        <div>
                            <label for="designation" class="block text-sm font-medium text-text-gray mb-2">Your Designation *</label>
                            <input type="text" id="designation" name="designation" required
                                   class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="CEO, CTO, Manager, etc.">
                        </div>

                        <div>
                            <label for="requirement" class="block text-sm font-medium text-text-gray mb-2">Tell Us About Your Requirements *</label>
                            <textarea id="requirement" name="requirement" required rows="4"
                                      class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"
                                      placeholder="Describe your project needs, budget, timeline, and any specific requirements..."></textarea>
                        </div>

                        <div>
                            <label for="good_time_to_call" class="block text-sm font-medium text-text-gray mb-2">Best Time to Call *</label>
                            <select id="good_time_to_call" name="good_time_to_call" required
                                    class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="">Select preferred time</option>
                                <option value="Morning (9 AM - 12 PM)">Morning (9 AM - 12 PM)</option>
                                <option value="Afternoon (12 PM - 4 PM)">Afternoon (12 PM - 4 PM)</option>
                                <option value="Evening (4 PM - 7 PM)">Evening (4 PM - 7 PM)</option>
                                <option value="Anytime">Anytime</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-primary text-white px-8 py-4 rounded-custom hover:bg-blue-700 font-semibold text-lg transition-all shadow-lg hover:shadow-xl">
                            Request Free Callback →
                        </button>

                        <p class="text-sm text-gray-500 text-center mt-4">
                            We'll contact you via Email, SMS, or WhatsApp. No spam, no sales pressure.
                        </p>
                    </form>
                </div>

                <!-- Benefits -->
                <div class="space-y-6">
                    <div>
                        <h3 class="text-xl font-semibold text-text-gray mb-4">Why Choose Our Free Consultation?</h3>

                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-primary flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-text-gray">Expert Matching</h4>
                                    <p class="text-sm text-gray-600">Get connected with agencies that perfectly match your needs and budget.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-primary flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-text-gray">Save Time & Money</h4>
                                    <p class="text-sm text-gray-600">Avoid costly mistakes by getting expert advice before hiring.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-primary flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-text-gray">100% Free</h4>
                                    <p class="text-sm text-gray-600">No hidden fees, no obligations, completely free consultation.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-primary flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-text-gray">Quick Response</h4>
                                    <p class="text-sm text-gray-600">Get a response within 24 hours and schedule a call at your convenience.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-soft-gray rounded-custom p-6">
                        <h4 class="font-semibold text-text-gray mb-3">Need Immediate Help?</h4>
                        <div class="space-y-2">
                            <a href="tel:+1234567890" class="flex items-center gap-2 text-primary hover:text-blue-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                Call Us: +1 (234) 567-8900
                            </a>
                            <a href="https://wa.me/1234567890" target="_blank" class="flex items-center gap-2 text-green-600 hover:text-green-700">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                WhatsApp: +1 (234) 567-8900
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="text-center mt-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary mb-2">500+</div>
                    <div class="text-gray-600">Verified Agencies</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary mb-2">1,200+</div>
                    <div class="text-gray-600">Successful Matches</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary mb-2">98%</div>
                    <div class="text-gray-600">Client Satisfaction</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary mb-2">$0</div>
                    <div class="text-gray-600">Consultation Fee</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection