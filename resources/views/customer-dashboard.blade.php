@extends('layout')

@section('title', 'Customer Dashboard - Agency Network')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-text-gray mb-6">Welcome, {{ Auth::user()->name }}</h1>
    
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-custom shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-text-gray">My Projects</h3>
                <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold text-primary mb-2">{{ $projectsCount }}</p>
            <a href="/customer/projects" class="text-primary hover:underline text-sm">View all projects →</a>
        </div>
        
        <div class="bg-white rounded-custom shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-text-gray">Proposals</h3>
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold text-green-500 mb-2">{{ $proposalsCount }}</p>
            <p class="text-gray-600 text-sm">Received from agencies</p>
        </div>
        
        <div class="bg-white rounded-custom shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-text-gray">Saved Agencies</h3>
                <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                </svg>
            </div>
            <p class="text-3xl font-bold text-orange-500 mb-2">0</p>
            <a href="/ann/public/agencies" class="text-primary hover:underline text-sm">Browse agencies →</a>
        </div>
    </div>
    
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-custom shadow-lg p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="/customer/post-project" class="block bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-semibold text-center">
                    Post New Project
                </a>
                <a href="/ann/public/agencies" class="block bg-soft-gray text-text-gray px-6 py-3 rounded-custom hover:bg-gray-300 font-semibold text-center">
                    Browse Agencies
                </a>
                <a href="/ann/public/software" class="block bg-soft-gray text-text-gray px-6 py-3 rounded-custom hover:bg-gray-300 font-semibold text-center">
                    Explore Software
                </a>
            </div>
        </div>
        
        <div class="bg-white rounded-custom shadow-lg p-6">
            <h2 class="text-xl font-bold text-text-gray mb-4">Recent Activity</h2>
            @if($recentProjects->count() > 0)
                <div class="space-y-3">
                    @foreach($recentProjects as $project)
                    <div class="border-l-4 border-primary pl-4 py-2">
                        <p class="font-semibold text-text-gray">{{ $project->title }}</p>
                        <p class="text-sm text-gray-600">Posted {{ $project->created_at->diffForHumans() }}</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No recent activity. Start by posting your first project!</p>
            @endif
        </div>
    </div>
</div>
@endsection
