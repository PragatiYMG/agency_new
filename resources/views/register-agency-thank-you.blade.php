@extends('layout')

@section('title', 'Registration Successful - Agency Network')

@section('content')
<div class="max-w-3xl mx-auto text-center">
    <div class="bg-white rounded-custom shadow-lg p-12">
        <div class="mb-6">
            <svg class="w-24 h-24 text-green-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        
        <h1 class="text-4xl font-bold text-text-gray mb-4">Application Received!</h1>
        
        <p class="text-xl text-gray-700 mb-6">
            Thank you for registering with Agency Network
        </p>
        
        <div class="bg-blue-50 border border-blue-200 rounded-custom p-6 mb-8 text-left">
            <h2 class="font-semibold text-text-gray mb-3 text-lg">What happens next?</h2>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><strong>Verification:</strong> Our team will review your application and verify your company details</span>
                </li>
                <li class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><strong>Contact:</strong> We will reach out to you within the next <strong>48 hours</strong></span>
                </li>
                <li class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><strong>Activation:</strong> Once approved, your account will be activated and you can start showcasing your services</span>
                </li>
                <li class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><strong>Email Confirmation:</strong> Check your inbox for a confirmation email with next steps</span>
                </li>
            </ul>
        </div>
        
        <div class="bg-soft-gray rounded-custom p-6 mb-8">
            <p class="text-gray-700 mb-2">
                <strong>Need immediate assistance?</strong>
            </p>
            <p class="text-gray-600">
                Contact us at <a href="mailto:support@agencynetwork.com" class="text-primary hover:underline">support@agencynetwork.com</a>
            </p>
        </div>
        
        <div class="flex gap-4 justify-center">
            <a href="/" class="bg-primary text-white px-8 py-3 rounded-custom hover:bg-blue-700 font-semibold">
                Back to Home
            </a>
            <a href="/ann/public/agencies" class="bg-gray-300 text-text-gray px-8 py-3 rounded-custom hover:bg-gray-400 font-semibold">
                Browse Agencies
            </a>
        </div>
    </div>
</div>
@endsection
