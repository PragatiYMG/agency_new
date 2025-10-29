@extends('layout')

@section('title', 'Post New Project - Agency Network')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold text-text-gray mb-6">Post New Project</h1>
    
    <form method="POST" action="/customer/post-project" class="bg-white rounded-custom shadow-lg p-8">
        @csrf
        
        <div class="mb-4">
            <label class="block text-text-gray font-medium mb-2">Project Title *</label>
            <input type="text" name="title" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        
        <div class="mb-4">
            <label class="block text-text-gray font-medium mb-2">Description *</label>
            <textarea name="description" rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
        </div>
        
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-text-gray font-medium mb-2">Budget</label>
                <input type="number" name="budget" placeholder="USD" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            
            <div>
                <label class="block text-text-gray font-medium mb-2">Timeline</label>
                <input type="text" name="timeline" placeholder="e.g., 2-3 months" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-text-gray font-medium mb-2">Industry</label>
                <select name="industry_id" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Select Industry</option>
                    @foreach(\App\Models\Industry::orderBy('name')->get() as $industry)
                    <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-text-gray font-medium mb-2">Location</label>
                <select name="location_id" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Select Location</option>
                    @foreach(\App\Models\Location::orderBy('city')->get() as $location)
                    <option value="{{ $location->id }}">{{ $location->city }}, {{ $location->country }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="flex gap-4">
            <a href="/customer/projects" class="flex-1 bg-gray-300 text-text-gray py-3 rounded-custom hover:bg-gray-400 font-semibold text-center">
                Cancel
            </a>
            <button type="submit" class="flex-1 bg-primary text-white py-3 rounded-custom hover:bg-blue-700 font-semibold">
                Post Project
            </button>
        </div>
    </form>
</div>
@endsection
