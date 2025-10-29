<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agency;
use App\Models\Location;
use App\Models\Industry;
use App\Models\SoftwareProduct;
use App\Models\SoftwareCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LargeDataSeeder extends Seeder
{
    public function run(): void
    {
        // Indian Cities
        $cities = [
            ['Mumbai', 'Maharashtra', 19.0760, 72.8777],
            ['Delhi', 'Delhi', 28.7041, 77.1025],
            ['Bangalore', 'Karnataka', 12.9716, 77.5946],
            ['Hyderabad', 'Telangana', 17.3850, 78.4867],
            ['Chennai', 'Tamil Nadu', 13.0827, 80.2707],
            ['Kolkata', 'West Bengal', 22.5726, 88.3639],
            ['Pune', 'Maharashtra', 18.5204, 73.8567],
            ['Ahmedabad', 'Gujarat', 23.0225, 72.5714],
            ['Jaipur', 'Rajasthan', 26.9124, 75.7873],
            ['Surat', 'Gujarat', 21.1702, 72.8311],
            ['Lucknow', 'Uttar Pradesh', 26.8467, 80.9462],
            ['Kanpur', 'Uttar Pradesh', 26.4499, 80.3319],
            ['Nagpur', 'Maharashtra', 21.1458, 79.0882],
            ['Indore', 'Madhya Pradesh', 22.7196, 75.8577],
            ['Thane', 'Maharashtra', 19.2183, 72.9781],
            ['Bhopal', 'Madhya Pradesh', 23.2599, 77.4126],
            ['Visakhapatnam', 'Andhra Pradesh', 17.6868, 83.2185],
            ['Patna', 'Bihar', 25.5941, 85.1376],
            ['Vadodara', 'Gujarat', 22.3072, 73.1812],
            ['Ghaziabad', 'Uttar Pradesh', 28.6692, 77.4538],
        ];

        foreach ($cities as $city) {
            Location::create([
                'city' => $city[0],
                'state' => $city[1],
                'country' => 'India',
                'latitude' => $city[2],
                'longitude' => $city[3],
            ]);
        }

        $industries = Industry::all();
        $locations = Location::all();

        // 50 Agencies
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
                'email' => 'agency' . ($index + 3) . '@example.com',
                'password' => Hash::make('password'),
                'role' => 'agency',
                'is_active' => true,
            ]);

            Agency::insert([
                'id' => $user->id,
                'name' => $name,
                'description' => 'Leading agency specializing in digital solutions, software development, and innovative technology services for businesses.',
                'industry_id' => $industries->random()->id,
                'location_id' => $locations->random()->id,
                'services_offered' => 'Web Development, Mobile Apps, Digital Marketing, UI/UX Design',
                'is_approved' => true,
                'founded_year' => rand(2010, 2023),
                'company_size' => ['10-20', '20-50', '50-100', '100-200'][rand(0, 3)],
                'years_experience' => rand(3, 14),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 50 Software Products
        $categories = SoftwareCategory::all();
        $productNames = [
            'ProjectFlow', 'TaskMaster Pro', 'CloudSync', 'DataVault', 'TeamConnect',
            'WorkHub', 'SmartCRM', 'SalesForce Pro', 'MarketingHub', 'AnalyticsPro',
            'InvoiceEasy', 'PayrollMaster', 'HRManage', 'TimeTracker', 'ExpenseManager',
            'DocumentFlow', 'CollabSpace', 'MeetingRoom', 'ChatConnect', 'EmailPro',
            'SecurityGuard', 'BackupPro', 'MonitoringHub', 'LogAnalyzer', 'PerformanceTracker',
            'InventoryPro', 'OrderManager', 'ShippingHub', 'WarehouseFlow', 'SupplyChain',
            'CustomerHub', 'SupportDesk', 'TicketMaster', 'LiveChat Pro', 'FeedbackLoop',
            'ContentHub', 'MediaManager', 'AssetLibrary', 'DesignStudio', 'VideoEditor',
            'CodeReview', 'GitFlow', 'DeployMaster', 'TestingHub', 'BugTracker',
            'LearningHub', 'TrainingPro', 'KnowledgeBase', 'WikiFlow', 'DocumentPro'
        ];

        foreach ($productNames as $index => $name) {
            SoftwareProduct::create([
                'name' => $name,
                'description' => 'Powerful software solution designed to streamline business operations and boost productivity.',
                'category_id' => $categories->random()->id,
                'vendor' => ['TechCorp', 'SoftwareCo', 'CloudSystems', 'DataSolutions', 'InnovateTech'][rand(0, 4)],
                'website' => 'https://www.' . strtolower(str_replace(' ', '', $name)) . '.com',
                'price' => [0, 9.99, 19.99, 29.99, 49.99, 99.99][rand(0, 5)],
                'pricing_model' => ['Free', 'Monthly', 'Yearly', 'Per user/month'][rand(0, 3)],
                'features' => ['Easy Integration', 'Cloud-based', 'Mobile App', 'Analytics Dashboard'],
                'is_featured' => $index < 10,
            ]);
        }
    }
}
