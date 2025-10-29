<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$category_slug = 'digital-marketing';
$location_slug = 'bur-dubai-uae';

echo "Testing URL: /best-{$category_slug}-agencies-in-{$location_slug}\n\n";

// Find category
$categories = App\Models\Category::all();
$category = null;
foreach ($categories as $cat) {
    if (Illuminate\Support\Str::slug($cat->name) === $category_slug) {
        $category = $cat;
        break;
    }
}

if ($category) {
    echo "✓ Category found: {$category->name} (ID: {$category->id})\n";
} else {
    echo "✗ Category NOT found for slug: {$category_slug}\n";
}

// Find location
$locations = App\Models\Location::all();
$location = null;
foreach ($locations as $loc) {
    $locSlug = Illuminate\Support\Str::slug($loc->city . '-' . $loc->country);
    if ($locSlug === $location_slug) {
        $location = $loc;
        break;
    }
}

if ($location) {
    echo "✓ Location found: {$location->city}, {$location->country} (ID: {$location->id})\n";
} else {
    echo "✗ Location NOT found for slug: {$location_slug}\n";
    echo "\nAvailable Dubai locations:\n";
    $dubaiLocs = App\Models\Location::where('city', 'like', '%Dubai%')->get();
    foreach($dubaiLocs as $loc) {
        $slug = Illuminate\Support\Str::slug($loc->city . '-' . $loc->country);
        echo "  - {$loc->city}, {$loc->country} => {$slug}\n";
    }
}

if ($category && $location) {
    $count = App\Models\Agency::where('is_approved', true)
        ->where('location_id', $location->id)
        ->where('service_categories', 'like', '%' . $category->name . '%')
        ->count();
    echo "\n✓ Found {$count} agencies matching criteria\n";
}
