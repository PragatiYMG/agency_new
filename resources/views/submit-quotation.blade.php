@extends('layout')

@section('title', 'Submit Quotation - ' . $requirement->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-custom shadow-lg p-8">
        <h1 class="text-3xl font-bold text-text-gray mb-6">Submit Quotation</h1>
        
        <!-- Project Details -->
        <div class="bg-soft-gray rounded-custom p-6 mb-8">
            <h2 class="text-xl font-semibold text-text-gray mb-4">Project Details</h2>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $requirement->title }}</h3>
            <div class="flex gap-4 text-sm text-gray-600 mb-3">
                <span>{{ $requirement->industry?->name }}</span>
                <span>•</span>
                <span>{{ $requirement->location?->city }}, {{ $requirement->location?->country }}</span>
                @if($requirement->budget)
                <span>•</span>
                <span>Budget: ${{ number_format($requirement->budget) }}</span>
                @endif
                @if($requirement->timeline)
                <span>•</span>
                <span>Timeline: {{ $requirement->timeline }}</span>
                @endif
            </div>
            <p class="text-gray-700">{{ $requirement->description }}</p>
        </div>
        
        <!-- Quotation Form -->
        <form method="POST" action="/requirement/{{ $requirement->id }}/submit-quotation">
            @csrf
            
            <div class="mb-6">
                <label class="block text-text-gray font-medium mb-2">Your Proposal <span class="text-red-500">*</span></label>
                <textarea name="proposal" rows="8" required 
                          class="w-full px-4 py-3 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary"
                          placeholder="Describe your approach, methodology, and why you're the best fit for this project..."></textarea>
                <p class="text-sm text-gray-500 mt-1">Provide detailed information about how you'll execute this project</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Estimated Budget (USD)</label>
                    <input type="number" name="estimated_budget" step="0.01" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary"
                           placeholder="10000">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Estimated Timeline</label>
                    <input type="text" name="estimated_timeline" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary"
                           placeholder="e.g., 3 months, 6 weeks">
                </div>
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="bg-primary text-white px-8 py-3 rounded-custom hover:bg-blue-700 font-semibold">
                    Submit Quotation
                </button>
                <a href="/ann/public/requirements" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-custom hover:bg-gray-300 font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
