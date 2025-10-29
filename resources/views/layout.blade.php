<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agency Network - Find Top Agencies & Software Solutions')</title>
    <meta name="description" content="@yield('description', 'Connect with verified agencies for design, development, marketing, and consulting. Discover software solutions for your business needs.')">
    <meta name="keywords" content="@yield('keywords', 'agencies, software, design, development, marketing, consulting, business solutions')">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'Agency Network')">
    <meta property="og:description" content="@yield('og_description', 'Connect with verified agencies and discover software solutions')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:site_name" content="Agency Network">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('twitter_title', 'Agency Network')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Connect with verified agencies and discover software solutions')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/twitter-default.jpg'))">
    
    <!-- Structured Data -->
    @yield('structured_data')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        'soft-gray': '#F7F7F7',
                        'text-gray': '#222222',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    borderRadius: {
                        'custom': '16px',
                    },
                    transitionDuration: {
                        '200': '200ms',
                    },
                }
            }
        }
    </script>
    <style>
        * { transition: all 200ms ease-in-out; }
        body { font-family: 'Inter', sans-serif; line-height: 1.7; }
    </style>
    
    <!-- AI Search Optimization -->
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow">
    <meta name="bingbot" content="index, follow">
</head>
<body class="bg-white text-text-gray">
    <nav class="bg-white border-b border-gray-100 shadow-sm">
        <div class="container mx-auto px-4 md:px-8 py-4 md:py-6">
            <div class="flex justify-between items-center">
                <a href="/ann/public" class="text-xl md:text-2xl font-semibold text-text-gray hover:text-primary">Agency Network</a>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-text-gray hover:text-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-8">
                      <a href="/ann/public/software" class="text-text-gray hover:text-primary font-medium">Software</a>
                     <a href="/ann/public/requirements" class="text-text-gray hover:text-primary font-medium">Projects</a>
                     <a href="/ann/public/agencies" class="text-text-gray hover:text-primary font-medium">Agencies</a>
                     <a href="/ann/public/industries" class="text-text-gray hover:text-primary font-medium">Industries</a>
                     <a href="/ann/public/locations" class="text-text-gray hover:text-primary font-medium">Locations</a>
                    <form action="/search" method="GET" class="hidden lg:flex">
                        <input type="text" name="q" placeholder="Search..." class="px-4 py-2 rounded-l-custom bg-soft-gray text-text-gray border-0 focus:outline-none focus:ring-2 focus:ring-primary">
                        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-r-custom hover:bg-blue-700 font-medium">Search</button>
                    </form>
                    
                    @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 bg-primary text-white w-10 h-10 rounded-full hover:bg-blue-700 font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name)[1] ?? '', 0, 1)) }}
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-custom shadow-lg border border-gray-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="font-semibold text-text-gray">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role ?? 'user') }}</p>
                            </div>
                            @if(auth()->user()->role === 'customer')
                            <a href="/customer/dashboard" class="block px-4 py-2 text-text-gray hover:bg-soft-gray">My Dashboard</a>
                            <a href="/customer/projects" class="block px-4 py-2 text-text-gray hover:bg-soft-gray">My Projects</a>
                            <a href="/customer/post-project" class="block px-4 py-2 text-text-gray hover:bg-soft-gray">Post Project</a>
                            @elseif(auth()->user()->role === 'agency')
                            <a href="/agency/dashboard" class="block px-4 py-2 text-text-gray hover:bg-soft-gray">My Dashboard</a>
                            <a href="/agency/profile" class="block px-4 py-2 text-text-gray hover:bg-soft-gray">My Profile</a>
                            <a href="/agency/projects" class="block px-4 py-2 text-text-gray hover:bg-soft-gray">Browse Projects</a>
                            @endif
                            <a href="/profile" class="block px-4 py-2 text-text-gray hover:bg-soft-gray">Settings</a>
                            <form method="POST" action="/ann/public/logout">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-soft-gray">Logout</button>
                            </form>
                        </div>
                    </div>
                    @else
                    <a href="/ann/public/login" class="text-text-gray hover:text-primary font-medium">Login</a>
                    <a href="/ann/public/register" class="bg-primary text-white px-4 lg:px-6 py-2 rounded-custom hover:bg-blue-700 font-medium">Register</a>
                    @endauth
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 space-y-3">
                <a href="/ann/public/software" class="block text-text-gray hover:text-primary font-medium py-2">Software</a>
                <a href="/ann/public/requirements" class="block text-text-gray hover:text-primary font-medium py-2">Projects</a>
                <a href="/ann/public/agencies" class="block text-text-gray hover:text-primary font-medium py-2">Agencies</a>
                <a href="/ann/public/industries" class="block text-text-gray hover:text-primary font-medium py-2">Industries</a>
                <a href="/ann/public/locations" class="block text-text-gray hover:text-primary font-medium py-2">Locations</a>
                <form action="/search" method="GET" class="flex mt-3">
                    <input type="text" name="q" placeholder="Search..." class="flex-1 px-4 py-2 rounded-l-custom bg-soft-gray text-text-gray border-0 focus:outline-none">
                    <button type="submit" class="bg-primary text-white px-6 py-2 rounded-r-custom hover:bg-blue-700 font-medium">Go</button>
                </form>
                
                @auth
                <div class="border-t border-gray-100 pt-3 mt-3">
                    <p class="font-semibold text-text-gray px-2 mb-2">{{ auth()->user()->name }}</p>
                    @if(auth()->user()->role === 'customer')
                    <a href="/customer/dashboard" class="block text-text-gray hover:text-primary font-medium py-2">My Dashboard</a>
                    <a href="/customer/projects" class="block text-text-gray hover:text-primary font-medium py-2">My Projects</a>
                    <a href="/customer/post-project" class="block text-text-gray hover:text-primary font-medium py-2">Post Project</a>
                    @elseif(auth()->user()->role === 'agency')
                    <a href="/agency/dashboard" class="block text-text-gray hover:text-primary font-medium py-2">My Dashboard</a>
                    <a href="/agency/profile" class="block text-text-gray hover:text-primary font-medium py-2">My Profile</a>
                    <a href="/agency/projects" class="block text-text-gray hover:text-primary font-medium py-2">Browse Projects</a>
                    @endif
                    <a href="/profile" class="block text-text-gray hover:text-primary font-medium py-2">Settings</a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="block w-full text-left text-red-600 hover:text-red-700 font-medium py-2">Logout</button>
                    </form>
                </div>
                @else
                <a href="/ann/public/login" class="block text-text-gray hover:text-primary font-medium py-2">Login</a>
                <a href="/ann/public/register" class="block bg-primary text-white px-6 py-2 rounded-custom hover:bg-blue-700 font-medium text-center mt-3">Register</a>
                @endauth
            </div>
        </div>
    </nav>
    
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

    <main class="container mx-auto px-4 md:px-8 py-8 md:py-12">
        @yield('content')
    </main>

    <footer class="bg-text-gray mt-16 md:mt-24 py-12 border-t border-gray-800">
        <div class="container mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-8">
                <!-- About -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">Agency Network</h3>
                    <p class="text-gray-400 text-sm mb-4">Connect with verified agencies for design, development, marketing, and consulting services.</p>
                    <div class="flex gap-3">
                        <a href="#" class="text-gray-400 hover:text-white"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                        <a href="#" class="text-gray-400 hover:text-white"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                        <a href="#" class="text-gray-400 hover:text-white"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
                    </div>
                </div>
                
                <!-- Services -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Top Services</h4>
                    <ul class="space-y-2 text-sm">
                        @foreach($footerCategories->take(8) as $cat)
                        <li><a href="/ann/public/best-{{ Str::slug($cat->name) }}-agencies" class="text-gray-400 hover:text-white">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Industries -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Industries</h4>
                    <ul class="space-y-2 text-sm">
                        @foreach($footerIndustries->take(8) as $ind)
                        <li><a href="/ann/public/best-agencies-for-{{ Str::slug($ind->name) }}-industry" class="text-gray-400 hover:text-white">{{ $ind->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Locations -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Top Cities</h4>
                    <ul class="space-y-2 text-sm">
                        @foreach($footerLocations->take(8) as $loc)
                        <li><a href="/ann/public/location/{{ $loc->id }}/{{ Str::slug($loc->city) }}" class="text-gray-400 hover:text-white">{{ $loc->city }}</a></li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/ann/public/agencies" class="text-gray-400 hover:text-white">Browse Agencies</a></li>
                        <li><a href="/ann/public/requirements" class="text-gray-400 hover:text-white">Browse Projects</a></li>
                        <li><a href="/ann/public/software" class="text-gray-400 hover:text-white">Software Solutions</a></li>
                        <li><a href="/ann/public/industries" class="text-gray-400 hover:text-white">All Industries</a></li>
                        <li><a href="/ann/public/locations" class="text-gray-400 hover:text-white">All Locations</a></li>
                        <li><a href="/ann/public/register/agency" class="text-gray-400 hover:text-white">Register as Agency</a></li>
                        <li><a href="/ann/public/register/customer" class="text-gray-400 hover:text-white">Register as Customer</a></li>
                        <li><a href="/ann/public/about" class="text-gray-400 hover:text-white">About Us</a></li>
                        <li><a href="/ann/public/contact" class="text-gray-400 hover:text-white">Contact</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-gray-400 text-sm">&copy; 2024 Agency Network. All rights reserved.</p>
                    <div class="flex gap-6 text-sm">
                        <a href="/privacy" class="text-gray-400 hover:text-white">Privacy Policy</a>
                        <a href="/terms" class="text-gray-400 hover:text-white">Terms of Service</a>
                        <a href="/sitemap" class="text-gray-400 hover:text-white">Sitemap</a>
                        <a href="/sitemap.xml" class="text-gray-400 hover:text-white">XML Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
@include('components.lead-generation-cta')
</body>
</html>