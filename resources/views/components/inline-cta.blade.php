<div class="bg-gradient-to-r from-primary to-blue-700 text-white rounded-custom p-8 my-12">
    <div class="max-w-4xl mx-auto text-center">
        <h3 class="text-2xl md:text-3xl font-bold mb-3">{{ $title ?? 'Need Help Finding the Right Partner?' }}</h3>
        <p class="text-lg mb-6 opacity-90">{{ $description ?? 'Get free expert consultation and connect with verified agencies that match your requirements' }}</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <button onclick="openContactModal()" class="bg-white text-primary px-8 py-3 rounded-custom hover:bg-gray-100 font-bold shadow-lg">
                Get Free Consultation
            </button>
            <a href="tel:+1234567890" class="bg-orange-500 text-white px-8 py-3 rounded-custom hover:bg-orange-600 font-bold flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                Call Us Now
            </a>
        </div>
        <p class="text-sm mt-4 opacity-75">✓ 100% Free ✓ No Obligation ✓ Expert Guidance</p>
    </div>
</div>
