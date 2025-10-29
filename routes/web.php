<?php

use Illuminate\Support\Facades\Route;
use App\Models\Agency;
use App\Models\Industry;
use App\Models\Location;
use App\Models\Category;
use App\Models\Review;
use App\Models\CallbackRequest;
use App\Models\ButtonClick;
use App\Models\AgencyClaim;
use App\Models\AgencyReport;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

require __DIR__.'/sitemap.php';

// Admin login route
Route::post('/admin/login', function () {
    $credentials = request()->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        if ($user->role === 'admin' || $user->role === 'data_manager') {
            return redirect('/admin')->with('success', 'Logged in successfully');
        } else {
            Auth::logout();
            return back()->with('error', 'Access denied. Admin privileges required.');
        }
    }

    return back()->with('error', 'Invalid credentials');
})->name('admin.login.post');
require __DIR__.'/sitemap.php';

Route::get('/sitemap', function () {
    $categories = Category::with('subcategories')->orderBy('name')->get();
    $industries = Industry::orderBy('name')->get();
    $locations = Location::orderBy('city')->get();
    $softwareCategories = \App\Models\SoftwareCategory::orderBy('name')->get();
    return view('sitemap-html', compact('categories', 'industries', 'locations', 'softwareCategories'));
});

// Test Login Routes
Route::get('/test-login', function () {
    return view('test-login');
});

Route::post('/test-login', function () {
    $email = request('email');
    $user = User::where('email', $email)->first();
    
    if ($user) {
        Auth::login($user);
        return redirect('/')->with('success', 'Logged in as ' . $user->name);
    }
    
    return back()->with('error', 'User not found');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/')->with('success', 'Logged out successfully');
})->name('logout');

Route::get('/login', function () {
    if (request()->has('email') && request()->has('password')) {
        if (Auth::attempt(['email' => request('email'), 'password' => request('password')])) {
            return redirect('/')->with('success', 'Logged in successfully');
        }
        return back()->with('error', 'Invalid credentials');
    }
    return view('login');
})->name('login');

Route::post('/login', function () {
    if (Auth::attempt(['email' => request('email'), 'password' => request('password')])) {
        return redirect('/')->with('success', 'Logged in successfully');
    }
    return back()->with('error', 'Invalid credentials');
});

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/register/client', function () {
    return view('register-client');
});

Route::post('/register/client', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|string|max:20',
        'company_name' => 'required|string|max:255',
        'industry_id' => 'nullable|exists:industries,id',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => 'customer',
    ]);

    \App\Models\Customer::create([
        'user_id' => $user->id,
        'name' => $validated['name'],
        'company' => $validated['company_name'],
        'contact_info' => json_encode(['phone' => $validated['phone']]),
        'industry_id' => $validated['industry_id'],
    ]);

    Auth::login($user);
    return redirect('/')->with('success', 'Account created successfully!');
});

Route::get('/register/agency', function () {
    $plans = \App\Models\SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
    return view('register-agency', compact('plans'));
});

Route::get('/register/agency/thank-you', function () {
    return view('register-agency-thank-you');
});

Route::post('/register/agency/step1', function () {
    try {
        $validated = request()->validate([
            'agency_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'website' => 'nullable|url',
            'industry_ids' => 'required|array|min:1',
            'industry_ids.*' => 'exists:industries,id',
            'location_id' => 'nullable|exists:locations,id',
            'country' => 'required|string',
            'custom_city' => 'nullable|string|max:255',
            'company_size' => 'nullable|string',
            'founded_year' => 'nullable|integer',
            'description' => 'nullable|string',
            'password' => 'required|min:6|confirmed',
            'service_categories' => 'nullable|array',
        ]);
        
        $locationId = $validated['location_id'];
        if (request('location_id') === 'custom' && !empty($validated['custom_city'])) {
            $location = \App\Models\Location::firstOrCreate([
                'city' => $validated['custom_city'],
                'country' => $validated['country'],
            ]);
            $locationId = $location->id;
        }
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'agency',
        ]);
        
        $industryNames = \App\Models\Industry::whereIn('id', $validated['industry_ids'])->pluck('name')->toArray();
        
        $agency = Agency::create([
            'user_id' => $user->id,
            'name' => $validated['agency_name'],
            'designation' => $validated['designation'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'website' => $validated['website'],
            'industry_id' => $validated['industry_ids'][0],
            'industry_capabilities' => $industryNames,
            'location_id' => $locationId,
            'company_size' => $validated['company_size'],
            'founded_year' => $validated['founded_year'],
            'description' => $validated['description'],
            'service_categories' => $validated['service_categories'] ?? [],
            'current_plan_id' => null,
            'is_approved' => false,
        ]);
        
        return response()->json(['success' => true, 'agency_id' => $agency->id]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
    }
});

Route::post('/register/agency/step2', function () {
    $validated = request()->validate([
        'temp_agency_id' => 'required|exists:agencies,id',
        'plan_id' => 'required|exists:subscription_plans,id',
    ]);
    
    $agency = Agency::findOrFail($validated['temp_agency_id']);
    $agency->update(['current_plan_id' => $validated['plan_id']]);
    
    \App\Models\AgencySubscription::create([
        'agency_id' => $agency->id,
        'subscription_plan_id' => $validated['plan_id'],
        'start_date' => now(),
        'end_date' => now()->addMonth(),
        'status' => 'active',
    ]);
    
    return response()->json(['success' => true]);
});

Route::post('/register/agency/step3', function () {
    $validated = request()->validate([
        'temp_agency_id' => 'required|exists:agencies,id',
        'registered_name' => 'required|string|max:255',
        'entity_type' => 'required|string',
        'gst_number' => 'nullable|string|max:15',
        'pan_number' => 'nullable|string|max:10',
        'registration_number' => 'nullable|string|max:255',
        'incorporation_date' => 'nullable|date',
        'registered_address' => 'required|string',
        'signatory_name' => 'required|string|max:255',
        'signatory_designation' => 'required|string|max:255',
    ]);
    
    $agency = Agency::findOrFail($validated['temp_agency_id']);
    $agency->update([
        'registered_name' => $validated['registered_name'],
        'entity_type' => $validated['entity_type'],
        'gst_number' => $validated['gst_number'],
        'pan_number' => $validated['pan_number'],
        'registration_number' => $validated['registration_number'],
        'incorporation_date' => $validated['incorporation_date'],
        'registered_address' => $validated['registered_address'],
        'signatory_name' => $validated['signatory_name'],
        'signatory_designation' => $validated['signatory_designation'],
    ]);
    
    return redirect('/register/agency/thank-you');
});

