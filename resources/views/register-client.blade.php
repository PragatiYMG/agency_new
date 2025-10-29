@extends('layout')

@section('title', 'Client Registration - Agency Network')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-custom shadow-lg p-8">
        <h1 class="text-3xl font-bold text-text-gray mb-2">Register as Client</h1>
        <p class="text-gray-600 mb-6">Find the perfect agency or software solution for your business</p>
        
        <form method="POST" action="/ann/public/register/client">
            @csrf
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Full Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Email *</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Phone *</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Company Name *</label>
                    <input type="text" name="company_name" required class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-text-gray font-medium mb-2">Industry</label>
                <select name="industry_id" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Select Industry</option>
                    @foreach(\App\Models\Industry::orderBy('name')->get() as $industry)
                    <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-text-gray font-medium mb-2">Password *</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                
                <div>
                    <label class="block text-text-gray font-medium mb-2">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-custom focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="terms" required class="mt-1">
                    <span class="text-sm text-gray-700">I agree to the Terms of Service and Privacy Policy</span>
                </label>
            </div>
            
            <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-custom hover:bg-green-600 font-semibold">
                Create Client Account
            </button>
        </form>
        
        <p class="text-center text-gray-600 mt-6">
            Already have an account? <a href="/login" class="text-primary hover:underline font-medium">Login</a>
        </p>

        <p class="text-center text-gray-600 mt-4">
            Looking to register as an agency? <a href="/register/agency" class="text-primary hover:underline font-medium">Register as Agency</a>
        </p>
    </div>
</div>
@endsection
