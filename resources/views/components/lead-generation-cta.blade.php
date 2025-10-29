<!-- Floating Action Buttons -->
<div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3">
    <!-- WhatsApp Button -->
    <a href="https://wa.me/1234567890?text=Hi, I'm interested in your services" target="_blank" class="bg-green-500 hover:bg-green-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>
    
    <!-- Web Chat Button -->
    <button onclick="openWebChat()" class="bg-primary hover:bg-blue-700 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
    </button>
    
    <!-- Call Now Button -->
    <a href="tel:+1234567890" class="bg-orange-500 hover:bg-orange-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
        </svg>
    </a>
    
    <!-- Contact Form Button -->
    <button onclick="openContactModal()" class="bg-purple-500 hover:bg-purple-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
    </button>
</div>

<!-- Quick Contact Form Modal -->
<div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-custom max-w-md w-full p-6 relative">
        <button onclick="closeContactModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        
        <h3 class="text-2xl font-bold text-text-gray mb-4">Get in Touch</h3>
        <p class="text-gray-600 mb-6">Fill out the form and we'll get back to you shortly</p>
        
        <form method="POST" action="/callback-request" class="space-y-3">
            @csrf
            <input type="text" name="name" required placeholder="Your Name *" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="email" name="email" required placeholder="Email Address *" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="tel" name="phone" required placeholder="Phone Number *" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="text" name="company_name" required placeholder="Company Name *" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="text" name="designation" required placeholder="Your Designation *" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <textarea name="requirement" required rows="3" placeholder="Tell us about your requirement *" class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
            <select name="good_time_to_call" required class="w-full px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Best Time to Call *</option>
                <option value="Morning (9 AM - 12 PM)">Morning (9 AM - 12 PM)</option>
                <option value="Afternoon (12 PM - 4 PM)">Afternoon (12 PM - 4 PM)</option>
                <option value="Evening (4 PM - 7 PM)">Evening (4 PM - 7 PM)</option>
                <option value="Anytime">Anytime</option>
            </select>
            <button type="submit" class="w-full bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-bold transition-all">
                Submit Request
            </button>
        </form>
    </div>
</div>

<!-- Web Chat Modal -->
<div id="webChatModal" class="fixed bottom-24 right-6 bg-white rounded-custom shadow-2xl w-96 h-[500px] z-50 hidden flex-col">
    <div class="bg-primary text-white p-4 rounded-t-custom flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-primary" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>
            <div>
                <div class="font-semibold">Support Team</div>
                <div class="text-xs opacity-90">Online</div>
            </div>
        </div>
        <button onclick="closeWebChat()" class="text-white hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    <div class="flex-1 p-4 overflow-y-auto bg-soft-gray">
        <div class="bg-white rounded-custom p-3 mb-3 max-w-[80%]">
            <p class="text-sm text-gray-700">Hi! How can we help you today?</p>
            <p class="text-xs text-gray-400 mt-1">Just now</p>
        </div>
    </div>
    <div class="p-4 border-t border-gray-200">
        <div class="flex gap-2">
            <input type="text" placeholder="Type your message..." class="flex-1 px-4 py-2 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary text-sm">
            <button class="bg-primary text-white px-4 py-2 rounded-custom hover:bg-blue-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
function openContactModal() {
    document.getElementById('contactModal').classList.remove('hidden');
    document.getElementById('contactModal').classList.add('flex');
}

function closeContactModal() {
    document.getElementById('contactModal').classList.add('hidden');
    document.getElementById('contactModal').classList.remove('flex');
}

function openWebChat() {
    document.getElementById('webChatModal').classList.remove('hidden');
    document.getElementById('webChatModal').classList.add('flex');
}

function closeWebChat() {
    document.getElementById('webChatModal').classList.add('hidden');
    document.getElementById('webChatModal').classList.remove('flex');
}

document.getElementById('contactModal').addEventListener('click', function(e) {
    if (e.target === this) closeContactModal();
});
</script>
