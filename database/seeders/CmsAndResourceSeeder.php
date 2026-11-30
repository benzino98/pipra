<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContentPage;
use App\Models\NewsPost;
use App\Models\ResourceDocument;
use App\Models\Organisation;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class CmsAndResourceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        // 1. Core Institutional Pages
        ContentPage::firstOrCreate(['slug' => 'about-mandate'], [
            'title' => 'Mandate, Vision & Statutory Powers of PIPRA',
            'category' => 'institutional',
            'summary' => 'Enacted under the Plateau State Infrastructure Promotion and Regulatory Agency Law 2017 to spearhead sustainable infrastructure growth and private sector investments.',
            'content' => 'The Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA) is the apex statutory regulatory and project facilitation body established under Part III, No. 15 of the Plateau State Infrastructure Promotion and Regulatory Agency Law of 2017. 

PIPRA is legally charged with:
1. Regulating the deployment, construction, maintenance, and dismantling of physical utility infrastructure across Plateau State, including telecommunications masts, fiber-optic wayleaves, pipelines, and electricity distribution lines.
2. Formulating and standardizing right-of-way (RoW) policies, tariffs, and environmental safety setback codes.
3. Structuring, coordinating, and monitoring Public-Private Partnerships (PPPs) in strict alignment with the Plateau State PPP Policy and Disclosure Framework.
4. Operating the state\'s One-Stop Investment Center for infrastructure proponents, facilitating statutory permits, inter-agency clearances, and community relations.',
            'meta_title' => 'PIPRA Mandate & Statutory Authority — Plateau State',
            'meta_description' => 'Learn about the statutory mandate, powers, and regulatory responsibilities of the Plateau State Infrastructure Promotion and Regulatory Agency.',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $admin?->id,
            'review_date' => '2027-01-01',
        ]);

        ContentPage::firstOrCreate(['slug' => 'ppp-framework'], [
            'title' => 'Plateau State Public-Private Partnership (PPP) Framework',
            'category' => 'investment',
            'summary' => 'A transparent, bankable, and predictable environment for private capital participation in state infrastructure.',
            'content' => 'Plateau State is committed to fostering robust private sector participation through transparent, competitive, and accountable PPP arrangements.

Guided by the Plateau State PPP Policy and Guidelines (2021) and the Plateau State PPP Disclosure Framework, our project preparation adheres to an internationally benchmarked 14-stage lifecycle:
- Stages 1–4: Concept screening, pre-feasibility, and approval-in-principle.
- Stages 5–7: Bankable feasibility study, value-for-money assessment, and procurement design.
- Stages 8–11: Competitive bidding (RFQ/RFP), transparent evaluation, contract negotiations, and financial close.
- Stages 12–14: Construction execution, operational performance monitoring, and asset handback.

Plateau State actively implements the State Action on Business Enabling Reforms (SABER) DLI 3, operationalizing the Project Facilitation Fund (PFF) to ensure all state PPP transactions are thoroughly de-risked and prepared to global institutional standards.',
            'meta_title' => 'PPP Framework & Disclosure Policy — PIPRA Plateau State',
            'meta_description' => 'Understand Plateau State\'s 14-stage PPP lifecycle, disclosure standards, and the Project Facilitation Fund (PFF).',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $admin?->id,
            'review_date' => '2027-01-01',
        ]);

        ContentPage::firstOrCreate(['slug' => 'why-invest-in-plateau'], [
            'title' => 'Why Invest in Plateau State: The Home of Peace and Tourism',
            'category' => 'investment',
            'summary' => 'Unrivalled temperate climate, strategic central location, abundant fertile soils, rich mineral reserves, and an investor-first regulatory environment.',
            'content' => 'Strategically positioned as the gateway between Northern and Southern Nigeria, Plateau State offers investors distinct competitive advantages:
- **Temperate Microclimate:** Unique year-round highland weather optimal for European-variety agriculture, high-yield floriculture, data centers, and year-round eco-tourism.
- **Agricultural Breadbasket:** National leader in potato, exotic vegetable, maize, and grain production, creating urgent opportunities in cold storage, food processing, and agro-logistics.
- **Untapped Mineral Wealth:** World-renowned deposits of tin, columbite, tantalite, lithium, barite, and dimension stones awaiting modern industrial beneficiation.
- **Institutional Commitment:** Through PIPRA and Executive Council reforms, the state provides streamlined right-of-way access, digitized 5-day permit timelines, and robust investor protection.',
            'meta_title' => 'Why Invest in Plateau State — Strategic Opportunities & Infrastructure',
            'meta_description' => 'Discover why leading infrastructure and private equity investors are choosing Plateau State as their North Central hub.',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $admin?->id,
            'review_date' => '2027-01-01',
        ]);

        // 2. Resource Documents Library
        $resources = [
            [
                'title' => 'Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA) Law 2017',
                'slug' => 'pipra-law-2017',
                'category' => 'laws_acts',
                'description' => 'Enabling statute establishing the Agency, outlining powers to regulate RoW, urban furniture, disconnections, and fee schedules.',
                'file_path' => 'resources/laws/PIPRA_Law_2017_Extract.pdf',
                'file_size' => 1245000,
                'file_extension' => 'pdf',
                'version' => '2017.1',
                'effective_date' => '2017-06-15',
            ],
            [
                'title' => 'Plateau State PPP Policy and Guidelines (December 2021)',
                'slug' => 'plateau-ppp-policy-guidelines-2021',
                'category' => 'ppp_policies',
                'description' => 'Official operational guidelines outlining the institutional framework, risk allocation, feasibility requirements, and competitive procurement procedures for PPP projects.',
                'file_path' => 'resources/policies/Plateau-PPP-Policy-and-Guidelines-2021.pdf',
                'file_size' => 3450000,
                'file_extension' => 'pdf',
                'version' => '2021.1',
                'effective_date' => '2021-12-06',
            ],
            [
                'title' => 'Plateau State PPP Disclosure Framework (Annex L)',
                'slug' => 'plateau-ppp-disclosure-framework',
                'category' => 'ppp_policies',
                'description' => 'Mandatory disclosure principles, proactive disclosure schedules, confidentiality boundaries, and project milestone reporting formats.',
                'file_path' => 'resources/policies/Plateau_State_PPP_Disclosure_Framework.pdf',
                'file_size' => 890000,
                'file_extension' => 'pdf',
                'version' => '1.0',
                'effective_date' => '2022-01-01',
            ],
            [
                'title' => 'Project Facilitation Fund (PFF) Operational Manual & Governance Rules',
                'slug' => 'pff-operational-manual',
                'category' => 'pff_framework',
                'description' => 'Executive Council approved manual for funding project preparation, advisory, feasibility, and transaction structuring under SABER DLI 3.',
                'file_path' => 'resources/pff/PFF_Operational_Manual_PLSG.pdf',
                'file_size' => 2100000,
                'file_extension' => 'pdf',
                'version' => '2025.1',
                'effective_date' => '2025-12-17',
            ],
            [
                'title' => 'PIPRA Service Level Agreement (SLA) & Citizen Charter (2026)',
                'slug' => 'pipra-sla-charter-2026',
                'category' => 'guidelines',
                'description' => 'Public service standard committing to 5-working-day response targets, transparent requirements, fee schedules, and grievance redress channels.',
                'file_path' => 'resources/guidelines/PIPRA_SLA_Citizen_Charter_2026.pdf',
                'file_size' => 1560000,
                'file_extension' => 'pdf',
                'version' => '2026.1',
                'effective_date' => '2026-01-01',
            ],
        ];

        foreach ($resources as $res) {
            ResourceDocument::firstOrCreate(
                ['slug' => $res['slug']],
                array_merge($res, [
                    'is_active' => true,
                    'download_count' => rand(45, 230),
                    'uploaded_by' => $admin?->id,
                ])
            );
        }

        // 3. News Posts
        NewsPost::firstOrCreate(['slug' => 'plateau-exco-approves-pff-operational-manual'], [
            'title' => 'Plateau State Executive Council Approves Project Facilitation Fund (PFF) Operational Manual under SABER DLI 3',
            'category' => 'Press Release',
            'excerpt' => 'A milestone achievement de-risking infrastructure transactions and accelerating private capital deployment across key economic sectors.',
            'body' => 'In a landmark resolution, the Plateau State Executive Council has formally ratified and approved the Project Facilitation Fund (PFF) Business Plan, Rules, Governance, and Operational Manual.

The Director-General of PIPRA emphasized that operationalizing the PFF fulfills critical benchmarks under the World Bank and PEBEC-supported State Action on Business Enabling Reforms (SABER) DLI 3. The fund will provide dedicated resources to finance bankable pre-feasibility assessments, environmental impact studies, legal structuring, and competitive transaction advisory.

"This approval demonstrates the state\'s unwavering commitment to making Plateau the premier, de-risked investment destination in Central Nigeria," the Agency stated.',
            'is_featured' => true,
            'status' => 'published',
            'published_at' => now()->subDays(5),
            'author_id' => $admin?->id,
        ]);

        NewsPost::firstOrCreate(['slug' => 'pipra-digital-portal-launch-5-day-sla'], [
            'title' => 'PIPRA Digital Platform Goes Live: Operators Can Now Apply for RoW and Tower Permits with 5-Day SLA Tracking',
            'category' => 'Announcement',
            'excerpt' => 'Telecommunications and power utility operators can now file, monitor, pay, and receive verified digital permits entirely online.',
            'body' => 'PIPRA has launched its unified digital regulatory platform, enabling telecommunications firms, electricity distribution companies, and civil infrastructure contractors to submit permit applications digitally.

The portal enforces a 5-working-day Service Level Agreement standard for complete submissions, featuring real-time status timelines, direct deficiency resolution, private document vaults, and instant online QR permit verification.',
            'is_featured' => true,
            'status' => 'published',
            'published_at' => now()->subDays(2),
            'author_id' => $admin?->id,
        ]);

        // 4. Seed Demo Applicant Organisation & User for Testing
        $applicantPassword = Hash::make('Operator@Demo2026');

        $org = Organisation::firstOrCreate(['rc_number' => 'RC-11223344'], [
            'name' => 'Plateau Broadband & Telecom Solutions Ltd',
            'slug' => 'plateau-broadband-telecom-solutions',
            'tin' => 'TIN-98765432-0001',
            'org_type' => 'telecom',
            'email' => 'regulatory@plateaubroadband.ng',
            'phone' => '+234 703 555 1234',
            'registered_address' => 'Plot 14 Yakubu Gowon Way, Jos, Plateau State',
            'lga' => 'Jos South',
            'state' => 'Plateau State',
            'country' => 'Nigeria',
            'status' => 'active',
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => $admin?->id,
            'notes' => 'Verified corporate telecoms and fiber infrastructure provider in Plateau State.',
        ]);

        $applicantUser = User::firstOrCreate(['email' => 'lead.regulatory@plateaubroadband.ng'], [
            'name' => 'Engr. Daniel Gyang',
            'phone' => '+234 802 333 4455',
            'designation' => 'Head of Regulatory Affairs & Permitting',
            'department' => 'Corporate Legal & Government Relations',
            'is_staff' => false,
            'status' => 'active',
            'password' => $applicantPassword,
            'email_verified_at' => now(),
        ]);

        $applicantRole = Role::where('slug', 'applicant_admin')->first();
        if ($applicantRole) {
            $applicantUser->roles()->syncWithoutDetaching([$applicantRole->id]);
        }

        $org->users()->syncWithoutDetaching([
            $applicantUser->id => ['role' => 'owner', 'is_primary_contact' => true]
        ]);
    }
}
