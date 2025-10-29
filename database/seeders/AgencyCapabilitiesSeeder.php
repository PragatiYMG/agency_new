<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Category;
use Illuminate\Database\Seeder;

class AgencyCapabilitiesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('name')->toArray();
        
        $techCapabilities = [
            ['React', 'Node.js', 'TypeScript'],
            ['Python', 'Django', 'Flask'],
            ['PHP', 'Laravel', 'WordPress'],
            ['Java', 'Spring Boot', 'Microservices'],
            ['Angular', 'Vue.js', 'Next.js'],
        ];

        $industryCapabilities = [
            ['Healthcare', 'Telemedicine', 'Medical Records'],
            ['Finance', 'Banking', 'Insurance'],
            ['E-Commerce', 'Retail', 'Fashion'],
            ['Education', 'E-Learning', 'EdTech'],
            ['Real Estate', 'Property Management'],
        ];

        $techStack = [
            ['AWS', 'Docker', 'Kubernetes'],
            ['Azure', 'MongoDB', 'Redis'],
            ['Google Cloud', 'PostgreSQL', 'MySQL'],
            ['Firebase', 'GraphQL', 'REST API'],
            ['Jenkins', 'GitLab CI', 'Terraform'],
        ];

        $businessFunctions = [
            ['CRM', 'Sales Automation', 'Lead Management'],
            ['ERP', 'Inventory Management', 'Supply Chain'],
            ['HR Management', 'Payroll', 'Recruitment'],
            ['Project Management', 'Task Tracking', 'Collaboration'],
            ['Analytics', 'Reporting', 'Dashboards'],
        ];

        $agencies = Agency::all();
        
        foreach ($agencies as $agency) {
            $randomCategories = array_rand(array_flip($categories), min(3, count($categories)));
            $randomCategories = is_array($randomCategories) ? $randomCategories : [$randomCategories];
            
            $agency->update([
                'service_categories' => $randomCategories,
                'tech_capabilities' => $techCapabilities[array_rand($techCapabilities)],
                'industry_capabilities' => $industryCapabilities[array_rand($industryCapabilities)],
                'tech_stack' => $techStack[array_rand($techStack)],
                'business_functions' => $businessFunctions[array_rand($businessFunctions)],
            ]);
        }
    }
}