Route::get('/register/agency/thank-you', function () {
    return view('register-agency-thank-you');
});

Route::get('/', function () {
    $agencies = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->latest()
        ->take(12)
        ->get();
    
    $locationsByCountry = Location::withCount('agencies')
        ->orderBy('country')
        ->orderBy('agencies_count', 'desc')
        ->get()
        ->groupBy('country');
    
    // Get all categories that have agencies
    $allAgencies = Agency::where('is_approved', true)->get();
    $usedCategories = [];
    foreach($allAgencies as $agency) {
        if($agency->service_categories) {
            foreach($agency->service_categories as $cat) {
                $usedCategories[] = $cat;
            }
        }
    }
    $usedCategories = array_unique($usedCategories);
    
    $categories = Category::with('subcategories')
        ->whereIn('name', $usedCategories)
        ->orderBy('name')
        ->get();
    
    return view('home', compact('agencies', 'locationsByCountry', 'categories'));
});

// New SEO-friendly route for category/subcategory + location
Route::get('/best-{service_slug}-agencies-in-{location_slug}', function ($service_slug, $location_slug) {
    // Try to find as subcategory first
    $subcategory = \App\Models\Subcategory::all()->first(function($sub) use ($service_slug) {
        return \Illuminate\Support\Str::slug($sub->name) === $service_slug;
    });
    
    $category = null;
    if ($subcategory) {
        $category = Category::find($subcategory->category_id);
    } else {
        // Try as category
        $categories = Category::all();
        foreach ($categories as $cat) {
            if (\Illuminate\Support\Str::slug($cat->name) === $service_slug) {
                $category = $cat;
                break;
            }
        }
    }
    
    if (!$category) abort(404, 'Service not found');
    
    // Find location
    $locations = Location::all();
    $selectedLocation = null;
    foreach ($locations as $loc) {
        if (\Illuminate\Support\Str::slug($loc->city) === $location_slug) {
            $selectedLocation = $loc;
            break;
        }
    }
    if (!$selectedLocation) abort(404, 'Location not found');
    
    $query = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->where('location_id', $selectedLocation->id)
        ->where(function($q) use ($category) {
            $q->whereJsonContains('service_categories', $category->name)
              ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
        });
    
    if (request('industry_id')) {
        $query->where('industry_id', request('industry_id'));
    }
    if (request('company_size')) {
        $query->where('company_size', request('company_size'));
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $agencies = $query->paginate(20)->appends(request()->query());
    $industries = Industry::orderBy('name')->get();
    $allLocations = Location::orderBy('city')->get();
    
    $citiesWithAgencies = Location::whereHas('agencies', function($q) use ($category) {
        $q->where('is_approved', true)
          ->where(function($q2) use ($category) {
              $q2->whereJsonContains('service_categories', $category->name)
                 ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
          });
    })->withCount(['agencies' => function($q) use ($category) {
        $q->where('is_approved', true)
          ->where(function($q2) use ($category) {
              $q2->whereJsonContains('service_categories', $category->name)
                 ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
          });
    }])->orderBy('agencies_count', 'desc')->get();
    
    $industryQuery = Agency::where('is_approved', true)
        ->where('location_id', $selectedLocation->id)
        ->where(function($q) use ($category) {
            $q->whereJsonContains('service_categories', $category->name)
              ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
        });
    $industryIds = $industryQuery->pluck('industry_id');
    
    $industryCloud = Industry::whereIn('id', $industryIds)
        ->withCount(['agencies' => function($q) use ($selectedLocation, $category) {
            $q->where('is_approved', true)
              ->where('location_id', $selectedLocation->id)
              ->where(function($q2) use ($category) {
                  $q2->whereJsonContains('service_categories', $category->name)
                     ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
              });
        }])
        ->having('agencies_count', '>', 0)
        ->orderBy('agencies_count', 'desc')
        ->get();
    
    $location = $selectedLocation;
    return view('location-category', compact('agencies', 'industries', 'allLocations', 'category', 'citiesWithAgencies', 'subcategory', 'selectedLocation', 'location', 'industryCloud'));
})->where(['service_slug' => '.*', 'location_slug' => '.*']);

// New SEO-friendly route for category + subcategory
Route::get('/best-{subcategory_slug}-agencies', function ($subcategory_slug) {
    $subcategory = \App\Models\Subcategory::all()->first(function($sub) use ($subcategory_slug) {
        return \Illuminate\Support\Str::slug($sub->name) === $subcategory_slug;
    });
    
    if ($subcategory) {
        $category = Category::find($subcategory->category_id);
        
        $query = Agency::with(['industry', 'location'])
            ->where('is_approved', true)
            ->where(function($q) use ($category) {
                $q->whereJsonContains('service_categories', $category->name)
                  ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
            });
        
        if (request('industry_id')) {
            $query->where('industry_id', request('industry_id'));
        }
        if (request('location_id')) {
            $query->where('location_id', request('location_id'));
        }
        if (request('company_size')) {
            $query->where('company_size', request('company_size'));
        }
        
        $sort = request('sort', 'latest');
        switch($sort) {
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $agencies = $query->paginate(20)->appends(request()->query());
        $industries = Industry::orderBy('name')->get();
        $locations = Location::orderBy('city')->get();
        
        $citiesWithAgencies = Location::whereHas('agencies', function($q) use ($category) {
            $q->where('is_approved', true)
              ->where(function($q2) use ($category) {
                  $q2->whereJsonContains('service_categories', $category->name)
                     ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
              });
        })->withCount(['agencies' => function($q) use ($category) {
            $q->where('is_approved', true)
              ->where(function($q2) use ($category) {
                  $q2->whereJsonContains('service_categories', $category->name)
                     ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
              });
        }])->orderBy('agencies_count', 'desc')->get();
        
        return view('agencies-category', compact('agencies', 'industries', 'locations', 'category', 'citiesWithAgencies', 'subcategory'));
    }
    
    // If not a subcategory, try category
    $categories = Category::all();
    $category = null;
    foreach ($categories as $cat) {
        if (\Illuminate\Support\Str::slug($cat->name) === $subcategory_slug) {
            $category = $cat;
            break;
        }
    }
    if (!$category) abort(404, 'Category not found');
    
    $query = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->where(function($q) use ($category) {
            $q->whereJsonContains('service_categories', $category->name)
              ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
        });
    
    if (request('industry_id')) {
        $query->where('industry_id', request('industry_id'));
    }
    if (request('location_id')) {
        $query->where('location_id', request('location_id'));
    }
    if (request('company_size')) {
        $query->where('company_size', request('company_size'));
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $agencies = $query->paginate(20)->appends(request()->query());
    $industries = Industry::orderBy('name')->get();
    $locations = Location::orderBy('city')->get();
    
    // Get cities where this category has agencies
    $citiesWithAgencies = Location::whereHas('agencies', function($q) use ($category) {
        $q->where('is_approved', true)
          ->where(function($q2) use ($category) {
              $q2->whereJsonContains('service_categories', $category->name)
                 ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
          });
    })->withCount(['agencies' => function($q) use ($category) {
        $q->where('is_approved', true)
          ->where(function($q2) use ($category) {
              $q2->whereJsonContains('service_categories', $category->name)
                 ->orWhere('service_categories', 'like', '%"' . $category->name . '"%');
          });
    }])->orderBy('agencies_count', 'desc')->get();
    
    $subcategory = null;
    return view('agencies-category', compact('agencies', 'industries', 'locations', 'category', 'citiesWithAgencies', 'subcategory'));
})->where('subcategory_slug', '.*');

Route::get('/agencies/category/{id}/{slug?}', function ($id, $slug = null) {
    $category = Category::findOrFail($id);
    $seoUrl = '/best-' . \Illuminate\Support\Str::slug($category->name) . '-agencies';
    return redirect($seoUrl, 301);
})->name('agencies.category');

Route::post('/track-button-click', function () {
    ButtonClick::create([
        'button_name' => request('button_name'),
        'button_type' => request('button_type'),
        'page_url' => request('page_url'),
        'entity_id' => request('entity_id'),
        'ip_address' => request()->ip()
    ]);
    return response()->json(['success' => true]);
});

Route::post('/agency-claim', function () {
    $validated = request()->validate([
        'agency_id' => 'required|exists:agencies,id',
        'claimant_name' => 'required|string|max:255',
        'claimant_email' => 'required|email|max:255',
        'claimant_phone' => 'required|string|max:20',
        'claimant_position' => 'required|string|max:255',
        'message' => 'nullable|string'
    ]);
    
    AgencyClaim::create($validated);
    
    return redirect()->back()->with('success', 'Claim submitted successfully. We will review and contact you soon.');
});

Route::post('/agency-report', function () {
    $validated = request()->validate([
        'agency_id' => 'required|exists:agencies,id',
        'reporter_name' => 'required|string|max:255',
        'reporter_email' => 'required|email|max:255',
        'report_type' => 'required|in:incorrect_info,outdated_info,spam,inappropriate,other',
        'description' => 'required|string'
    ]);
    
    AgencyReport::create($validated);
    
    return redirect()->back()->with('success', 'Report submitted successfully. We will review it shortly.');
});

Route::get('/callback-request', function () {
    return view('callback-request');
});

Route::post('/callback-request', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'company_name' => 'required|string|max:255',
        'designation' => 'required|string|max:255',
        'requirement' => 'required|string',
        'good_time_to_call' => 'required|string'
    ]);

    CallbackRequest::create($validated);

    return redirect('/callback-thank-you');
});

