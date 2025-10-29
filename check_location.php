<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Checking for 'Bur Dubai' or 'Dubai' locations:\n\n";
$locations = App\Models\Location::where('city', 'like', '%Dubai%')->get(['id', 'city', 'country']);
foreach($locations as $loc) {
    $slug = Illuminate\Support\Str::slug($loc->city . '-' . $loc->country);
    echo "ID: {$loc->id} | City: {$loc->city}, {$loc->country} | Slug: {$slug}\n";
}

echo "\n\nChecking for 'Digital Marketing' category:\n\n";
$categories = App\Models\Category::where('name', 'like', '%Digital Marketing%')->get(['id', 'name']);
foreach($categories as $cat) {
    $slug = Illuminate\Support\Str::slug($cat->name);
    echo "ID: {$cat->id} | Name: {$cat->name} | Slug: {$slug}\n";
}

echo "\n\nChecking agencies in Dubai with Digital Marketing:\n\n";
$dubaiLocations = App\Models\Location::where('city', 'like', '%Dubai%')->pluck('id');
$agencies = App\Models\Agency::whereIn('location_id', $dubaiLocations)
    ->where('is_approved', true)
    ->where('service_categories', 'like', '%Digital Marketing%')
    ->get(['id', 'name', 'location_id']);
echo "Found " . $agencies->count() . " agencies\n";
foreach($agencies as $agency) {
    echo "- {$agency->name} (Location ID: {$agency->location_id})\n";
}
