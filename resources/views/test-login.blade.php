<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login - Quick Access</title>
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
                    borderRadius: {
                        'custom': '16px',
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-soft-gray min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-custom shadow-lg p-8 mb-8">
            <h1 class="text-3xl font-bold text-text-gray mb-2">Test Login Page</h1>
            <p class="text-gray-600 mb-6">Click on any user type below to instantly login</p>
            
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-custom mb-6">
                {{ session('success') }}
            </div>
            @endif
            
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-custom mb-6">
                {{ session('error') }}
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Admin User -->
            <div class="bg-white rounded-custom shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 bg-red-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                        AD
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-text-gray">Admin User</h3>
                        <p class="text-sm text-gray-500">Full system access</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm"><strong>Email:</strong> admin@agencynetwork.org</p>
                    <p class="text-sm"><strong>Password:</strong> admin123</p>
                    <p class="text-sm"><strong>Access:</strong> Admin Panel, All Features</p>
                </div>
                <form method="POST" action="/test-login">
                    @csrf
                    <input type="hidden" name="email" value="admin@agencynetwork.org">
                    <button type="submit" class="w-full bg-red-500 text-white px-6 py-3 rounded-custom hover:bg-red-600 font-bold">
                        Login as Admin
                    </button>
                </form>
            </div>

            <!-- Data Manager -->
            <div class="bg-white rounded-custom shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 bg-purple-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                        DM
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-text-gray">Data Manager</h3>
                        <p class="text-sm text-gray-500">Content management</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm"><strong>Email:</strong> manager@agencynetwork.org</p>
                    <p class="text-sm"><strong>Password:</strong> manager123</p>
                    <p class="text-sm"><strong>Access:</strong> Categories, Industries, Content</p>
                </div>
                <form method="POST" action="/test-login">
                    @csrf
                    <input type="hidden" name="email" value="manager@agencynetwork.org">
                    <button type="submit" class="w-full bg-purple-500 text-white px-6 py-3 rounded-custom hover:bg-purple-600 font-bold">
                        Login as Data Manager
                    </button>
                </form>
            </div>

            <!-- Agency User -->
            <div class="bg-white rounded-custom shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-2xl font-bold">
                        AG
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-text-gray">Agency User</h3>
                        <p class="text-sm text-gray-500">Service provider</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm"><strong>Email:</strong> agency@example.com</p>
                    <p class="text-sm"><strong>Password:</strong> agency123</p>
                    <p class="text-sm"><strong>Access:</strong> Dashboard, Profile, Browse Projects</p>
                </div>
                <form method="POST" action="/test-login">
                    @csrf
                    <input type="hidden" name="email" value="agency@example.com">
                    <button type="submit" class="w-full bg-primary text-white px-6 py-3 rounded-custom hover:bg-blue-700 font-bold">
                        Login as Agency
                    </button>
                </form>
            </div>

            <!-- Customer User -->
            <div class="bg-white rounded-custom shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                        CU
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-text-gray">Customer User</h3>
                        <p class="text-sm text-gray-500">Project owner</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm"><strong>Email:</strong> customer@example.com</p>
                    <p class="text-sm"><strong>Password:</strong> customer123</p>
                    <p class="text-sm"><strong>Access:</strong> Dashboard, Post Projects, View Quotes</p>
                </div>
                <form method="POST" action="/test-login">
                    @csrf
                    <input type="hidden" name="email" value="customer@example.com">
                    <button type="submit" class="w-full bg-green-500 text-white px-6 py-3 rounded-custom hover:bg-green-600 font-bold">
                        Login as Customer
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="/" class="text-primary hover:text-blue-700 font-medium">← Back to Home</a>
            @auth
            <span class="mx-4">|</span>
            <form method="POST" action="/logout" class="inline">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-700 font-medium">Logout Current User</button>
            </form>
            @endauth
        </div>

        @auth
        <div class="mt-6 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-custom text-center">
            Currently logged in as: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
        </div>
        @endauth
    </div>
</body>
</html>
