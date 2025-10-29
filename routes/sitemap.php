<?php

use Illuminate\Support\Facades\Route;
use App\Models\Agency;
use App\Models\Industry;
use App\Models\Location;
use App\Models\SoftwareProduct;

Route::get('/sitemap.xml', function () {
    $agencies = Agency::where('is_approved', true)->get();
    $industries = Industry::all();
    $locations = Location::all();
    $products = SoftwareProduct::where('is_active', true)->get();
    
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    
    // Homepage
    $xml .= '<url><loc>' . url('/') . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
    
    // Static pages
    $xml .= '<url><loc>' . url('/agencies') . '</loc><changefreq>daily</changefreq><priority>0.9</priority></url>';
    $xml .= '<url><loc>' . url('/products') . '</loc><changefreq>daily</changefreq><priority>0.9</priority></url>';
    $xml .= '<url><loc>' . url('/industries') . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    $xml .= '<url><loc>' . url('/locations') . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    
    // Agencies
    foreach ($agencies as $agency) {
        $slug = \Illuminate\Support\Str::slug($agency->name);
        $xml .= '<url><loc>' . url("/agency/{$agency->id}/{$slug}") . '</loc><changefreq>weekly</changefreq><priority>0.7</priority></url>';
    }
    
    // Industries
    foreach ($industries as $industry) {
        $slug = \Illuminate\Support\Str::slug($industry->name);
        $xml .= '<url><loc>' . url("/industry/{$industry->id}/{$slug}") . '</loc><changefreq>weekly</changefreq><priority>0.6</priority></url>';
    }
    
    // Locations
    foreach ($locations as $location) {
        $slug = \Illuminate\Support\Str::slug($location->city . '-' . $location->country);
        $xml .= '<url><loc>' . url("/location/{$location->id}/{$slug}") . '</loc><changefreq>weekly</changefreq><priority>0.6</priority></url>';
    }
    
    // Products
    foreach ($products as $product) {
        $slug = \Illuminate\Support\Str::slug($product->name);
        $xml .= '<url><loc>' . url("/software/{$product->id}/{$slug}") . '</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';
    }
    
    $xml .= '</urlset>';
    
    return response($xml, 200)->header('Content-Type', 'application/xml');
});
