<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Customer;
use App\Models\Agency;
use Illuminate\Support\Facades\Hash;

try {
    // Admin User
    $admin = User::firstOrCreate(
        ['email' => 'admin@agencynetwork.org'],
        [
            'name' => 'Admin User',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]
    );
    echo "✓ Admin user created/exists: {$admin->email}\n";

    // Data Manager
    $manager = User::firstOrCreate(
        ['email' => 'manager@agencynetwork.org'],
        [
            'name' => 'Data Manager',
            'password' => Hash::make('manager123'),
            'role' => 'data_manager',
        ]
    );
    echo "✓ Data Manager created/exists: {$manager->email}\n";

    // Agency User
    $agencyUser = User::firstOrCreate(
        ['email' => 'agency@example.com'],
        [
            'name' => 'Test Agency',
            'password' => Hash::make('agency123'),
            'role' => 'agency',
        ]
    );
    
    if ($agencyUser->wasRecentlyCreated || !$agencyUser->agency) {
        $location = \App\Models\Location::first();
        $industry = \App\Models\Industry::first();
        
        Agency::firstOrCreate(
            ['user_id' => $agencyUser->id],
            [
                'name' => 'Test Agency',
                'location_id' => $location ? $location->id : null,
                'industry_id' => $industry ? $industry->id : null,
                'is_approved' => true,
            ]
        );
    }
    echo "✓ Agency user created/exists: {$agencyUser->email}\n";

    // Customer User
    $customerUser = User::firstOrCreate(
        ['email' => 'customer@example.com'],
        [
            'name' => 'Test Customer',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
        ]
    );
    
    if (!$customerUser->customer) {
        $industry = \App\Models\Industry::first();
        Customer::create([
            'user_id' => $customerUser->id,
            'company_name' => 'Test Company',
            'phone' => '1234567890',
            'industry_id' => $industry ? $industry->id : null,
        ]);
    }
    echo "✓ Customer user created/exists: {$customerUser->email}\n";

    echo "\n✅ All test users created successfully!\n";
    echo "\nYou can now login with:\n";
    echo "- admin@agencynetwork.org / admin123\n";
    echo "- manager@agencynetwork.org / manager123\n";
    echo "- agency@example.com / agency123\n";
    echo "- customer@example.com / customer123\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
