<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agency;
use App\Models\Location;
use App\Models\Industry;
use App\Models\Category;
use App\Models\SoftwareProduct;
use App\Models\SoftwareCategory;
use App\Models\SoftwareSubcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ComprehensiveDataSeeder extends Seeder
{
    public function run(): void
    {
        // 50 Industries
        $industries = [
            'Technology & Software', 'E-Commerce & Retail', 'Healthcare & Medical', 'Finance & Banking', 'Real Estate',
            'Food & Beverage', 'Travel & Tourism', 'Education & E-Learning', 'Media & Entertainment', 'Automotive',
            'Manufacturing', 'Logistics & Supply Chain', 'Telecommunications', 'Energy & Utilities', 'Agriculture',
            'Construction', 'Insurance', 'Legal Services', 'Consulting', 'Human Resources',
            'Marketing & Advertising', 'Hospitality', 'Sports & Fitness', 'Fashion & Apparel', 'Beauty & Cosmetics',
            'Pharmaceuticals', 'Biotechnology', 'Aerospace & Defense', 'Mining', 'Chemicals',
            'Textiles', 'Publishing', 'Gaming', 'Music', 'Film & Video Production',
            'Architecture', 'Interior Design', 'Event Management', 'Security Services', 'Cleaning Services',
            'Transportation', 'Warehousing', 'Import & Export', 'Wholesale', 'Retail Chain',
            'Franchise', 'Non-Profit', 'Government', 'Research & Development', 'Environmental Services'
        ];

        $industryIds = [];
        foreach ($industries as $ind) {
            $existing = Industry::where('name', $ind)->first();
            if ($existing) {
                $industryIds[] = $existing->id;
            } else {
                $industryIds[] = Industry::create(['name' => $ind])->id;
            }
        }

        // 50 Software Categories
        $categories = [
            'CRM Software', 'Project Management', 'Accounting & Finance', 'HR & Payroll', 'Marketing Automation',
            'Sales Tools', 'Customer Support', 'Analytics & BI', 'Collaboration Tools', 'Communication',
            'Document Management', 'Inventory Management', 'E-Commerce Platforms', 'Content Management', 'Learning Management',
            'ERP Systems', 'Supply Chain Management', 'Warehouse Management', 'Point of Sale', 'Booking Systems',
            'Scheduling Software', 'Time Tracking', 'Expense Management', 'Invoicing', 'Payment Processing',
            'Security Software', 'Backup & Recovery', 'Monitoring Tools', 'DevOps Tools', 'Testing Tools',
            'Design Software', 'Video Editing', 'Audio Production', 'CAD Software', '3D Modeling',
            'Email Marketing', 'Social Media Management', 'SEO Tools', 'Advertising Platforms', 'Survey Tools',
            'Form Builders', 'Landing Page Builders', 'Website Builders', 'Mobile App Builders', 'Database Management',
            'API Management', 'Cloud Storage', 'File Sharing', 'VPN Services', 'Antivirus Software'
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $existing = SoftwareCategory::where('name', $cat)->first();
            if ($existing) {
                $categoryIds[] = $existing->id;
            } else {
                $categoryIds[] = SoftwareCategory::create(['name' => $cat, 'description' => $cat . ' solutions'])->id;
            }
        }

        // 10 products per category (500 total)
        $productTemplates = [
            'Pro', 'Plus', 'Enterprise', 'Cloud', 'Suite', 'Hub', 'Master', 'Manager', 'Flow', 'Connect'
        ];

        foreach ($categoryIds as $catId) {
            $category = SoftwareCategory::find($catId);
            foreach ($productTemplates as $template) {
                SoftwareProduct::create([
                    'name' => $category->name . ' ' . $template,
                    'description' => 'Professional ' . $category->name . ' solution for modern businesses',
                    'category_id' => $catId,
                    'vendor' => ['TechCorp', 'SoftwareCo', 'CloudSystems', 'DataSolutions', 'InnovateTech'][rand(0, 4)],
                    'website' => 'https://www.example.com',
                    'price' => [0, 9.99, 19.99, 29.99, 49.99, 99.99, 199.99][rand(0, 6)],
                    'pricing_model' => ['Free', 'Monthly', 'Yearly', 'Per user/month'][rand(0, 3)],
                    'features' => ['Cloud-based', 'Mobile App', 'Analytics', 'Integration'],
                    'is_featured' => rand(0, 10) > 8,
                ]);
            }
        }

        $locations = Location::all();
        $allCategories = Category::pluck('name')->toArray();

        // 50 Agencies with industry and service category mapping
        $agencyNames = [
            'Digital Innovators', 'Tech Solutions Pro', 'Creative Minds Agency', 'Web Wizards', 'Code Crafters',
            'Design Studio Plus', 'Marketing Masters', 'App Developers Inc', 'Cloud Solutions', 'Data Analytics Pro',
            'Mobile First Agency', 'Brand Builders', 'SEO Experts', 'UI/UX Designers', 'Full Stack Solutions',
            'Agile Development', 'Smart Systems', 'Digital Marketing Hub', 'Software Engineers', 'Tech Innovators',
            'Creative Solutions', 'Web Development Co', 'App Masters', 'Design Thinking', 'Marketing Gurus',
            'Code Factory', 'Digital Transformation', 'Tech Consultants', 'Innovation Lab', 'Software Studio',
            'Digital Agency Pro', 'Tech Partners', 'Creative Hub', 'Development Team', 'Marketing Solutions',
            'Design Agency', 'Web Experts', 'Mobile Solutions', 'Tech Creators', 'Digital Experts',
            'Software Developers', 'Marketing Agency', 'Design Masters', 'Tech Studio', 'Digital Solutions',
            'Web Agency', 'App Studio', 'Creative Agency', 'Tech Professionals', 'Digital Partners'
        ];

        foreach ($agencyNames as $index => $name) {
            $user = User::create([
                'name' => $name,
                'email' => 'agency' . ($index + 100) . '@example.com',
                'password' => Hash::make('password'),
                'role' => 'agency',
                'is_active' => true,
            ]);

            $randomCategories = !empty($allCategories) ? array_rand(array_flip($allCategories), min(3, count($allCategories))) : [];
            $randomCategories = is_array($randomCategories) ? $randomCategories : [$randomCategories];

            Agency::create([
                'id' => $user->id,
                'name' => $name,
                'description' => 'Leading agency specializing in digital solutions, software development, and innovative technology services.',
                'industry_id' => $industryIds[array_rand($industryIds)],
                'location_id' => $locations->random()->id,
                'services_offered' => 'Web Development, Mobile Apps, Digital Marketing, UI/UX Design, Consulting',
                'service_categories' => $randomCategories,
                'is_approved' => true,
                'founded_year' => rand(2010, 2023),
                'company_size' => ['10-20', '20-50', '50-100', '100-200', '200+'][rand(0, 4)],
                'years_experience' => rand(3, 14),
            ]);
        }
    }
}
