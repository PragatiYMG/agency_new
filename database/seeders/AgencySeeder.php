<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agency;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgencySeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('name')->toArray();
        
        $user = User::create([
            'name' => 'Tech Solutions Inc',
            'email' => 'agency@techsolutions.com',
            'password' => Hash::make('password'),
            'role' => 'agency',
            'is_active' => true,
        ]);

        $cats1 = !empty($categories) ? array_slice($categories, 0, min(3, count($categories))) : [];
        
        Agency::create([
            'id' => $user->id,
            'name' => 'Tech Solutions Inc',
            'description' => 'Leading software development agency specializing in web and mobile applications. We deliver innovative solutions for businesses of all sizes.',
            'industry_id' => 1,
            'location_id' => 1,
            'services_offered' => 'Web Development, Mobile Apps, Cloud Solutions, AI Integration',
            'service_categories' => $cats1,
            'is_approved' => true,
            'founded_year' => 2015,
            'company_size' => '50-100',
            'years_experience' => 9,
        ]);

        $user2 = User::create([
            'name' => 'Digital Marketing Pro',
            'email' => 'agency@digitalmarketing.com',
            'password' => Hash::make('password'),
            'role' => 'agency',
            'is_active' => true,
        ]);

        $cats2 = !empty($categories) ? array_slice($categories, 3, min(3, count($categories) - 3)) : [];
        
        Agency::create([
            'id' => $user2->id,
            'name' => 'Digital Marketing Pro',
            'description' => 'Full-service digital marketing agency helping brands grow online through SEO, social media, and content marketing.',
            'industry_id' => 2,
            'location_id' => 2,
            'services_offered' => 'SEO, Social Media Marketing, Content Creation, PPC Advertising',
            'service_categories' => $cats2,
            'is_approved' => true,
            'founded_year' => 2018,
            'company_size' => '20-50',
            'years_experience' => 6,
        ]);
    }
}
