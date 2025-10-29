<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Location;

$locations = [
    // Singapore Regions
    ['city' => 'Central Region', 'state' => 'Central', 'country' => 'Singapore'],
    ['city' => 'East Region', 'state' => 'East', 'country' => 'Singapore'],
    ['city' => 'North Region', 'state' => 'North', 'country' => 'Singapore'],
    ['city' => 'North-East Region', 'state' => 'North-East', 'country' => 'Singapore'],
    ['city' => 'West Region', 'state' => 'West', 'country' => 'Singapore'],
    
    // Dubai and its regions
    ['city' => 'Dubai', 'state' => 'Dubai', 'country' => 'UAE'],
    ['city' => 'Deira', 'state' => 'Dubai', 'country' => 'UAE'],
    ['city' => 'Bur Dubai', 'state' => 'Dubai', 'country' => 'UAE'],
    ['city' => 'Jumeirah', 'state' => 'Dubai', 'country' => 'UAE'],
    ['city' => 'Dubai Marina', 'state' => 'Dubai', 'country' => 'UAE'],
    ['city' => 'Downtown Dubai', 'state' => 'Dubai', 'country' => 'UAE'],
    ['city' => 'Business Bay', 'state' => 'Dubai', 'country' => 'UAE'],
];

foreach($locations as $loc) {
    Location::firstOrCreate(
        ['city' => $loc['city'], 'country' => $loc['country']], 
        $loc
    );
    echo "Added: {$loc['city']}, {$loc['country']}\n";
}

echo "\nAll locations added successfully!\n";
