<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Requirement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerRequirementSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::firstOrCreate(
            ['email' => 'john@example.com'],
            [
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        if (!Customer::find($user1->id)) {
            Customer::insert([
                'id' => $user1->id,
                'name' => 'John Smith',
                'company' => 'ABC Corp',
                'contact_info' => json_encode(['phone' => '+1-555-0100', 'email' => 'john@example.com']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $customer1 = Customer::find($user1->id);

        Requirement::create([
            'customer_id' => $customer1->id,
            'title' => 'E-commerce Website Development',
            'description' => 'Looking for an experienced agency to build a modern e-commerce platform with payment integration, inventory management, and mobile responsiveness.',
            'industry_id' => 1,
            'location_id' => 1,
            'budget' => 50000,
            'timeline' => '3-4 months',
            'status' => 'open',
        ]);

        $user2 = User::firstOrCreate(
            ['email' => 'sarah@example.com'],
            [
            'name' => 'Sarah Johnson',
            'email' => 'sarah@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        if (!Customer::find($user2->id)) {
            Customer::insert([
                'id' => $user2->id,
                'name' => 'Sarah Johnson',
                'company' => 'Tech Startup Inc',
                'contact_info' => json_encode(['phone' => '+1-555-0200', 'email' => 'sarah@example.com']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $customer2 = Customer::find($user2->id);

        Requirement::create([
            'customer_id' => $customer2->id,
            'title' => 'Mobile App Development - iOS & Android',
            'description' => 'Need a cross-platform mobile application for food delivery service. Must include real-time tracking, payment gateway, and user reviews.',
            'industry_id' => 2,
            'location_id' => 3,
            'budget' => 75000,
            'timeline' => '6 months',
            'status' => 'open',
        ]);

        Requirement::create([
            'customer_id' => $customer2->id,
            'title' => 'Digital Marketing Campaign',
            'description' => 'Seeking a digital marketing agency for a 6-month campaign including SEO, social media marketing, and content creation.',
            'industry_id' => 1,
            'location_id' => 2,
            'budget' => 30000,
            'timeline' => '6 months',
            'status' => 'open',
        ]);
    }
}
