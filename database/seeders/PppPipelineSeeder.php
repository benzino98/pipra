<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PppProject;
use App\Models\PppProjectMilestone;
use App\Models\PppDisclosure;
use App\Models\User;

class PppPipelineSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        // Project 1: Plateau Inland Dry Port & Multimodal Logistics Park
        $p1 = PppProject::firstOrCreate(['project_code' => 'PL-PPP-TRN-001'], [
            'slug' => 'plateau-inland-dry-port-logistics-hub',
            'title' => 'Plateau Inland Container Depot & Multimodal Logistics Hub (Heipang)',
            'sector' => 'Transportation, Roads & Logistics',
            'subsector' => 'Freight Logistics & Freight Terminal',
            'lga' => 'Barkin Ladi',
            'location_description' => 'Heipang Industrial Zone, near Yakubu Gowon Airport, Barkin Ladi LGA',
            'sponsoring_mda' => 'Plateau State Ministry of Transport / PIPRA',
            'description' => 'Development, financing, construction, and operation of a 200,000 TEU capacity inland container depot, modern warehousing, agro-logistics staging, and customs clearance zone connecting Plateau agricultural and mineral exports directly to seaports via rail and dualized highway corridors.',
            'public_rationale' => 'Plateau State produces over 45% of Nigeria\'s fresh temperate produce (potatoes, vegetables, fruits) and substantial solid mineral concentrates. Lack of direct containerization and cold staging causes 35%+ post-harvest losses. The Heipang Inland Port establishes Jos as North Central Nigeria\'s apex shipping gateway.',
            'asset_description' => 'Container stacking yard, refrigerated cargo facility (5,000 MT), bonded customs terminal, rail siding connection, administration offices, and digital tracking gates.',
            'expected_outcomes' => 'Estimated 3,500 direct and indirect jobs, 60% reduction in transit dwell times for Plateau exporters, and enhanced non-oil export internally generated revenue.',
            'current_stage' => 8, // Market notice / RFQ / RFP stage
            'stage_name' => 'Market Notice / RFQ / RFP Preparation',
            'status' => 'procurement',
            'estimated_capital_value' => 28500000000.00, // 28.5 Billion NGN
            'currency' => 'NGN',
            'ppp_model' => 'Design-Build-Finance-Operate-Transfer (DBFOT) — 30 Year Concession',
            'is_featured' => true,
            'is_open_for_investment' => true,
            'published_at' => now(),
            'created_by_user_id' => $admin?->id,
            'updated_by_user_id' => $admin?->id,
        ]);

        $m1 = [
            ['title' => 'Project Concept Approval & Value-for-Money Study', 'stage_number' => 3, 'target_date' => '2025-06-30', 'actual_date' => '2025-06-15', 'status' => 'achieved', 'is_public' => true],
            ['title' => 'Comprehensive Bankable Feasibility Study & EIA', 'stage_number' => 6, 'target_date' => '2025-11-30', 'actual_date' => '2025-11-20', 'status' => 'achieved', 'is_public' => true],
            ['title' => 'Request for Qualifications (RFQ) Publication', 'stage_number' => 8, 'target_date' => '2026-03-31', 'actual_date' => null, 'status' => 'in_progress', 'is_public' => true],
            ['title' => 'RFP & Preferred Bidder Selection', 'stage_number' => 9, 'target_date' => '2026-07-31', 'actual_date' => null, 'status' => 'pending', 'is_public' => true],
            ['title' => 'Commercial & Financial Close', 'stage_number' => 11, 'target_date' => '2026-10-31', 'actual_date' => null, 'status' => 'pending', 'is_public' => true],
        ];
        foreach ($m1 as $m) {
            PppProjectMilestone::firstOrCreate(
                ['ppp_project_id' => $p1->id, 'title' => $m['title']],
                $m
            );
        }

        // Public Disclosure for Project 1
        PppDisclosure::firstOrCreate(
            ['ppp_project_id' => $p1->id, 'version' => 1],
            [
                'status' => 'published',
                'disclosure_data' => [
                    'project_name' => $p1->title,
                    'sponsoring_agency' => $p1->sponsoring_mda,
                    'sector' => $p1->sector,
                    'location' => $p1->lga . ', ' . $p1->location_description,
                    'estimated_capital_expenditure' => 'NGN 28,500,000,000 (Twenty-Eight Billion, Five Hundred Million Naira)',
                    'procurement_route' => 'Competitive Two-Stage International Competitive Bidding (RFQ / RFP)',
                    'statutory_framework' => 'Plateau State PPP Policy & Guidelines (2021); Plateau Infrastructure Promotion & Regulatory Agency Law (2017)',
                    'market_engagement_status' => 'Open for Expression of Interest (EOI)',
                ],
                'reviewed_by_user_id' => $admin?->id,
                'approved_at' => now(),
                'published_at' => now(),
            ]
        );

        // Project 2: Jos Greater Metropolitan Bus Rapid Transit (BRT) Modernisation
        $p2 = PppProject::firstOrCreate(['project_code' => 'PL-PPP-TRN-002'], [
            'slug' => 'jos-metropolitan-brt-modernisation',
            'title' => 'Greater Jos Urban Bus Rapid Transit (BRT) & Clean Mobility System',
            'sector' => 'Transportation, Roads & Logistics',
            'subsector' => 'Urban Mass Transit',
            'lga' => 'Jos North',
            'location_description' => 'Jos North, Jos South, and Bassa Metropolitan Corridors',
            'sponsoring_mda' => 'Plateau State Ministry of Transport / PIPRA',
            'description' => 'Public-Private Partnership for procurement of 150 compressed natural gas (CNG) and electric modern transit buses, deployment of intelligent automated fare collection (AFC) systems, and construction of 18 sheltered passenger interchange terminals.',
            'public_rationale' => 'Over 1.2 million urban residents face fragmented informal commuter services. Clean CNG/Electric transit reduces transport poverty, slashes urban carbon emissions, and brings predictable schedules to Plateau State\'s capital corridor.',
            'asset_description' => '150 Low-floor CNG/Electric transit buses, central smart ticketing control room, modern bus depots with maintenance bays and gas compression stations, and 18 high-capacity passenger shelters.',
            'expected_outcomes' => 'Daily passenger capacity exceeding 85,000 passengers, 40% reduction in urban transit congestion, 100% cashless automated fare collection.',
            'current_stage' => 6, // Feasibility / Business Case
            'stage_name' => 'Feasibility & Business Case Development',
            'status' => 'in_development',
            'estimated_capital_value' => 14200000000.00,
            'currency' => 'NGN',
            'ppp_model' => 'Gross Cost Fleet Management Concession with Private Depot Operations (15 Years)',
            'is_featured' => true,
            'is_open_for_investment' => true,
            'published_at' => now(),
            'created_by_user_id' => $admin?->id,
            'updated_by_user_id' => $admin?->id,
        ]);

        PppDisclosure::firstOrCreate(
            ['ppp_project_id' => $p2->id, 'version' => 1],
            [
                'status' => 'published',
                'disclosure_data' => [
                    'project_name' => $p2->title,
                    'sponsoring_agency' => $p2->sponsoring_mda,
                    'sector' => $p2->sector,
                    'location' => 'Jos North / Jos South / Bassa',
                    'estimated_capital_expenditure' => 'NGN 14,200,000,000',
                    'procurement_route' => 'Concession via Competitive PPP Procurement',
                    'statutory_framework' => 'Plateau State PPP Policy (2021)',
                    'market_engagement_status' => 'Investor Consultations Ongoing',
                ],
                'reviewed_by_user_id' => $admin?->id,
                'approved_at' => now(),
                'published_at' => now(),
            ]
        );

        // Project 3: Plateau Small Hydro-Power Generation Project (Kwall & Kurra Falls)
        $p3 = PppProject::firstOrCreate(['project_code' => 'PL-PPP-PWR-001'], [
            'slug' => 'plateau-small-hydro-power-generation',
            'title' => 'Plateau Cascaded Small Hydro-Power Rehabilitation & Expansion (35MW)',
            'sector' => 'Power & Renewable Energy',
            'subsector' => 'Renewable Hydroelectric Energy',
            'lga' => 'Bassa',
            'location_description' => 'Kwall, Bassa LGA and Kurra Falls, Barkin Ladi LGA',
            'sponsoring_mda' => 'Plateau State Ministry of Water Resources & Energy / PIPRA',
            'description' => 'Refurbishment, capacity upgrading, and concessioning of legacy hydroelectric power stations to deliver 35MW of clean baseline and peaking power directly dedicated to Jos industrial clusters and agro-processing agro-parks.',
            'public_rationale' => 'Plateau has historic natural waterfalls with exceptional hydro potentials (NESCO legacy). Modernising these assets creates captive green power for local industries at sub-commercial tariffs.',
            'asset_description' => 'Water intake weirs, penstocks, 4x Kaplan hydro-turbines, step-up 33kV transformers, and dedicated 28km evacuation line to Jos South industrial zone.',
            'expected_outcomes' => '35MW reliable baseline green electricity, 50,000 metric tonnes CO2 displaced annually, dedicated 24/7 power for over 120 manufacturing SMEs.',
            'current_stage' => 4, // Approval in Principle
            'stage_name' => 'Approval-in-Principle & Transaction Advisory Inception',
            'status' => 'in_development',
            'estimated_capital_value' => 38000000000.00,
            'currency' => 'NGN',
            'ppp_model' => 'Rehabilitate-Operate-Transfer (ROT) — 25 Years',
            'is_featured' => true,
            'is_open_for_investment' => false,
            'published_at' => now(),
            'created_by_user_id' => $admin?->id,
            'updated_by_user_id' => $admin?->id,
        ]);

        PppDisclosure::firstOrCreate(
            ['ppp_project_id' => $p3->id, 'version' => 1],
            [
                'status' => 'published',
                'disclosure_data' => [
                    'project_name' => $p3->title,
                    'sponsoring_agency' => $p3->sponsoring_mda,
                    'sector' => $p3->sector,
                    'location' => 'Bassa & Barkin Ladi LGAs',
                    'estimated_capital_expenditure' => 'NGN 38,000,000,000',
                    'procurement_route' => 'Competitive Energy IPP Procurement',
                    'statutory_framework' => 'Plateau State Electricity & Energy Law / PPP Policy 2021',
                    'market_engagement_status' => 'Technical Studies In Progress',
                ],
                'reviewed_by_user_id' => $admin?->id,
                'approved_at' => now(),
                'published_at' => now(),
            ]
        );
    }
}
