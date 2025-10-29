<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class AgencyServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Design' => [
                'UI/UX Design',
                'Graphic Design',
                'Brand Identity Design',
                'Web Design',
                'Mobile App Design',
                'Product Design',
                'Logo Design',
                'Print Design',
                'Packaging Design',
                'Illustration',
                'Copywriting',
                'Content Creation',
                'Creative Strategy',
                'Art Direction',
                'Storyboarding',
                'Animation',
                '3D Modeling',
                'Motion Graphics',
                'Interactive Design',
                'Experiential Design',
            ],
            'Software Development' => [
                'Web Development',
                'Mobile App Development',
                'Custom Software Development',
                'E-Commerce Development',
                'API Development',
                'Cloud Solutions',
                'DevOps Services',
                'Quality Assurance & Testing',
                'Maintenance & Support',
                'Legacy System Modernization',
            ],
            'Digital Marketing' => [
                'SEO Services',
                'SEM/PPC Advertising',
                'Social Media Marketing',
                'Content Marketing',
                'Email Marketing',
                'Influencer Marketing',
                'Affiliate Marketing',
                'Marketing Automation',
                'Conversion Rate Optimization',
                'Analytics & Reporting',
            ],
            'Marketing' => [
                'Brand Strategy',
                'Market Research',
                'Marketing Strategy',
                'Product Marketing',
                'Growth Marketing',
                'Performance Marketing',
                'Event Marketing',
                'Field Marketing',
                'Partner Marketing',
                'Account-Based Marketing',
            ],
            'Consulting' => [
                'Business Strategy',
                'Digital Transformation',
                'IT Consulting',
                'Management Consulting',
                'Technology Consulting',
                'Process Optimization',
                'Change Management',
                'Risk Management',
                'Financial Consulting',
                'Operations Consulting',
            ],
            'Advertising' => [
                'Display Advertising',
                'Video Advertising',
                'Social Media Advertising',
                'Search Advertising',
                'Native Advertising',
                'Programmatic Advertising',
                'Mobile Advertising',
                'Out-of-Home Advertising',
                'TV & Radio Advertising',
                'Print Advertising',
            ],
            'Public Relations' => [
                'Media Relations',
                'Crisis Management',
                'Corporate Communications',
                'Press Release Writing',
                'Event PR',
                'Influencer Relations',
                'Reputation Management',
                'Internal Communications',
                'Investor Relations',
                'Community Relations',
            ],

            'Photo & Video' => [
                'Photography',
                'Videography',
                'Video Production',
                'Video Editing',
                'Commercial Photography',
                'Product Photography',
                'Event Photography',
                'Drone Photography',
                'Post-Production',
                'Live Streaming',
            ],

        ];

        foreach ($categories as $categoryName => $subcategories) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['description' => $categoryName . ' services']
            );

            foreach ($subcategories as $subcategoryName) {
                Subcategory::firstOrCreate(
                    ['name' => $subcategoryName, 'category_id' => $category->id],
                    ['description' => $subcategoryName . ' services']
                );
            }
        }
    }
}
