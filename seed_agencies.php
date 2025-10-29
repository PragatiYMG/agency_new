<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Agency;
use App\Models\Category;
use App\Models\Location;
use App\Models\Industry;

try {
    $categories = Category::all();
    $locations = Location::all();
    $industries = Industry::all();
    
    if ($categories->isEmpty() || $locations->isEmpty() || $industries->isEmpty()) {
        echo "❌ Please ensure categories, locations, and industries exist first\n";
        exit;
    }
    
    $agencyNames = [
        'Digital Solutions', 'Creative Studio', 'Tech Innovators', 'Marketing Pros',
        'Design Masters', 'Web Experts', 'Brand Builders', 'Growth Agency',
        'Strategy Partners', 'Development Hub', 'Media Group', 'Consulting Firm',
        'Innovation Lab', 'Digital Craft', 'Smart Solutions', 'Elite Agency'
    ];
    
    $count = 0;
    
    foreach ($categories as $category) {
        foreach ($locations as $location) {
            $existing = Agency::where('is_approved', true)
                ->where('location_id', $location->id)
                ->whereJsonContains('service_categories', $category->name)
                ->count();
            
            $needed = max(0, 6 - $existing);
            
            for ($i = 0; $i < $needed; $i++) {
                $name = $agencyNames[array_rand($agencyNames)] . ' ' . $location->city;
                $industry = $industries->random();
                $email = strtolower(str_replace(' ', '', $name)) . rand(1000, 9999) . '@example.com';
                
                $user = \App\Models\User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => bcrypt('password123'),
                    'role' => 'agency',
                ]);
                
                Agency::create([
                    'user_id' => $user->id,
                    'name' => $name,
                    'location_id' => $location->id,
                    'industry_id' => $industry->id,
                    'service_categories' => [$category->name],
                    'is_approved' => true,
                    'description' => "Professional {$category->name} services in {$location->city}",
                    'company_size' => ['1-10', '11-50', '51-200'][rand(0, 2)],
                    'founded_year' => rand(2010, 2023),
                ]);
                $count++;
            }
        }
    }
    
    echo "✅ Created {$count} agencies\n";
    echo "All category-location combinations now have at least 6 agencies\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
