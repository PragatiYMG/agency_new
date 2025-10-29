<!-- Claim Agency Modal -->
<div id="claimModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-custom max-w-md w-full p-6 relative">
        <button onclick="closeClaimModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        
        <h3 class="text-2xl font-bold text-text-gray mb-4">Claim This Agency</h3>
        <p class="text-gray-600 mb-6">Are you the owner or authorized representative of {{ $agency->name }}? Submit your claim below.</p>
        
        <form method="POST" action="/agency-claim" class="space-y-4">
            @csrf
            <input type="hidden" name="agency_id" value="{{ $agency->id }}">
            <input type="text" name="claimant_name" required placeholder="Your Full Name *" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="email" name="claimant_email" required placeholder="Business Email *" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="tel" name="claimant_phone" required placeholder="Phone Number *" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="text" name="claimant_position" required placeholder="Your Position *" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <textarea name="message" rows="3" placeholder="Additional Information (Optional)" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
            <button type="submit" class="w-full bg-green-500 text-white px-6 py-3 rounded-custom hover:bg-green-600 font-bold transition-all">
                Submit Claim
            </button>
        </form>
    </div>
</div>

<!-- Report Error Modal -->
<div id="reportModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-custom max-w-md w-full p-6 relative">
        <button onclick="closeReportModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        
        <h3 class="text-2xl font-bold text-text-gray mb-4">Report an Error</h3>
        <p class="text-gray-600 mb-6">Found incorrect or outdated information? Let us know.</p>
        
        <form method="POST" action="/agency-report" class="space-y-4">
            @csrf
            <input type="hidden" name="agency_id" value="{{ $agency->id }}">
            <input type="text" name="reporter_name" required placeholder="Your Name *" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <input type="email" name="reporter_email" required placeholder="Your Email *" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
            <select name="report_type" required class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Select Issue Type *</option>
                <option value="incorrect_info">Incorrect Information</option>
                <option value="outdated_info">Outdated Information</option>
                <option value="spam">Spam/Fake Listing</option>
                <option value="inappropriate">Inappropriate Content</option>
                <option value="other">Other</option>
            </select>
            <textarea name="description" required rows="4" placeholder="Describe the issue *" class="w-full px-4 py-3 rounded-custom bg-soft-gray border-0 text-text-gray focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
            <button type="submit" class="w-full bg-orange-500 text-white px-6 py-3 rounded-custom hover:bg-orange-600 font-bold transition-all">
                Submit Report
            </button>
        </form>
    </div>
</div>

<script>
function openClaimModal() {
    document.getElementById('claimModal').classList.remove('hidden');
    document.getElementById('claimModal').classList.add('flex');
}

function closeClaimModal() {
    document.getElementById('claimModal').classList.add('hidden');
    document.getElementById('claimModal').classList.remove('flex');
}

function openReportModal() {
    document.getElementById('reportModal').classList.remove('hidden');
    document.getElementById('reportModal').classList.add('flex');
}

function closeReportModal() {
    document.getElementById('reportModal').classList.add('hidden');
    document.getElementById('reportModal').classList.remove('flex');
}

document.getElementById('claimModal').addEventListener('click', function(e) {
    if (e.target === this) closeClaimModal();
});

document.getElementById('reportModal').addEventListener('click', function(e) {
    if (e.target === this) closeReportModal();
});

// Track button clicks
function trackButtonClick(buttonName, buttonType) {
    fetch('/track-button-click', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            button_name: buttonName,
            button_type: buttonType,
            page_url: window.location.href,
            entity_id: {{ $agency->id }}
        })
    });
}

// Add click tracking to all CTA buttons
document.querySelectorAll('button, a').forEach(el => {
    el.addEventListener('click', function() {
        const text = this.textContent.trim();
        if (text.includes('Call') || text.includes('WhatsApp') || text.includes('Consultation') || text.includes('Quote')) {
            trackButtonClick(text, 'cta');
        }
    });
});
</script>
