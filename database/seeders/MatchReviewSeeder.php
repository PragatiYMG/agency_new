<?php

namespace Database\Seeders;

use App\Models\AgencyMatch;
use App\Models\Review;
use Illuminate\Database\Seeder;

class MatchReviewSeeder extends Seeder
{
    public function run(): void
    {
        $req1 = \App\Models\Requirement::first();
        $req2 = \App\Models\Requirement::skip(1)->first();
        $req3 = \App\Models\Requirement::skip(2)->first();
        
        $agency1 = \App\Models\Agency::first();
        $agency2 = \App\Models\Agency::skip(1)->first();
        
        if (!$req1 || !$req2 || !$req3 || !$agency1 || !$agency2) {
            echo "Requirements or Agencies not found. Please run seed_customers.bat and seed_agencies.bat first.\n";
            return;
        }
        
        // Create matches
        AgencyMatch::create([
            'requirement_id' => $req1->id,
            'agency_id' => $agency1->id,
            'consultant_notes' => 'Tech Solutions has excellent experience in e-commerce development.',
            'proposal' => 'We propose a 4-month timeline with weekly sprints. Our team will deliver a fully responsive e-commerce platform with payment integration, inventory management, and admin dashboard.',
            'status' => 'accepted',
        ]);

        AgencyMatch::create([
            'requirement_id' => $req2->id,
            'agency_id' => $agency1->id,
            'consultant_notes' => 'Perfect fit for mobile app development.',
            'proposal' => 'Cross-platform development using React Native. 6-month timeline with beta testing phase.',
            'status' => 'pending',
        ]);

        AgencyMatch::create([
            'requirement_id' => $req3->id,
            'agency_id' => $agency2->id,
            'consultant_notes' => 'Digital Marketing Pro specializes in comprehensive marketing campaigns.',
            'proposal' => 'Full-service digital marketing including SEO optimization, social media management, and content creation. Monthly reporting and analytics.',
            'status' => 'accepted',
        ]);

        // Create reviews
        Review::create([
            'agency_id' => $agency1->id,
            'customer_id' => \App\Models\Customer::first()->id,
            'requirement_id' => $req1->id,
            'rating' => 5,
            'review' => 'Excellent work! Tech Solutions delivered our e-commerce platform on time and within budget. Highly professional team.',
        ]);

        Review::create([
            'agency_id' => $agency2->id,
            'customer_id' => \App\Models\Customer::skip(1)->first()->id,
            'requirement_id' => $req3->id,
            'rating' => 4,
            'review' => 'Great marketing campaign results. Saw significant improvement in our online presence. Would recommend!',
        ]);
    }
}
