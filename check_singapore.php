<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$location = App\Models\Location::find(5);
if ($location) {
    echo "Location ID 5: {$location->city}, {$location->country}\n\n";
    
    // Get all categories with agencies in Singapore
    $agencies = App\Models\Agency::where('location_id', 5)->where('is_approved', true)->get();
    echo "Total agencies: " . $agencies->count() . "\n\n";
    
    $usedCategories = [];
    foreach($agencies as $agency) {
        if($agency->service_categories && is_array($agency->service_categories)) {
            foreach($agency->service_categories as $cat) {
                $usedCategories[] = $cat;
            }
        }
    }
    
    $categoryCounts = array_count_values($usedCategories);
    arsort($categoryCounts);
    
    echo "Categories with agency count:\n";
    foreach($categoryCounts as $catName => $count) {
        $slug = Illuminate\Support\Str::slug($catName);
        $url = "/best-{$slug}-agencies-in-singapore-singapore";
        echo "  - {$catName}: {$count} agencies => {$url}\n";
    }
} else {
    echo "Location ID 5 not found\n";
}
