@extends('layout')

@section('title', 'My Projects - Agency Network')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-text-gray">My Projects</h1>
        <a href="/customer/post-project" class="bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-semibold">
            Post New Project
        </a>
    </div>
    
    @if($projects->count() > 0)
        <div class="space-y-4">
            @foreach($projects as $project)
            <div class="bg-white rounded-custom shadow-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-text-gray mb-2">{{ $project->title }}</h2>
                        <div class="flex gap-4 text-sm text-gray-600">
                            <span>Posted {{ $project->created_at->diffForHumans() }}</span>
                            <span>•</span>
                            <span class="capitalize">Status: {{ $project->status }}</span>
                        </div>
                    </div>
                    <span class="px-4 py-2 rounded-custom text-sm font-semibold
                        {{ $project->status === 'open' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $project->status === 'closed' ? 'bg-gray-100 text-gray-700' : '' }}
                        {{ $project->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : '' }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>
                
                <p class="text-gray-700 mb-4">{{ Str::limit($project->description, 200) }}</p>
                
                <div class="flex gap-4 text-sm text-gray-600 mb-4">
                    @if($project->budget)
                    <span>Budget: ${{ number_format($project->budget) }}</span>
                    @endif
                    @if($project->timeline)
                    <span>Timeline: {{ $project->timeline }}</span>
                    @endif
                </div>
                
                <div class="flex gap-3">
                    <a href="/requirement/{{ $project->id }}" class="text-primary hover:underline font-medium">View Details</a>
                    <span class="text-gray-300">|</span>
                    <a href="/customer/project/{{ $project->id }}/edit" class="text-primary hover:underline font-medium">Edit</a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @else
        <div class="bg-white rounded-custom shadow-lg p-12 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-xl font-bold text-text-gray mb-2">No Projects Yet</h3>
            <p class="text-gray-600 mb-6">Start by posting your first project requirement</p>
            <a href="/customer/post-project" class="inline-block bg-primary text-white px-8 py-3 rounded-custom hover:bg-blue-700 font-semibold">
                Post Your First Project
            </a>
        </div>
    @endif
</div>
@endsection
