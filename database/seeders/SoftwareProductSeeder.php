<?php

namespace Database\Seeders;

use App\Models\SoftwareCategory;
use App\Models\SoftwareSubcategory;
use App\Models\SoftwareProduct;
use Illuminate\Database\Seeder;

class SoftwareProductSeeder extends Seeder
{
    public function run(): void
    {
        $crm = SoftwareCategory::create(['name' => 'CRM Software', 'description' => 'Customer Relationship Management tools']);
        $crmSales = SoftwareSubcategory::create(['category_id' => $crm->id, 'name' => 'Sales CRM']);
        $crmMarketing = SoftwareSubcategory::create(['category_id' => $crm->id, 'name' => 'Marketing CRM']);

        $pm = SoftwareCategory::create(['name' => 'Project Management', 'description' => 'Project and task management software']);
        $pmAgile = SoftwareSubcategory::create(['category_id' => $pm->id, 'name' => 'Agile Tools']);
        
        $accounting = SoftwareCategory::create(['name' => 'Accounting Software', 'description' => 'Financial and accounting tools']);

        SoftwareProduct::create([
            'name' => 'Salesforce',
            'description' => 'Leading cloud-based CRM platform for sales, service, and marketing.',
            'category_id' => $crm->id,
            'subcategory_id' => $crmSales->id,
            'vendor' => 'Salesforce Inc',
            'website' => 'https://www.salesforce.com',
            'price' => 25,
            'pricing_model' => 'Per user/month',
            'features' => ['Contact Management', 'Sales Forecasting', 'Email Integration', 'Mobile App'],
            'is_featured' => true,
        ]);

        SoftwareProduct::create([
            'name' => 'HubSpot CRM',
            'description' => 'Free CRM with marketing, sales, and service tools.',
            'category_id' => $crm->id,
            'subcategory_id' => $crmMarketing->id,
            'vendor' => 'HubSpot',
            'website' => 'https://www.hubspot.com',
            'price' => 0,
            'pricing_model' => 'Free (Premium available)',
            'features' => ['Contact Management', 'Email Tracking', 'Pipeline Management', 'Reporting'],
            'is_featured' => true,
        ]);

        SoftwareProduct::create([
            'name' => 'Jira',
            'description' => 'Agile project management tool for software teams.',
            'category_id' => $pm->id,
            'subcategory_id' => $pmAgile->id,
            'vendor' => 'Atlassian',
            'website' => 'https://www.atlassian.com/software/jira',
            'price' => 7.75,
            'pricing_model' => 'Per user/month',
            'features' => ['Scrum Boards', 'Kanban Boards', 'Roadmaps', 'Reports'],
            'is_featured' => true,
        ]);

        SoftwareProduct::create([
            'name' => 'QuickBooks',
            'description' => 'Accounting software for small businesses.',
            'category_id' => $accounting->id,
            'vendor' => 'Intuit',
            'website' => 'https://quickbooks.intuit.com',
            'price' => 30,
            'pricing_model' => 'Monthly',
            'features' => ['Invoicing', 'Expense Tracking', 'Tax Preparation', 'Payroll'],
            'is_featured' => false,
        ]);
    }
}
