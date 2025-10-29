<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$urls = [
    '/best-consulting-agencies-in-thane-india',
    '/best-digital-marketing-agencies-in-dubai-uae',
    '/best-digital-marketing-agencies-in-bur-dubai-uae',
];

foreach ($urls as $url) {
    echo "Testing: {$url}\n";
    $request = Illuminate\Http\Request::create($url, 'GET');
    try {
        $route = app('router')->getRoutes()->match($request);
        echo "  ✓ Matched: " . $route->uri() . "\n";
    } catch (Exception $e) {
        echo "  ✗ Not matched\n";
    }
    echo "\n";
}