Route::get('/callback-thank-you', function () {
    $agencies = Agency::with(['industry', 'location'])->where('is_approved', true)->latest()->take(6)->get();
    $products = \App\Models\SoftwareProduct::with(['category'])->where('is_active', true)->latest()->take(6)->get();
    
    // Get all categories that have agencies
    $allAgencies = Agency::where('is_approved', true)->get();
    $usedCategories = [];
    foreach($allAgencies as $agency) {
        if($agency->service_categories) {
            foreach($agency->service_categories as $cat) {
                $usedCategories[] = $cat;
            }
        }
    }
    $usedCategories = array_unique($usedCategories);
    
    $categories = Category::whereIn('name', $usedCategories)
        ->orderBy('name')
        ->get();

    // Calculate agencies count for each category
    foreach($categories as $category) {
        $category->agencies_count = Agency::whereJsonContains('service_categories', $category->name)->where('is_approved', true)->count();
    }

    $categories = $categories->sortByDesc('agencies_count')->take(8);
    
    $softwareCategories = \App\Models\SoftwareCategory::withCount('products')
        ->having('products_count', '>', 0)
        ->orderBy('products_count', 'desc')
        ->take(8)
        ->get();
    
    $locations = Location::withCount('agencies')
        ->having('agencies_count', '>', 0)
        ->orderBy('agencies_count', 'desc')
        ->take(12)
        ->get();
    
    $industries = Industry::withCount('agencies')
        ->having('agencies_count', '>', 0)
        ->orderBy('agencies_count', 'desc')
        ->take(12)
        ->get();
    
    return view('callback-thank-you', compact('agencies', 'products', 'categories', 'softwareCategories', 'locations', 'industries'));
});

