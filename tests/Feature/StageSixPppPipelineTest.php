<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\PppProject;
use App\Models\PppProjectMilestone;
use App\Models\PppProjectDocument;
use App\Models\PppDisclosure;
use App\Models\InvestorEnquiry;
use App\Models\AuditLog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StageSixPppPipelineTest extends TestCase
{
    use DatabaseTransactions;

    protected User $staffUser;
    protected User $directorUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staffUser = User::firstOrCreate(
            ['email' => 'officer.ppp@pipra.plateaustate.gov.ng'],
            [
                'name' => 'PPP Desk Officer',
                'password' => Hash::make('Password@2026'),
                'is_staff' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->directorUser = User::firstOrCreate(
            ['email' => 'director.ppp@pipra.plateaustate.gov.ng'],
            [
                'name' => 'PPP Directorate Head',
                'password' => Hash::make('Password@2026'),
                'is_staff' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        Storage::fake('private');
    }

    public function test_staff_can_view_ppp_projects_pipeline_index(): void
    {
        PppProject::create([
            'project_code' => 'PL-PPP-TRA-001',
            'slug' => 'greater-jos-bus-rapid-transit',
            'title' => 'Greater Jos Bus Rapid Transit (BRT) System',
            'sector' => 'Transportation, Roads & Logistics',
            'lga' => 'Jos North',
            'sponsoring_mda' => 'Plateau State Ministry of Transport',
            'description' => 'Modern metropolitan mass transit fleet, dedicated corridors, and smart electronic ticketing terminals.',
            'current_stage' => 4,
            'stage_name' => 'Transaction Advisor Recruitment',
            'status' => 'procurement',
            'estimated_capital_value' => 12500000000.00,
            'currency' => 'NGN',
            'is_featured' => true,
            'is_open_for_investment' => true,
            'published_at' => now(),
            'created_by_user_id' => $this->staffUser->id,
        ]);

        $response = $this->actingAs($this->staffUser)
            ->get(route('staff.ppp.projects.index'));

        $response->assertStatus(200);
        $response->assertSee('PL-PPP-TRA-001');
        $response->assertSee('Greater Jos Bus Rapid Transit');
        $response->assertSee('Transaction Advisor Recruitment');
    }

    public function test_staff_can_initiate_new_ppp_project_with_auto_code_and_milestone(): void
    {
        $payload = [
            'title' => 'Heipang Agro-Allied Processing Zone & Cold Hub',
            'sector' => 'Agriculture, Processing & Agro-allied',
            'subsector' => 'Cold Chain Logistics',
            'lga' => 'Barkin Ladi',
            'location_description' => 'Adjacent to Yakubu Gowon Airport, Heipang',
            'sponsoring_mda' => 'Plateau State Ministry of Agriculture & Rural Development',
            'description' => 'Development of high-capacity climate-controlled storage, sorting and packaging facilities for potato, grain, and horticultural export.',
            'public_rationale' => 'Reduces post-harvest loss across Plateau agricultural corridors by 65% and links local farmers to international markets.',
            'asset_description' => '50-hectare agro-logistics hub with 20,000 MT temperature-controlled warehouses.',
            'expected_outcomes' => 'Estimated 3,500 direct logistics and agro-processing jobs.',
            'current_stage' => 1,
            'status' => 'in_development',
            'estimated_capital_value' => 8500000000.00,
            'currency' => 'NGN',
            'ppp_model' => 'Design-Build-Finance-Operate-Maintain (DBFOM)',
            'is_featured' => 1,
            'is_open_for_investment' => 1,
        ];

        $response = $this->actingAs($this->staffUser)
            ->post(route('staff.ppp.projects.store'), $payload);

        $response->assertSessionHasNoErrors();

        $project = PppProject::where('title', 'Heipang Agro-Allied Processing Zone & Cold Hub')->first();
        $this->assertNotNull($project);
        $this->assertStringStartsWith('PL-PPP-AGR-', $project->project_code);
        $this->assertEquals(1, $project->current_stage);
        $this->assertEquals('Project Identification & Needs Assessment', $project->stage_name);
        $this->assertTrue($project->is_featured);
        $this->assertTrue($project->is_open_for_investment);

        // Verify baseline milestone was auto-created
        $this->assertDatabaseHas('ppp_project_milestones', [
            'ppp_project_id' => $project->id,
            'stage_number' => 1,
            'status' => 'in_progress',
        ]);

        // Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ppp.project_created',
            'auditable_type' => 'PppProject',
            'auditable_id' => $project->id,
        ]);

        $response->assertRedirect(route('staff.ppp.projects.show', $project));
    }

    public function test_staff_can_view_project_master_record_and_tabs(): void
    {
        $project = PppProject::create([
            'project_code' => 'PL-PPP-POW-002',
            'slug' => 'kura-falls-hydro-modernisation',
            'title' => 'Kura Falls Hydro-Electric Retrofit & Solar Hybrid',
            'sector' => 'Power & Renewable Energy',
            'lga' => 'Barkin Ladi',
            'sponsoring_mda' => 'Plateau State Ministry of Water Resources & Energy',
            'description' => 'Turbine refurbishment and complementary 15MW floating solar installation to provide baseline clean energy.',
            'current_stage' => 5,
            'stage_name' => 'Outline Business Case (OBC) & Feasibility Studies',
            'status' => 'in_development',
            'estimated_capital_value' => 18000000000.00,
            'currency' => 'NGN',
            'published_at' => now(),
            'created_by_user_id' => $this->staffUser->id,
        ]);

        $response = $this->actingAs($this->staffUser)
            ->get(route('staff.ppp.projects.show', $project));

        $response->assertStatus(200);
        $response->assertSee('PL-PPP-POW-002');
        $response->assertSee('Stage 5 of 14');
        $response->assertSee('Outline Business Case');
        $response->assertSee('Dossier Documents Vault');
        $response->assertSee('SABER Public Disclosure');
    }

    public function test_staff_can_update_project_lifecycle_stage(): void
    {
        $project = PppProject::create([
            'project_code' => 'PL-PPP-ICT-003',
            'slug' => 'plateau-broadband-metropolitan-duct',
            'title' => 'Plateau Smart City Optic Fibre Duct Network',
            'sector' => 'Information & Communication Technology',
            'lga' => 'Jos North',
            'sponsoring_mda' => 'PIPRA Infrastructure Unit',
            'description' => 'Open-access commercial telecommunications duct infrastructure across Jos-Bukuru.',
            'current_stage' => 6,
            'stage_name' => 'Bankability & Value-for-Money Verification',
            'status' => 'in_development',
            'estimated_capital_value' => 4500000000.00,
            'currency' => 'NGN',
            'published_at' => now(),
            'created_by_user_id' => $this->staffUser->id,
        ]);

        // Advance to Stage 8: RFQ Publication
        $response = $this->actingAs($this->staffUser)
            ->put(route('staff.ppp.projects.update', $project), [
                'title' => 'Plateau Smart City Optic Fibre Duct Network (Upgraded)',
                'sector' => 'Information & Communication Technology',
                'lga' => 'Jos North',
                'sponsoring_mda' => 'PIPRA Infrastructure Unit',
                'description' => 'Open-access commercial telecommunications duct infrastructure across Jos-Bukuru.',
                'current_stage' => 8,
                'status' => 'procurement',
                'estimated_capital_value' => 4800000000.00,
                'currency' => 'NGN',
                'is_open_for_investment' => 1,
            ]);

        $response->assertSessionHasNoErrors();
        $project->refresh();

        $this->assertEquals(8, $project->current_stage);
        $this->assertEquals('Request for Qualifications (RFQ) Publication', $project->stage_name);
        $this->assertEquals('procurement', $project->status);
    }

    public function test_staff_can_add_update_and_delete_milestones(): void
    {
        $project = PppProject::create([
            'project_code' => 'PL-PPP-WAT-004',
            'slug' => 'mangu-bulk-water-treatment',
            'title' => 'Mangu Regional Bulk Water Supply Scheme',
            'sector' => 'Water Resources & Sanitation',
            'lga' => 'Mangu',
            'sponsoring_mda' => 'Plateau State Water Board',
            'description' => 'Bulk water abstraction, filtration, and distribution infrastructure.',
            'current_stage' => 3,
            'stage_name' => 'Concept Approval & PFF Grant Allocations',
            'status' => 'in_development',
            'currency' => 'NGN',
            'published_at' => now(),
            'created_by_user_id' => $this->staffUser->id,
        ]);

        // Add milestone
        $resAdd = $this->actingAs($this->staffUser)
            ->post(route('staff.ppp.projects.milestones.add', $project), [
                'title' => 'Feasibility Environmental Scoping Report',
                'stage_number' => 3,
                'target_date' => now()->addDays(45)->toDateString(),
                'status' => 'pending',
                'remarks' => 'Scoping approval by Plateau State Ministry of Environment required.',
                'is_public' => 1,
            ]);

        $resAdd->assertSessionHasNoErrors();

        $milestone = PppProjectMilestone::where('title', 'Feasibility Environmental Scoping Report')->first();
        $this->assertNotNull($milestone);
        $this->assertEquals('pending', $milestone->status);

        // Update milestone to achieved
        $resUpdate = $this->actingAs($this->staffUser)
            ->patch(route('staff.ppp.projects.milestones.update', $milestone), [
                'status' => 'achieved',
                'actual_date' => now()->toDateString(),
                'remarks' => 'Scoping clearance received on schedule.',
            ]);

        $resUpdate->assertSessionHasNoErrors();
        $milestone->refresh();
        $this->assertEquals('achieved', $milestone->status);
        $this->assertNotNull($milestone->actual_date);

        // Delete milestone
        $resDel = $this->actingAs($this->staffUser)
            ->delete(route('staff.ppp.projects.milestones.delete', $milestone));

        $resDel->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('ppp_project_milestones', ['id' => $milestone->id]);
    }

    public function test_staff_can_upload_project_dossier_document_with_classification(): void
    {
        $project = PppProject::create([
            'project_code' => 'PL-PPP-TOU-005',
            'slug' => 'pandam-wildlife-eco-resort',
            'title' => 'Pandam Lake Wildlife Park & Eco-Tourism Concession',
            'sector' => 'Tourism, Hospitality & Creative Industries',
            'lga' => 'Quan\'an Pan',
            'sponsoring_mda' => 'Plateau State Tourism Corporation',
            'description' => 'Eco-lodge development, safari trails, and biodiversity conservation concession.',
            'current_stage' => 8,
            'stage_name' => 'Request for Qualifications (RFQ) Publication',
            'status' => 'procurement',
            'currency' => 'NGN',
            'published_at' => now(),
            'created_by_user_id' => $this->staffUser->id,
        ]);

        $fakePdf = UploadedFile::fake()->create('RFQ_Pandam_Resort_2026.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($this->staffUser)
            ->post(route('staff.ppp.projects.documents.upload', $project), [
                'title' => 'Pandam Concession Request for Qualifications (RFQ)',
                'document_category' => 'rfq',
                'classification' => 'public',
                'document_file' => $fakePdf,
                'disclosure_approved' => 1,
            ]);

        $response->assertSessionHasNoErrors();

        $doc = PppProjectDocument::where('title', 'Pandam Concession Request for Qualifications (RFQ)')->first();
        $this->assertNotNull($doc);
        $this->assertEquals('public', $doc->classification);
        $this->assertTrue($doc->disclosure_approved);
        Storage::disk('private')->assertExists($doc->file_path);
    }

    public function test_staff_can_publish_saber_world_bank_disclosure_sheet(): void
    {
        $project = PppProject::create([
            'project_code' => 'PL-PPP-TRA-006',
            'slug' => 'jos-inland-dry-port-modernisation',
            'title' => 'Heipang Inland Dry Port Logistics Hub',
            'sector' => 'Transportation, Roads & Logistics',
            'lga' => 'Barkin Ladi',
            'location_description' => 'Heipang Dry Port Terminal',
            'sponsoring_mda' => 'Plateau State Ministry of Commerce & Industry',
            'description' => 'Modern container freight station, bonded customs warehousing, and rail-road intermodal links.',
            'current_stage' => 9,
            'stage_name' => 'Request for Proposals (RFP) & Bid Evaluation',
            'status' => 'procurement',
            'estimated_capital_value' => 22000000000.00,
            'currency' => 'NGN',
            'published_at' => now(),
            'created_by_user_id' => $this->staffUser->id,
        ]);

        $response = $this->actingAs($this->directorUser)
            ->post(route('staff.ppp.projects.disclosures.publish', $project), [
                'project_name' => 'Heipang Inland Dry Port Logistics Hub (Disclosed Summary)',
                'sponsoring_agency' => 'Plateau State Ministry of Commerce & Industry',
                'estimated_capital_expenditure' => 'NGN 22,000,000,000.00',
                'procurement_route' => 'Competitive International Bidding (ICB)',
                'statutory_framework' => 'Plateau State PPP Law 2020 & SABER Open Contracting Guidelines',
                'market_engagement_status' => 'RFP Issued to 4 Pre-qualified Consortiums',
                'redaction_notes' => 'Commercial tariff models and confidential equity structure redacted pursuant to SABER DLI 3.',
            ]);

        $response->assertSessionHasNoErrors();

        $disclosure = PppDisclosure::where('ppp_project_id', $project->id)->first();
        $this->assertNotNull($disclosure);
        $this->assertEquals(1, $disclosure->version);
        $this->assertEquals('published', $disclosure->status);
        $this->assertEquals('RFP Issued to 4 Pre-qualified Consortiums', $disclosure->disclosure_data['market_engagement_status']);
        $this->assertStringContainsString('SABER DLI 3', $disclosure->redaction_notes);

        // Verify public portal renders published SABER disclosure
        $publicRes = $this->get(route('projects.show', $project->slug));
        $publicRes->assertStatus(200);
        $publicRes->assertSee('SABER Framework v1');
        $publicRes->assertSee('Heipang Inland Dry Port Logistics Hub');
        $publicRes->assertSee('RFP Issued to 4 Pre-qualified Consortiums');
        $publicRes->assertSee('Redaction Notice');
    }

    public function test_investor_can_submit_eoi_and_staff_can_assign_and_reply(): void
    {
        $project = PppProject::create([
            'project_code' => 'PL-PPP-MIN-007',
            'slug' => 'wase-lithium-processing-plant',
            'title' => 'Wase Strategic Lithium Processing & Beneficiation Plant',
            'sector' => 'Solid Minerals, Mining & Metallurgy',
            'lga' => 'Wase',
            'sponsoring_mda' => 'Plateau State Ministry of Solid Minerals',
            'description' => 'Establishment of local processing and refining capacity for critical battery minerals.',
            'current_stage' => 7,
            'stage_name' => 'Market Consultation & Investor Roadshow',
            'status' => 'in_development',
            'estimated_capital_value' => 35000000000.00,
            'currency' => 'NGN',
            'is_open_for_investment' => true,
            'published_at' => now(),
            'created_by_user_id' => $this->staffUser->id,
        ]);

        // 1. Investor submits EOI via public route
        $enquiryPayload = [
            'ppp_project_id' => $project->id,
            'organisation_name' => 'AfriMinerals Capital Partners Ltd',
            'contact_person' => 'Dr. Farouk Al-Hassan',
            'email' => 'invest@afriminerals.com',
            'phone' => '+2348039998877',
            'country' => 'United Kingdom',
            'website' => 'https://afriminerals.com',
            'enquiry_type' => 'eoi',
            'sector_of_interest' => 'Solid Minerals, Mining & Metallurgy',
            'message' => 'Our consortium represents UK and African clean-energy funds interested in co-investing in the Wase Lithium beneficiation complex. We request the non-confidential project teaser and OBC.',
        ];

        $resSubmit = $this->post(route('invest.enquiry.submit'), $enquiryPayload);
        $resSubmit->assertSessionHasNoErrors();

        $enquiry = InvestorEnquiry::where('organisation_name', 'AfriMinerals Capital Partners Ltd')->first();
        $this->assertNotNull($enquiry);
        $this->assertEquals('new', $enquiry->status);
        $this->assertEquals($project->id, $enquiry->ppp_project_id);

        // 2. Staff views enquiries list
        $resList = $this->actingAs($this->staffUser)
            ->get(route('staff.ppp.enquiries.index'));
        $resList->assertStatus(200);
        $resList->assertSee('AfriMinerals Capital Partners Ltd');
        $resList->assertSee($enquiry->reference_number);

        // 3. Staff assigns enquiry to desk officer
        $resAssign = $this->actingAs($this->staffUser)
            ->post(route('staff.ppp.enquiries.assign', $enquiry), [
                'assigned_to_user_id' => $this->directorUser->id,
                'internal_notes' => 'High-value Tier 1 investor. Expedite briefing note.',
            ]);
        $resAssign->assertSessionHasNoErrors();
        $enquiry->refresh();
        $this->assertEquals('assigned', $enquiry->status);
        $this->assertEquals($this->directorUser->id, $enquiry->assigned_to_user_id);

        // 4. Staff logs official response
        $resReply = $this->actingAs($this->directorUser)
            ->post(route('staff.ppp.enquiries.reply', $enquiry), [
                'reply_message' => 'Dear Dr. Al-Hassan, thank you for your EOI. We have attached the Wase Lithium Project Information Teaser and invite your team to a bilateral investor session on March 15th.',
                'internal_notes' => 'Teaser sent; virtual bilateral consultation scheduled.',
            ]);
        $resReply->assertSessionHasNoErrors();
        $enquiry->refresh();
        $this->assertEquals('replied', $enquiry->status);
        $this->assertNotNull($enquiry->replied_at);

        // 5. Staff closes enquiry
        $resClose = $this->actingAs($this->directorUser)
            ->patch(route('staff.ppp.enquiries.close', $enquiry));
        $resClose->assertSessionHasNoErrors();
        $enquiry->refresh();
        $this->assertEquals('closed', $enquiry->status);
    }
}
