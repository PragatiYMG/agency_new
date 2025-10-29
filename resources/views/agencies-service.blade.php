@extends('layout')

@section('title', $serviceName . ' Agencies - Find Expert ' . $serviceName . ' Service Providers')

@section('content')
<div class="mb-12">
    <h1 class="text-4xl font-semibold text-text-gray mb-4">{{ $serviceName }} Agencies</h1>
    <p class="text-gray-600">Find expert agencies specializing in {{ strtolower($serviceName) }} services. {{ $agencies->total() }} agencies available.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($agencies as $agency)
    <div class="bg-white rounded-custom shadow-sm border border-gray-100 p-8 hover:shadow-md hover:border-primary">
        <h3 class="text-xl font-semibold text-text-gray mb-3">{{ $agency->name }}</h3>
        <p class="text-primary mb-2 font-medium">{{ $agency->industry?->name }}</p>
        <p class="text-gray-500 text-sm mb-3">{{ $agency->location?->city }}, {{ $agency->location?->country }}</p>
        
        @if($agency->service_categories && count($agency->service_categories) > 0)
        <div class="flex flex-wrap gap-1 mb-3">
            @foreach(array_slice($agency->service_categories, 0, 3) as $service)
            <span class="bg-primary text-white px-2 py-1 rounded text-xs">{{ $service }}</span>
            @endforeach
        </div>
        @endif
        
        @if($agency->tech_capabilities && count($agency->tech_capabilities) > 0)
        <div class="flex flex-wrap gap-1 mb-4">
            @foreach(array_slice($agency->tech_capabilities, 0, 3) as $tech)
            <span class="bg-soft-gray text-text-gray px-2 py-1 rounded text-xs">{{ $tech }}</span>
            @endforeach
        </div>
        @endif
        
        <p class="text-gray-600 mb-6 leading-relaxed">{{ Str::limit($agency->description, 100) }}</p>
        <a href="/ann/public/agency/{{ $agency->id }}" class="text-primary hover:text-blue-700 font-medium">View Details →</a>
    </div>
    @empty
    <p class="text-gray-500 col-span-3">No agencies found for {{ strtolower($serviceName) }} services.</p>
    @endforelse
</div>

<div class="mt-12">
    {{ $agencies->links() }}
</div>
@endsection