Route::get('/best-agencies', function () {
    $query = Agency::with(['industry', 'location'])->where('is_approved', true);
    
    if (request('search')) {
        $search = request('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('service_categories', 'like', "%{$search}%")
              ->orWhere('tech_capabilities', 'like', "%{$search}%");
        });
    }
    if (request('industry_id')) {
        $query->where('industry_id', request('industry_id'));
    }
    if (request('location_id')) {
        $query->where('location_id', request('location_id'));
    }
    if (request('company_size')) {
        $query->where('company_size', request('company_size'));
    }
    if (request('category_id')) {
        $category = Category::find(request('category_id'));
        if ($category) {
            $query->whereJsonContains('service_categories', $category->name);
        }
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $agencies = $query->paginate(20)->appends(request()->query());
    $industries = Industry::orderBy('name')->get();
    $locations = Location::orderBy('city')->get();
    
    // Get all categories that have agencies
    $allAgencies = Agency::where('is_approved', true)->get();
    $usedCategories = [];
    foreach($allAgencies as $agency) {
        if($agency->service_categories) {
            foreach($agency->service_categories as $cat) {
                $usedCategories[] = $cat;
            }
        }
    }
    $usedCategories = array_unique($usedCategories);
    
    $categories = Category::with('subcategories')
        ->whereIn('name', $usedCategories)
        ->orderBy('name')
        ->get();
    
    return view('agencies', compact('agencies', 'industries', 'locations', 'categories'));
});

Route::get('/agencies', function () {
    return redirect('/best-agencies', 301);
});

Route::get('/agencies/service/{service}', function ($service) {
    $serviceName = str_replace('-', ' ', $service);
    $serviceName = ucwords($serviceName);
    
    $agencies = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->whereJsonContains('service_categories', $serviceName)
        ->paginate(20);
    
    return view('agencies-service', compact('agencies', 'serviceName'));
});

Route::get('/agencies/tech/{tech}', function ($tech) {
    $techName = str_replace('-', ' ', $tech);
    $techName = ucwords($techName);
    
    $agencies = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->whereJsonContains('tech_capabilities', $techName)
        ->paginate(20);
    
    return view('agencies-tech', compact('agencies', 'techName'));
});

Route::get('/agency/{id}/{slug?}', function ($id, $slug = null) {
    $agency = Agency::with(['industry', 'location', 'reviews'])
        ->where('is_approved', true)
        ->findOrFail($id);

    $correctSlug = \Illuminate\Support\Str::slug($agency->name);
    if ($slug !== $correctSlug) {
        return redirect('/agency/' . $id . '/' . $correctSlug, 301);
    }

    // Get similar agencies by category
    $similarByCategory = collect();
    if ($agency->service_categories && count($agency->service_categories) > 0) {
        $firstCategory = $agency->service_categories[0];
        $similarByCategory = Agency::with(['industry', 'location'])
            ->where('is_approved', true)
            ->where('id', '!=', $id)
            ->where('service_categories', 'like', '%' . $firstCategory . '%')
            ->take(3)
            ->get();
    }

    // Get similar agencies by location
    $similarByLocation = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->where('id', '!=', $id)
        ->where('location_id', $agency->location_id)
        ->take(3)
        ->get();

    return view('agency-detail-seo', compact('agency', 'similarByCategory', 'similarByLocation'));
})->name('agency.show');

Route::get('/industries', function () {
    $industries = Industry::whereNull('parent_id')->withCount('agencies')->orderBy('agencies_count', 'desc')->get();
    return view('industries', compact('industries'));
});

