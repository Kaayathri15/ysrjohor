<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Campaign;
use Carbon\Carbon;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campaigns = [
            [
                'name' => 'Help Children Access Quality Education',
                'slug' => 'help-children-access-quality-education',
                'description' => 'Every child deserves access to quality education. This campaign aims to provide educational resources, school supplies, and scholarships to underprivileged children in rural areas. Your donation will help build classrooms, provide textbooks, and train teachers to ensure that no child is left behind in their educational journey.',
                'short_description' => 'Providing educational resources and scholarships to underprivileged children in rural areas.',
                'goal_amount' => 50000.00,
                'current_amount' => 32500.00,
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addDays(60),
                'status' => 'active',
                'is_featured' => true,
                'is_urgent' => false,
                'impact_description' => 'With your support, we can provide education to over 500 children, build 3 new classrooms, and train 15 teachers in modern teaching methods.',
                'target_beneficiaries' => ['Children aged 6-16', 'Rural communities', 'Underprivileged families'],
                'campaign_type' => 'education',
            ],
            [
                'name' => 'Emergency Medical Aid for Disaster Victims',
                'slug' => 'emergency-medical-aid-disaster-victims',
                'description' => 'Natural disasters can strike without warning, leaving communities devastated and in urgent need of medical assistance. This emergency campaign provides immediate medical aid, supplies, and support to disaster-affected areas. We work with local healthcare providers to ensure rapid response and effective treatment for those in critical need.',
                'short_description' => 'Providing immediate medical assistance and supplies to disaster-affected communities.',
                'goal_amount' => 75000.00,
                'current_amount' => 18750.00,
                'start_date' => Carbon::now()->subDays(10),
                'end_date' => Carbon::now()->addDays(45),
                'status' => 'active',
                'is_featured' => false,
                'is_urgent' => true,
                'impact_description' => 'Your donation will provide emergency medical kits, mobile clinics, and life-saving treatments to over 1,000 disaster victims.',
                'target_beneficiaries' => ['Disaster victims', 'Emergency responders', 'Affected communities'],
                'campaign_type' => 'emergency',
            ],
            [
                'name' => 'Clean Water Initiative for Remote Villages',
                'slug' => 'clean-water-initiative-remote-villages',
                'description' => 'Access to clean, safe drinking water is a basic human right. This campaign focuses on building water wells, installing filtration systems, and providing water purification tablets to remote villages that lack access to clean water. We also educate communities about water conservation and hygiene practices.',
                'short_description' => 'Building water wells and providing clean water access to remote villages.',
                'goal_amount' => 40000.00,
                'current_amount' => 28000.00,
                'start_date' => Carbon::now()->subDays(45),
                'end_date' => Carbon::now()->addDays(30),
                'status' => 'active',
                'is_featured' => true,
                'is_urgent' => false,
                'impact_description' => 'This initiative will provide clean water access to 8 villages, benefiting over 2,000 people and reducing water-borne diseases by 80%.',
                'target_beneficiaries' => ['Rural villagers', 'Children under 5', 'Pregnant women', 'Elderly community members'],
                'campaign_type' => 'community',
            ],
            [
                'name' => 'Healthcare Support for Elderly Care Homes',
                'slug' => 'healthcare-support-elderly-care-homes',
                'description' => 'Our elderly population deserves dignity and quality healthcare in their golden years. This campaign supports elderly care homes by providing medical equipment, medications, and specialized care services. We also fund training programs for caregivers to ensure the highest standard of care.',
                'short_description' => 'Supporting elderly care homes with medical equipment and specialized care services.',
                'goal_amount' => 30000.00,
                'current_amount' => 22500.00,
                'start_date' => Carbon::now()->subDays(20),
                'end_date' => Carbon::now()->addDays(70),
                'status' => 'active',
                'is_featured' => false,
                'is_urgent' => false,
                'impact_description' => 'Your support will improve healthcare services for 300+ elderly residents across 5 care homes, providing better medical equipment and trained staff.',
                'target_beneficiaries' => ['Elderly residents', 'Care home staff', 'Family members'],
                'campaign_type' => 'healthcare',
            ],
            [
                'name' => 'Environmental Conservation and Tree Planting',
                'slug' => 'environmental-conservation-tree-planting',
                'description' => 'Climate change is one of the biggest challenges of our time. This environmental campaign focuses on reforestation efforts, planting native trees, and creating green spaces in urban areas. We also conduct environmental education programs to raise awareness about conservation and sustainable living practices.',
                'short_description' => 'Reforestation efforts and environmental education to combat climate change.',
                'goal_amount' => 25000.00,
                'current_amount' => 15000.00,
                'start_date' => Carbon::now()->subDays(15),
                'end_date' => Carbon::now()->addDays(90),
                'status' => 'active',
                'is_featured' => false,
                'is_urgent' => false,
                'impact_description' => 'This campaign will plant 10,000 trees, create 5 urban green spaces, and educate 1,000 community members about environmental conservation.',
                'target_beneficiaries' => ['Local communities', 'School children', 'Environmental groups', 'Future generations'],
                'campaign_type' => 'environment',
            ],
            [
                'name' => 'Food Security Program for Homeless Shelters',
                'slug' => 'food-security-program-homeless-shelters',
                'description' => 'No one should go to bed hungry. This campaign provides nutritious meals, food supplies, and cooking facilities to homeless shelters and food banks. We work with local partners to ensure regular food distribution and also provide nutrition education to help individuals make healthy food choices.',
                'short_description' => 'Providing nutritious meals and food supplies to homeless shelters and food banks.',
                'goal_amount' => 35000.00,
                'current_amount' => 8750.00,
                'start_date' => Carbon::now()->subDays(5),
                'end_date' => Carbon::now()->addDays(55),
                'status' => 'active',
                'is_featured' => false,
                'is_urgent' => true,
                'impact_description' => 'Your donation will provide 15,000 meals, support 10 homeless shelters, and help 500 individuals access regular nutritious food.',
                'target_beneficiaries' => ['Homeless individuals', 'Low-income families', 'Children in need', 'Shelter residents'],
                'campaign_type' => 'community',
            ],
        ];

        foreach ($campaigns as $campaignData) {
            Campaign::create($campaignData);
        }
    }
}
