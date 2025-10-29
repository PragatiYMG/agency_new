@extends('layout')

@section('title', $agency->name . ' - ' . $agency->industry?->name . ' Agency in ' . $agency->location?->city)
@section('description', Str::limit($agency->description, 155))
@section('keywords', implode(', ', array_merge($agency->service_categories ?? [], $agency->tech_capabilities ?? [], [$agency->industry?->name, $agency->location?->city])))

@section('og_type', 'business.business')
@section('og_title', $agency->name . ' - ' . $agency->industry?->name . ' Agency')
@section('og_description', Str::limit($agency->description, 200))

@section('structured_data')
@php
$structuredData = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $agency->name,
    'description' => $agency->description,
    'url' => url()->current(),
    'priceRange' => '$$',
    'serviceType' => $agency->service_categories ?? []
];

if ($agency->location) {
    $structuredData['address'] = [
        '@type' => 'PostalAddress',
        'addressLocality' => $agency->location->city,
        'addressCountry' => $agency->location->country
    ];
}

if ($agency->founded_year) {
    $structuredData['foundingDate'] = $agency->founded_year;
}

if ($agency->reviews && $agency->reviews->count() > 0) {
    $structuredData['aggregateRating'] = [
        '@type' => 'AggregateRating',
        'ratingValue' => $agency->reviews->avg('rating'),
        'reviewCount' => $agency->reviews->count()
    ];
}
@endphp
<script type="application/ld+json">
{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
@include('agency-detail')
@include('agency-detail-modals')
@endsection
