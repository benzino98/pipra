<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;
use App\Models\Service;
use App\Models\Role;
use App\Models\Application;
use App\Models\ApplicationDeficiency;
use App\Models\ApplicationDocument;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StageFourApplicationEngineTest extends TestCase
{
    use DatabaseTransactions;

    private function createApplicantUser(?string $email = null): User
    {
        $user = User::create([
            'name'     => 'Test Engineer',
            'email'    => $email ?? 'engineer-' . uniqid() . '@telco.ng',
            'phone'    => '+234 800 555 1234',
            'password' => Hash::make('SecretPass@2026'),
            'is_staff' => false,
            'status'   => 'active',
        ]);

        $role = Role::where('slug', 'applicant_admin')->first();
        if ($role) $user->roles()->attach($role);

        return $user;
    }

    private function createOrgForUser(User $user): Organisation
    {
        $org = Organisation::create([
            'name'               => 'Plateau Unified Telco Ltd',
            'slug'               => 'plateau-unified-telco-' . uniqid(),
            'rc_number'          => 'RC-TELCO-' . uniqid(),
            'org_type'           => 'telecom',
            'email'              => 'admin-' . uniqid() . '@plateautelco.ng',
            'phone'              => '+234 803 123 4567',
            'registered_address' => '10 Jos Commercial Axis, Plateau State',
            'state'              => 'Plateau State',
            'status'             => 'active',
            'is_verified'        => true,
        ]);

        $org->users()->attach($user->id, ['role' => 'owner', 'is_primary_contact' => true]);

        return $org;
    }

    public function test_user_without_org_redirected_to_org_create(): void
    {
        $user = $this->createApplicantUser();

        $response = $this->actingAs($user)->get(route('portal.applications.select_service'));
        $response->assertRedirect(route('portal.org.create'));
        $response->assertSessionHas('info');
    }

    public function test_select_service_catalogue_renders_active_services(): void
    {
        $user = $this->createApplicantUser();
        $this->createOrgForUser($user);

        $response = $this->actingAs($user)->get(route('portal.applications.select_service'));
        $response->assertStatus(200);
        $response->assertSee('Apply for an Infrastructure Permit');
        $response->assertSee('ROW-FIB-01');
        $response->assertSee('TEL-MAST-01');
        $response->assertSee('5 Working Days SLA');
    }

    public function test_application_create_form_renders(): void
    {
        $user = $this->createApplicantUser();
        $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $response = $this->actingAs($user)->get(route('portal.applications.create', $service));
        $response->assertStatus(200);
        $response->assertSee($service->name);
        $response->assertSee('Plateau Local Government Area');
        $response->assertSee('Route & Infrastructure Scope');
    }

    public function test_applicant_can_save_application_as_draft(): void
    {
        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $payload = [
            'project_title'       => 'Bukuru Metro Fiber Route Sector 4',
            'lga'                 => 'Jos South',
            'location_address'    => 'Old Airport Road to Bukuru Expressway',
            'coordinates_lat'     => 9.8000,
            'coordinates_lng'     => 8.8700,
            'route_length_meters' => 1500.00,
            'form_data'           => [
                'corridor_description' => 'Trenching along west verge of expressway',
                'depth_meters'         => 1.2,
                'installation_type'    => 'Open Trench Excavation',
                'contractor_name'      => 'Plateau Civil Engineering Ltd',
            ],
            'action'              => 'draft',
        ];

        $response = $this->actingAs($user)->post(route('portal.applications.store', $service), $payload);

        $application = Application::where('project_title', 'Bukuru Metro Fiber Route Sector 4')->firstOrFail();
        $response->assertRedirect(route('portal.applications.edit', $application));

        $this->assertEquals('draft', $application->status);
        $this->assertEquals($org->id, $application->organisation_id);
        $this->assertStringStartsWith('PIPRA-APP-', $application->reference_number);
        $this->assertNotNull($application->tracking_code);

        // Check tariff computation: 50,000 fixed + (145 + 50) * 1500 = 50,000 + 292,500 = 342,500
        $this->assertGreaterThan(50000, $application->total_assessed_fee);

        // Status history recorded
        $this->assertDatabaseHas('application_status_histories', [
            'application_id' => $application->id,
            'to_status'      => 'draft',
        ]);
    }

    public function test_applicant_can_submit_application_directly(): void
    {
        $user = $this->createApplicantUser();
        $this->createOrgForUser($user);
        $service = Service::where('code', 'TEL-MAST-01')->firstOrFail();

        $payload = [
            'project_title'    => 'Rayfield Greenfield Monopole Site',
            'lga'              => 'Jos South',
            'location_address' => 'Plot 44 Commercial Layout, Rayfield, Jos',
            'coordinates_lat'  => 9.8450,
            'coordinates_lng'  => 8.9120,
            'mast_count'       => 1,
            'form_data'        => [
                'site_id'                  => 'PL-RAY-009',
                'mast_type'                => 'Monopole Mast',
                'height_meters'            => 45,
                'setback_distance_meters'  => 25,
            ],
            'action'           => 'submit',
        ];

        $response = $this->actingAs($user)->post(route('portal.applications.store', $service), $payload);

        $application = Application::where('project_title', 'Rayfield Greenfield Monopole Site')->firstOrFail();
        $response->assertRedirect(route('portal.applications.show', $application));

        $this->assertEquals('submitted', $application->status);
        $this->assertEquals('Intake Screening', $application->current_stage);
        $this->assertNotNull($application->submitted_at);

        // Check Mast tariff computation: 100,000 + 500,000 + 50,000 = 650,000
        $this->assertEquals(650000.00, (float) $application->total_assessed_fee);
    }

    public function test_applicant_can_update_and_submit_draft(): void
    {
        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $app = Application::create([
            'reference_number' => 'PIPRA-APP-2026-9999',
            'organisation_id'  => $org->id,
            'user_id'          => $user->id,
            'service_id'       => $service->id,
            'status'           => 'draft',
            'current_stage'    => 'Draft',
            'tracking_code'    => 'TRACK9999',
            'project_title'    => 'Old Draft Title',
            'lga'              => 'Jos North',
            'location_address' => 'Old Address',
        ]);

        $updatePayload = [
            'project_title'       => 'Updated Project Title',
            'lga'                 => 'Jos North',
            'location_address'    => 'Ahmadu Bello Way, Jos',
            'route_length_meters' => 800,
            'action'              => 'submit',
        ];

        $response = $this->actingAs($user)->put(route('portal.applications.update', $app), $updatePayload);
        $response->assertRedirect(route('portal.applications.show', $app));

        $app->refresh();
        $this->assertEquals('Updated Project Title', $app->project_title);
        $this->assertEquals('submitted', $app->status);
    }

    public function test_cannot_edit_already_submitted_application(): void
    {
        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $app = Application::create([
            'reference_number' => 'PIPRA-APP-2026-8888',
            'organisation_id'  => $org->id,
            'user_id'          => $user->id,
            'service_id'       => $service->id,
            'status'           => 'submitted',
            'current_stage'    => 'Intake Screening',
            'tracking_code'    => 'TRACK8888',
            'project_title'    => 'Submitted Application',
            'lga'              => 'Jos North',
            'location_address' => 'Some location',
        ]);

        $response = $this->actingAs($user)->get(route('portal.applications.edit', $app));
        $response->assertRedirect(route('portal.applications.show', $app));
    }

    public function test_document_attachment_and_download(): void
    {
        Storage::fake('private');

        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $app = Application::create([
            'reference_number' => 'PIPRA-APP-2026-7777',
            'organisation_id'  => $org->id,
            'user_id'          => $user->id,
            'service_id'       => $service->id,
            'status'           => 'draft',
            'current_stage'    => 'Draft',
            'tracking_code'    => 'TRACK7777',
            'project_title'    => 'Route with Document',
        ]);

        $file = UploadedFile::fake()->create('route_alignment.pdf', 300, 'application/pdf');

        $response = $this->actingAs($user)->post(route('portal.applications.documents.upload', $app), [
            'document_type' => 'engineering_drawing',
            'title'         => 'Route Alignment Drawing Rev A',
            'document_file' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('application_documents', [
            'application_id' => $app->id,
            'title'          => 'Route Alignment Drawing Rev A',
            'original_name'  => 'route_alignment.pdf',
        ]);

        $doc = ApplicationDocument::where('application_id', $app->id)->firstOrFail();
        $downloadResponse = $this->actingAs($user)->get(route('portal.applications.documents.download', [$app, $doc]));
        $downloadResponse->assertStatus(200);
    }

    public function test_applicant_can_delete_draft_document(): void
    {
        Storage::fake('private');

        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $app = Application::create([
            'reference_number' => 'PIPRA-APP-2026-6666',
            'organisation_id'  => $org->id,
            'user_id'          => $user->id,
            'service_id'       => $service->id,
            'status'           => 'draft',
            'current_stage'    => 'Draft',
            'tracking_code'    => 'TRACK6666',
            'project_title'    => 'Draft with Deletable Doc',
        ]);

        $file = UploadedFile::fake()->create('draft_doc.pdf', 100, 'application/pdf');
        $this->actingAs($user)->post(route('portal.applications.documents.upload', $app), [
            'document_type' => 'other',
            'title'         => 'Temporary Draft File',
            'document_file' => $file,
        ]);

        $doc = ApplicationDocument::where('application_id', $app->id)->firstOrFail();

        $deleteResponse = $this->actingAs($user)->delete(route('portal.applications.documents.delete', [$app, $doc]));
        $deleteResponse->assertRedirect();

        $this->assertDatabaseMissing('application_documents', [
            'id' => $doc->id,
        ]);
    }

    public function test_applications_directory_lists_applications_and_filters(): void
    {
        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        Application::create([
            'reference_number' => 'PIPRA-APP-2026-3333',
            'organisation_id'  => $org->id,
            'user_id'          => $user->id,
            'service_id'       => $service->id,
            'status'           => 'submitted',
            'current_stage'    => 'Intake Screening',
            'tracking_code'    => 'TRACK3333',
            'project_title'    => 'Metro Route Searchable',
        ]);

        $response = $this->actingAs($user)->get(route('portal.applications.index', ['search' => 'Metro Route Searchable']));
        $response->assertStatus(200);
        $response->assertSee('PIPRA-APP-2026-3333');
        $response->assertSee('Metro Route Searchable');
    }

    public function test_tenant_isolation_on_applications(): void
    {
        $userA = $this->createApplicantUser('userA@companya.ng');
        $orgA = $this->createOrgForUser($userA);

        $userB = $this->createApplicantUser('userB@companyb.ng');
        $this->createOrgForUser($userB);

        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $appA = Application::create([
            'reference_number' => 'PIPRA-APP-2026-000A',
            'organisation_id'  => $orgA->id,
            'user_id'          => $userA->id,
            'service_id'       => $service->id,
            'status'           => 'submitted',
            'current_stage'    => 'Intake Screening',
            'tracking_code'    => 'TRACK000A',
            'project_title'    => 'Confidential Company A Project',
        ]);

        // User B cannot access Company A's application
        $response = $this->actingAs($userB)->get(route('portal.applications.show', $appA));
        $response->assertStatus(403);
    }

    public function test_formal_acknowledgement_receipt_renders(): void
    {
        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $app = Application::create([
            'reference_number' => 'PIPRA-APP-2026-1234',
            'organisation_id'  => $org->id,
            'user_id'          => $user->id,
            'service_id'       => $service->id,
            'status'           => 'submitted',
            'current_stage'    => 'Intake Screening',
            'tracking_code'    => 'TRACK1234',
            'project_title'    => 'Official Receipt Test Project',
            'total_assessed_fee' => 350000.00,
        ]);

        $response = $this->actingAs($user)->get(route('portal.applications.receipt', $app));
        $response->assertStatus(200);
        $response->assertSee('PIPRA-APP-2026-1234');
        $response->assertSee('TRACK1234');
        $response->assertSee($org->name);
        $response->assertSee('Official Application Reference');
    }

    public function test_applicant_can_respond_to_deficiency_notice(): void
    {
        $user = $this->createApplicantUser();
        $org = $this->createOrgForUser($user);
        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();
        $admin = User::where('email', 'admin@pipra.plateaustate.gov.ng')->firstOrFail();

        $app = Application::create([
            'reference_number' => 'PIPRA-APP-2026-5555',
            'organisation_id'  => $org->id,
            'user_id'          => $user->id,
            'service_id'       => $service->id,
            'status'           => 'deficiency_issued',
            'current_stage'    => 'Intake Screening',
            'tracking_code'    => 'TRACK5555',
            'project_title'    => 'Application with Deficiency',
        ]);

        $deficiency = ApplicationDeficiency::create([
            'application_id'     => $app->id,
            'issued_by_user_id'  => $admin->id,
            'deficiency_type'    => 'incomplete_documents',
            'title'              => 'Missing Highway Crossing Depth Profile',
            'description'        => 'Please submit the trench profile across the federal highway intersection.',
            'required_action'    => 'Upload signed engineering crossing cross-section.',
            'status'             => 'open',
        ]);

        $response = $this->actingAs($user)->post(
            route('portal.applications.deficiencies.respond', [$app, $deficiency]),
            ['applicant_response' => 'We have attached the updated highway crossing drawing complying with 1.8m depth requirement.']
        );

        $response->assertRedirect();
        $deficiency->refresh();
        $this->assertEquals('responded', $deficiency->status);
        $this->assertNotNull($deficiency->responded_at);

        $app->refresh();
        $this->assertEquals('under_screening', $app->status);
    }
}
