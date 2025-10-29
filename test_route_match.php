<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

$url = '/best-digital-marketing-agencies-in-bur-dubai-uae';
echo "Testing URL: {$url}\n\n";

// Test route matching
$request = Illuminate\Http\Request::create($url, 'GET');
try {
    $route = app('router')->getRoutes()->match($request);
    echo "✓ Route matched!\n";
    echo "Route name: " . ($route->getName() ?? 'unnamed') . "\n";
    echo "Route URI: " . $route->uri() . "\n";
    echo "Parameters: " . json_encode($route->parameters()) . "\n";
} catch (Exception $e) {
    echo "✗ Route NOT matched\n";
    echo "Error: " . $e->getMessage() . "\n";
}
