<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Industry;
use App\Models\Location;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Industries
        $tech = Industry::create(['name' => 'Technology & Software']);
        Industry::create(['name' => 'SaaS', 'parent_id' => $tech->id]);
        Industry::create(['name' => 'IT Services', 'parent_id' => $tech->id]);
        
        $ecommerce = Industry::create(['name' => 'E-Commerce & Retail']);
        Industry::create(['name' => 'Online Stores', 'parent_id' => $ecommerce->id]);
        
        $healthcare = Industry::create(['name' => 'Healthcare & Wellness']);
        Industry::create(['name' => 'Hospitals & Clinics', 'parent_id' => $healthcare->id]);
        
        $finance = Industry::create(['name' => 'Finance & Fintech']);
        Industry::create(['name' => 'Banking & Insurance', 'parent_id' => $finance->id]);

        // Locations
        Location::create(['city' => 'New York', 'state' => 'NY', 'country' => 'USA', 'latitude' => 40.7128, 'longitude' => -74.0060]);
        Location::create(['city' => 'London', 'country' => 'UK', 'latitude' => 51.5074, 'longitude' => -0.1278]);
        Location::create(['city' => 'San Francisco', 'state' => 'CA', 'country' => 'USA', 'latitude' => 37.7749, 'longitude' => -122.4194]);
        Location::create(['city' => 'Mumbai', 'state' => 'Maharashtra', 'country' => 'India', 'latitude' => 19.0760, 'longitude' => 72.8777]);
        Location::create(['city' => 'Singapore', 'country' => 'Singapore', 'latitude' => 1.3521, 'longitude' => 103.8198]);

        // Categories
        Category::create(['name' => 'Software Development']);
        Category::create(['name' => 'Digital Marketing']);
        Category::create(['name' => 'Consulting']);
        Category::create(['name' => 'Design Services']);
    }
}
