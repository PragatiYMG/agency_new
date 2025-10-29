<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Location;

$locations = [
    // Australia - Top Cities
    ['city' => 'Sydney', 'state' => 'New South Wales', 'country' => 'Australia'],
    ['city' => 'Melbourne', 'state' => 'Victoria', 'country' => 'Australia'],
    ['city' => 'Brisbane', 'state' => 'Queensland', 'country' => 'Australia'],
    ['city' => 'Perth', 'state' => 'Western Australia', 'country' => 'Australia'],
    ['city' => 'Adelaide', 'state' => 'South Australia', 'country' => 'Australia'],
    ['city' => 'Gold Coast', 'state' => 'Queensland', 'country' => 'Australia'],
    ['city' => 'Canberra', 'state' => 'Australian Capital Territory', 'country' => 'Australia'],
    ['city' => 'Newcastle', 'state' => 'New South Wales', 'country' => 'Australia'],
    ['city' => 'Wollongong', 'state' => 'New South Wales', 'country' => 'Australia'],
    ['city' => 'Hobart', 'state' => 'Tasmania', 'country' => 'Australia'],
];

foreach($locations as $loc) {
    Location::firstOrCreate(
        ['city' => $loc['city'], 'country' => $loc['country']], 
        $loc
    );
    echo "Added: {$loc['city']}, {$loc['country']}\n";
}

echo "\nAll Australian cities added successfully!\n";