// New SEO-friendly route for industry + service category + location
Route::get('/best-{service_slug}-agencies-for-{industry_slug}-industry-in-{location_slug}', function ($service_slug, $industry_slug, $location_slug) {
    $industries = Industry::all();
    $industry = null;
    foreach ($industries as $ind) {
        if (\Illuminate\Support\Str::slug($ind->name) === $industry_slug) {
            $industry = $ind;
            break;
        }
    }
    if (!$industry) abort(404, 'Industry not found');
    
    $allLocations = Location::all();
    $selectedLocation = null;
    foreach ($allLocations as $loc) {
        if (\Illuminate\Support\Str::slug($loc->city) === $location_slug) {
            $selectedLocation = $loc;
            break;
        }
    }
    if (!$selectedLocation) abort(404, 'Location not found');
    
    $serviceCategory = ucwords(str_replace('-', ' ', $service_slug));
    
    $query = Agency::with(['location'])
        ->where('industry_id', $industry->id)
        ->where('location_id', $selectedLocation->id)
        ->where('is_approved', true)
        ->whereJsonContains('service_categories', $serviceCategory);
    
    if (request('company_size')) {
        $query->where('company_size', request('company_size'));
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $agencies = $query->paginate(20)->appends(request()->query());
    
    $locations = Location::whereHas('agencies', function($q) use ($industry, $serviceCategory) {
        $q->where('industry_id', $industry->id)
          ->where('is_approved', true)
          ->whereJsonContains('service_categories', $serviceCategory);
    })->withCount(['agencies' => function($q) use ($industry, $serviceCategory) {
        $q->where('industry_id', $industry->id)
          ->where('is_approved', true)
          ->whereJsonContains('service_categories', $serviceCategory);
    }])->orderBy('agencies_count', 'desc')->get();
    
    $allAgencies = Agency::where('industry_id', $industry->id)
        ->where('is_approved', true)
        ->whereJsonContains('service_categories', $serviceCategory)
        ->get();
    $serviceCategories = [];
    foreach($allAgencies as $agency) {
        if($agency->service_categories) {
            foreach($agency->service_categories as $cat) {
                $serviceCategories[] = $cat;
            }
        }
    }
    $serviceCategoryCounts = array_count_values($serviceCategories);
    arsort($serviceCategoryCounts);
    
    return view('industry', compact('industry', 'agencies', 'locations', 'serviceCategoryCounts', 'serviceCategory', 'selectedLocation'));
})->where(['service_slug' => '.*', 'industry_slug' => '.*', 'location_slug' => '.*']);

// New SEO-friendly route for industry + service category
Route::get('/best-{service_slug}-agencies-for-{industry_slug}-industry', function ($service_slug, $industry_slug) {
    $industries = Industry::all();
    $industry = null;
    foreach ($industries as $ind) {
        if (\Illuminate\Support\Str::slug($ind->name) === $industry_slug) {
            $industry = $ind;
            break;
        }
    }
    if (!$industry) abort(404, 'Industry not found');
    
    $serviceCategory = ucwords(str_replace('-', ' ', $service_slug));
    
    // Redirect to location-specific URL if location_id is present
    if (request('location_id')) {
        $location = Location::find(request('location_id'));
        if ($location) {
            $locationSlug = \Illuminate\Support\Str::slug($location->city);
            return redirect('/best-' . $service_slug . '-agencies-for-' . $industry_slug . '-industry-in-' . $locationSlug, 301);
        }
    }
    
    $query = Agency::with(['location'])
        ->where('industry_id', $industry->id)
        ->where('is_approved', true)
        ->whereJsonContains('service_categories', $serviceCategory);
    
    if (request('company_size')) {
        $query->where('company_size', request('company_size'));
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $agencies = $query->paginate(20)->appends(request()->query());
    
    $locations = Location::whereHas('agencies', function($q) use ($industry, $serviceCategory) {
        $q->where('industry_id', $industry->id)
          ->where('is_approved', true)
          ->whereJsonContains('service_categories', $serviceCategory);
    })->withCount(['agencies' => function($q) use ($industry, $serviceCategory) {
        $q->where('industry_id', $industry->id)
          ->where('is_approved', true)
          ->whereJsonContains('service_categories', $serviceCategory);
    }])->orderBy('agencies_count', 'desc')->get();
    
    $allAgencies = Agency::where('industry_id', $industry->id)
        ->where('is_approved', true)
        ->whereJsonContains('service_categories', $serviceCategory)
        ->get();
    $serviceCategories = [];
    foreach($allAgencies as $agency) {
        if($agency->service_categories) {
            foreach($agency->service_categories as $cat) {
                $serviceCategories[] = $cat;
            }
        }
    }
    $serviceCategoryCounts = array_count_values($serviceCategories);
    arsort($serviceCategoryCounts);
    
    $selectedLocation = null;
    return view('industry', compact('industry', 'agencies', 'locations', 'serviceCategoryCounts', 'serviceCategory', 'selectedLocation'));
})->where(['service_slug' => '.*', 'industry_slug' => '.*']);

// New SEO-friendly route for industry only
Route::get('/best-agencies-for-{industry_slug}-industry', function ($industry_slug) {
    $industries = Industry::all();
    $industry = null;
    foreach ($industries as $ind) {
        if (\Illuminate\Support\Str::slug($ind->name) === $industry_slug) {
            $industry = $ind;
            break;
        }
    }
    if (!$industry) abort(404, 'Industry not found');
    
    $query = Agency::with(['location'])->where('industry_id', $industry->id)->where('is_approved', true);
    
    if (request('location_id')) {
        $query->where('location_id', request('location_id'));
    }
    if (request('company_size')) {
        $query->where('company_size', request('company_size'));
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $agencies = $query->paginate(20)->appends(request()->query());
    
    $locations = Location::whereHas('agencies', function($q) use ($industry) {
        $q->where('industry_id', $industry->id)->where('is_approved', true);
    })->withCount(['agencies' => function($q) use ($industry) {
        $q->where('industry_id', $industry->id)->where('is_approved', true);
    }])->orderBy('agencies_count', 'desc')->get();
    
    $allAgencies = Agency::where('industry_id', $industry->id)->where('is_approved', true)->get();
    $serviceCategories = [];
    foreach($allAgencies as $agency) {
        if($agency->service_categories) {
            foreach($agency->service_categories as $cat) {
                $serviceCategories[] = $cat;
            }
        }
    }
    $serviceCategoryCounts = array_count_values($serviceCategories);
    arsort($serviceCategoryCounts);
    
    $serviceCategory = null;
    $selectedLocation = null;
    return view('industry', compact('industry', 'agencies', 'locations', 'serviceCategoryCounts', 'serviceCategory', 'selectedLocation'));
})->where('industry_slug', '.*');

Route::get('/industry/{id}/{slug?}', function ($id, $slug = null) {
    $industry = Industry::findOrFail($id);
    
    $correctSlug = \Illuminate\Support\Str::slug($industry->name);
    $seoUrl = '/best-agencies-for-' . $correctSlug . '-industry';
    return redirect($seoUrl, 301);
})->name('industry.show');

Route::get('/locations', function () {
    $locations = Location::withCount('agencies')->orderBy('agencies_count', 'desc')->get();
    return view('locations', compact('locations'));
});

// New SEO-friendly location route
Route::get('/best-agencies-in-{location_slug}', function ($location_slug) {
    $locations = Location::all();
    $location = null;
    foreach ($locations as $loc) {
        if (\Illuminate\Support\Str::slug($loc->city . '-' . $loc->country) === $location_slug) {
            $location = $loc;
            break;
        }
    }
    if (!$location) abort(404, 'Location not found');
    
    $agencies = Agency::with(['industry'])
        ->where('location_id', $location->id)
        ->where('is_approved', true)
        ->paginate(20);
    
    $industries = Industry::whereIn('id', $agencies->pluck('industry_id'))->get();
    $allLocations = Location::withCount('agencies')->orderBy('agencies_count', 'desc')->take(30)->get();
    
    // Get categories with agency count for this location
    $allAgencies = Agency::where('location_id', $location->id)->where('is_approved', true)->get();
    $usedCategories = [];
    foreach($allAgencies as $agency) {
        if($agency->service_categories && is_array($agency->service_categories)) {
            foreach($agency->service_categories as $cat) {
                $usedCategories[] = $cat;
            }
        }
    }
    
    if (count($usedCategories) > 0) {
        $categoryCounts = array_count_values($usedCategories);
        $categories = Category::whereIn('name', array_keys($categoryCounts))->get()->map(function($cat) use ($categoryCounts) {
            $cat->agencies_count = $categoryCounts[$cat->name] ?? 0;
            return $cat;
        })->sortByDesc('agencies_count');
    } else {
        $categories = collect();
    }
    
    return view('location', compact('location', 'agencies', 'industries', 'allLocations', 'categories'));
})->where('location_slug', '.*')->name('location.show');

// Old numeric location route - redirect to new format
Route::get('/location/{id}/{slug?}', function ($id, $slug = null) {
    $location = Location::findOrFail($id);
    $seoUrl = '/best-agencies-in-' . \Illuminate\Support\Str::slug($location->city . '-' . $location->country);
    return redirect($seoUrl, 301);
});

// Category + Location + Industry route (must be before general category-location route)
Route::get('/best-{category_slug}-agencies-in-{location_slug}-for-{industry_slug}', function ($category_slug, $location_slug, $industry_slug) {
    // Find category
    $categories = Category::all();
    $category = null;
    foreach ($categories as $cat) {
        if (\Illuminate\Support\Str::slug($cat->name) === $category_slug) {
            $category = $cat;
            break;
        }
    }
    
    if (!$category) {
        $categoryName = ucwords(str_replace('-', ' ', $category_slug));
        $category = Category::where('name', 'like', '%' . $categoryName . '%')->first();
        if (!$category) abort(404, 'Category not found');
    }
    
    // Find location
    $locations = Location::all();
    $location = null;
    foreach ($locations as $loc) {
        if (\Illuminate\Support\Str::slug($loc->city . '-' . $loc->country) === $location_slug) {
            $location = $loc;
            break;
        }
    }
    if (!$location) abort(404, 'Location not found');
    
    // Find industry
    $industries_all = Industry::all();
    $selectedIndustry = null;
    foreach ($industries_all as $ind) {
        if (\Illuminate\Support\Str::slug($ind->name) === $industry_slug) {
            $selectedIndustry = $ind;
            break;
        }
    }
    if (!$selectedIndustry) abort(404, 'Industry not found');
    
    // Get agencies filtered by category, location, and industry
    $query = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->where('location_id', $location->id)
        ->where('industry_id', $selectedIndustry->id);
    
    $exactMatch = (clone $query)->whereJsonContains('service_categories', $category->name)->count();
    
    if ($exactMatch > 0) {
        $query->whereJsonContains('service_categories', $category->name);
    } else {
        $query->where('service_categories', 'like', '%"' . $category->name . '"%');
    }
    
    $agencies = $query->paginate(20);
    $industries = Industry::orderBy('name')->get();
    $allLocations = Location::withCount('agencies')->orderBy('agencies_count', 'desc')->take(30)->get();
    
    // Get industry cloud
    $industryQuery = Agency::where('is_approved', true)->where('location_id', $location->id);
    if ($exactMatch > 0) {
        $industryQuery->whereJsonContains('service_categories', $category->name);
    } else {
        $industryQuery->where('service_categories', 'like', '%"' . $category->name . '"%');
    }
    $industryIds = $industryQuery->pluck('industry_id');
    
    $industryCloud = Industry::whereIn('id', $industryIds)
        ->withCount(['agencies' => function($q) use ($location, $category, $exactMatch) {
            $q->where('is_approved', true)->where('location_id', $location->id);
            if ($exactMatch > 0) {
                $q->whereJsonContains('service_categories', $category->name);
            } else {
                $q->where('service_categories', 'like', '%"' . $category->name . '"%');
            }
        }])
        ->having('agencies_count', '>', 0)
        ->orderBy('agencies_count', 'desc')
        ->get();
    
    return view('location-category-industry', compact('location', 'category', 'agencies', 'industries', 'allLocations', 'industryCloud', 'selectedIndustry'));
})->where(['category_slug' => '.*', 'location_slug' => '.*', 'industry_slug' => '.*']);

// Category + Location route
Route::get('/best-{category_slug}-agencies-in-{location_slug}', function ($category_slug, $location_slug) {
    // Find category by matching slug
    $categories = Category::all();
    $category = null;
    foreach ($categories as $cat) {
        if (\Illuminate\Support\Str::slug($cat->name) === $category_slug) {
            $category = $cat;
            break;
        }
    }
    
    if (!$category) {
        // Try to find similar category
        $categoryName = ucwords(str_replace('-', ' ', $category_slug));
        $category = Category::where('name', 'like', '%' . $categoryName . '%')->first();
        
        if (!$category) {
            abort(404, 'Category not found: ' . $category_slug);
        }
    }
    
    // Find location by matching slug
    $locations = Location::all();
    $location = null;
    foreach ($locations as $loc) {
        $locSlug = \Illuminate\Support\Str::slug($loc->city . '-' . $loc->country);
        if ($locSlug === $location_slug) {
            $location = $loc;
            break;
        }
    }
    
    if (!$location) {
        abort(404, 'Location not found: ' . $location_slug);
    }
    
    $query = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->where('location_id', $location->id);
    
    // Try exact match first, then partial match
    $exactMatch = (clone $query)->whereJsonContains('service_categories', $category->name)->count();
    
    if ($exactMatch > 0) {
        $query->whereJsonContains('service_categories', $category->name);
    } else {
        $query->where('service_categories', 'like', '%"' . $category->name . '"%');
    }
    
    $agencies = $query->paginate(20);
    
    $industries = Industry::orderBy('name')->get();
    $allLocations = Location::withCount('agencies')->orderBy('agencies_count', 'desc')->take(30)->get();
    
    // Get industry tag cloud for these agencies
    $industryQuery = Agency::where('is_approved', true)
        ->where('location_id', $location->id);
    
    if ($exactMatch > 0) {
        $industryQuery->whereJsonContains('service_categories', $category->name);
    } else {
        $industryQuery->where('service_categories', 'like', '%"' . $category->name . '"%');
    }
    
    $industryIds = $industryQuery->pluck('industry_id');
    
    $industryCloud = Industry::whereIn('id', $industryIds)
        ->withCount(['agencies' => function($q) use ($location, $category, $exactMatch) {
            $q->where('is_approved', true)
              ->where('location_id', $location->id);
            
            if ($exactMatch > 0) {
                $q->whereJsonContains('service_categories', $category->name);
            } else {
                $q->where('service_categories', 'like', '%"' . $category->name . '"%');
            }
        }])
        ->having('agencies_count', '>', 0)
        ->orderBy('agencies_count', 'desc')
        ->get();
    
    return view('location-category', compact('location', 'category', 'agencies', 'industries', 'allLocations', 'industryCloud'));
})->where(['category_slug' => '.*', 'location_slug' => '.*'])->name('location.category');

Route::get('/location/{location_id}/{location_slug}/category/{category_id}/{category_slug?}', function ($location_id, $location_slug, $category_id, $category_slug = null) {
    $location = Location::findOrFail($location_id);
    $category = Category::findOrFail($category_id);
    
    $seoUrl = '/best-' . \Illuminate\Support\Str::slug($category->name) . '-agencies-in-' . \Illuminate\Support\Str::slug($location->city . '-' . $location->country);
    return redirect($seoUrl, 301);
});

Route::get('/search', function () {
    $query = request('q');
    $keywords = array_filter(explode(' ', $query));
    
    // Search agencies
    $agencies = Agency::with(['industry', 'location'])
        ->where('is_approved', true)
        ->where(function($q) use ($query, $keywords) {
            foreach($keywords as $keyword) {
                $q->orWhere('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('services_offered', 'like', "%{$keyword}%")
                  ->orWhere('service_categories', 'like', "%{$keyword}%")
                  ->orWhere('tech_capabilities', 'like', "%{$keyword}%")
                  ->orWhere('industry_capabilities', 'like', "%{$keyword}%")
                  ->orWhere('tech_stack', 'like', "%{$keyword}%")
                  ->orWhere('business_functions', 'like', "%{$keyword}%")
                  ->orWhereHas('industry', function($q) use ($keyword) {
                      $q->where('name', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('location', function($q) use ($keyword) {
                      $q->where('city', 'like', "%{$keyword}%")
                        ->orWhere('state', 'like', "%{$keyword}%")
                        ->orWhere('country', 'like', "%{$keyword}%");
                  });
            }
        })
        ->limit(20)
        ->get();
    
    // Search software products
    $products = \App\Models\SoftwareProduct::with(['category', 'subcategory'])
        ->where('is_active', true)
        ->where(function($q) use ($keywords) {
            foreach($keywords as $keyword) {
                $q->orWhere('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('vendor', 'like', "%{$keyword}%")
                  ->orWhereHas('category', function($q) use ($keyword) {
                      $q->where('name', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('subcategory', function($q) use ($keyword) {
                      $q->where('name', 'like', "%{$keyword}%");
                  });
            }
        })
        ->limit(20)
        ->get();
    
    // Search categories
    $categories = Category::where(function($q) use ($keywords) {
            foreach($keywords as $keyword) {
                $q->orWhere('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            }
        })
        ->limit(10)
        ->get();
    
    // Search industries
    $industries = Industry::where(function($q) use ($keywords) {
            foreach($keywords as $keyword) {
                $q->orWhere('name', 'like', "%{$keyword}%");
            }
        })
        ->limit(10)
        ->get();
    
    // Search locations
    $locations = Location::where(function($q) use ($keywords) {
            foreach($keywords as $keyword) {
                $q->orWhere('city', 'like', "%{$keyword}%")
                  ->orWhere('state', 'like', "%{$keyword}%")
                  ->orWhere('country', 'like', "%{$keyword}%");
            }
        })
        ->limit(10)
        ->get();
    
    return view('search', compact('agencies', 'products', 'categories', 'industries', 'locations', 'query'));
});

Route::get('/requirements', function () {
    $requirements = \App\Models\Requirement::with(['industry', 'location'])
        ->where('status', 'open')
        ->latest()
        ->paginate(20);
    
    return view('requirements', compact('requirements'));
});

Route::get('/requirement/{id}', function ($id) {
    $requirement = \App\Models\Requirement::with(['industry', 'location', 'customer'])
        ->findOrFail($id);
    
    return view('requirement-detail', compact('requirement'));
});

Route::get('/requirement/{id}/submit-quotation', function ($id) {
    if (!Auth::check()) {
        return redirect('/login?redirect=' . urlencode('/requirement/' . $id . '/submit-quotation'));
    }
    
    if (Auth::user()->role !== 'agency') {
        return redirect('/requirements')->with('error', 'Only agencies can submit quotations.');
    }
    
    $requirement = \App\Models\Requirement::with(['industry', 'location', 'customer'])->findOrFail($id);
    return view('submit-quotation', compact('requirement'));
})->middleware('auth');

Route::post('/requirement/{id}/submit-quotation', function ($id) {
    if (!Auth::check() || Auth::user()->role !== 'agency') {
        return redirect('/requirements')->with('error', 'Only agencies can submit quotations.');
    }
    
    $validated = request()->validate([
        'proposal' => 'required|string',
        'estimated_budget' => 'nullable|numeric',
        'estimated_timeline' => 'nullable|string|max:255',
    ]);
    
    $agency = Auth::user()->agency;
    if (!$agency) {
        return redirect('/requirements')->with('error', 'Agency profile not found.');
    }
    
    \App\Models\Match::create([
        'requirement_id' => $id,
        'agency_id' => $agency->id,
        'proposal' => $validated['proposal'],
        'status' => 'pending',
    ]);
    
    return redirect('/requirements')->with('success', 'Quotation submitted successfully!');
})->middleware('auth');

Route::get('/software/category/{id}/{slug?}', function ($id, $slug = null) {
    $category = \App\Models\SoftwareCategory::findOrFail($id);
    
    $correctSlug = \Illuminate\Support\Str::slug($category->name);
    if ($slug !== $correctSlug) {
        return redirect('/software/category/' . $id . '/' . $correctSlug, 301);
    }
    
    $query = \App\Models\SoftwareProduct::with(['category', 'subcategory'])
        ->where('is_active', true)
        ->where('category_id', $id);
    
    if (request('pricing_model')) {
        $query->where('pricing_model', request('pricing_model'));
    }
    if (request('is_featured')) {
        $query->where('is_featured', true);
    }
    if (request('price_range')) {
        switch(request('price_range')) {
            case 'free':
                $query->where('price', 0);
                break;
            case 'under_50':
                $query->where('price', '>', 0)->where('price', '<=', 50);
                break;
            case '50_100':
                $query->whereBetween('price', [50, 100]);
                break;
            case 'over_100':
                $query->where('price', '>', 100);
                break;
        }
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'price_low':
            $query->orderBy('price', 'asc');
            break;
        case 'price_high':
            $query->orderBy('price', 'desc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $products = $query->paginate(20)->appends(request()->query());
    $categories = \App\Models\SoftwareCategory::orderBy('name')->get();
    $categoriesWithCount = \App\Models\SoftwareCategory::withCount('products')->orderBy('products_count', 'desc')->get();
    
    return view('products-category', compact('products', 'categories', 'categoriesWithCount', 'category'));
})->name('software.category');

Route::get('/software', function () {
    $query = \App\Models\SoftwareProduct::with(['category', 'subcategory'])->where('is_active', true);
    
    $selectedCategory = null;
    if (request('category_id')) {
        $selectedCategory = \App\Models\SoftwareCategory::find(request('category_id'));
        if ($selectedCategory) {
            return redirect('/software/category/' . $selectedCategory->id . '/' . \Illuminate\Support\Str::slug($selectedCategory->name), 301);
        }
        $query->where('category_id', request('category_id'));
    }
    if (request('pricing_model')) {
        $query->where('pricing_model', request('pricing_model'));
    }
    if (request('is_featured')) {
        $query->where('is_featured', true);
    }
    if (request('price_range')) {
        switch(request('price_range')) {
            case 'free':
                $query->where('price', 0);
                break;
            case 'under_50':
                $query->where('price', '>', 0)->where('price', '<=', 50);
                break;
            case '50_100':
                $query->whereBetween('price', [50, 100]);
                break;
            case 'over_100':
                $query->where('price', '>', 100);
                break;
        }
    }
    
    $sort = request('sort', 'latest');
    switch($sort) {
        case 'name':
            $query->orderBy('name', 'asc');
            break;
        case 'price_low':
            $query->orderBy('price', 'asc');
            break;
        case 'price_high':
            $query->orderBy('price', 'desc');
            break;
        default:
            $query->orderBy('created_at', 'desc');
    }
    
    $products = $query->paginate(20)->appends(request()->query());
    $categories = \App\Models\SoftwareCategory::orderBy('name')->get();
    $categoriesWithCount = \App\Models\SoftwareCategory::withCount('products')->orderBy('products_count', 'desc')->get();
    
    return view('products', compact('products', 'categories', 'categoriesWithCount', 'selectedCategory'));
})->name('software.index');

Route::get('/products', function () {
    return redirect('/software', 301);
});

Route::get('/software/{id}/{slug?}', function ($id, $slug = null) {
    $product = \App\Models\SoftwareProduct::with(['category', 'subcategory'])
        ->findOrFail($id);
    
    $correctSlug = \Illuminate\Support\Str::slug($product->name);
    if ($slug !== $correctSlug) {
        return redirect('/software/' . $id . '/' . $correctSlug, 301);
    }
    
    return view('product-detail', compact('product'));
})->name('software.show');

// Customer Dashboard
Route::middleware('auth')->group(function () {
    Route::get('/customer/dashboard', function () {
        if (!Auth::user()->customer) {
            return redirect('/')->with('error', 'Customer profile not found');
        }
        
        $customer = Auth::user()->customer;
        $projectsCount = \App\Models\Requirement::where('customer_id', $customer->id)->count();
        $proposalsCount = 0;
        $recentProjects = \App\Models\Requirement::where('customer_id', $customer->id)->latest()->take(5)->get();
        
        return view('customer-dashboard', compact('projectsCount', 'proposalsCount', 'recentProjects'));
    });
    
    Route::get('/customer/projects', function () {
        if (!Auth::user()->customer) {
            return redirect('/')->with('error', 'Customer profile not found');
        }
        
        $customer = Auth::user()->customer;
        $projects = \App\Models\Requirement::where('customer_id', $customer->id)->latest()->paginate(10);
        
        return view('customer-projects', compact('projects'));
    });
    
    Route::get('/customer/post-project', function () {
        if (!Auth::user()->customer) {
            return redirect('/')->with('error', 'Customer profile not found');
        }
        return view('customer-post-project');
    });
    
    Route::post('/customer/post-project', function () {
        if (!Auth::user()->customer) {
            return redirect('/')->with('error', 'Customer profile not found');
        }
        
        $validated = request()->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'nullable|numeric',
            'timeline' => 'nullable|string|max:255',
            'industry_id' => 'nullable|exists:industries,id',
            'location_id' => 'nullable|exists:locations,id',
        ]);
        
        $customer = Auth::user()->customer;
        
        \App\Models\Requirement::create([
            'customer_id' => $customer->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'budget' => $validated['budget'],
            'timeline' => $validated['timeline'],
            'industry_id' => $validated['industry_id'],
            'location_id' => $validated['location_id'],
            'status' => 'open',
        ]);
        
        return redirect('/customer/projects')->with('success', 'Project posted successfully!');
    });
    
    Route::get('/agency/dashboard', function () {
        if (!Auth::user()->agency) {
            return redirect('/')->with('error', 'Agency profile not found');
        }
        return view('agency-dashboard');
    });
    
    Route::get('/profile', function () {
        return view('profile');
    });
    
    Route::post('/profile', function () {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6|confirmed',
            'company_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);
        
        $user = Auth::user();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        
        $user->save();
        
        if ($user->role === 'customer' && $user->customer) {
            $user->customer->update([
                'company_name' => $validated['company_name'],
                'phone' => $validated['phone'],
            ]);
        }
        
        return redirect('/profile')->with('success', 'Profile updated successfully!');
    });
});
