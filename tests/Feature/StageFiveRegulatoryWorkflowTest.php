<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;
use App\Models\Service;
use App\Models\Application;
use App\Models\ApplicationDeficiency;
use App\Models\Inspection;
use App\Models\SecurityClearance;
use App\Models\FeeAssessment;
use App\Models\Payment;
use App\Models\Permit;
use App\Services\RegulatoryWorkflowService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StageFiveRegulatoryWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    private function getStaffAdmin(): User
    {
        return User::where('email', 'admin@pipra.plateaustate.gov.ng')->firstOrFail();
    }

    private function getDirector(): User
    {
        return User::where('email', 'director.regulatory@pipra.plateaustate.gov.ng')->firstOrFail();
    }

    private function createApplicantWithApplication(): array
    {
        $applicant = User::create([
            'name'     => 'Applicant Operator',
            'email'    => 'operator-' . uniqid() . '@telco.ng',
            'phone'    => '+234 800 111 2233',
            'password' => Hash::make('Password@2026'),
            'is_staff' => false,
            'status'   => 'active',
        ]);

        $org = Organisation::create([
            'name'               => 'Apex Broadband Plateau Ltd',
            'slug'               => 'apex-broadband-' . uniqid(),
            'rc_number'          => 'RC-' . rand(100000, 999999),
            'org_type'           => 'telecom',
            'email'              => 'admin-' . uniqid() . '@apexbroadband.ng',
            'phone'              => '+234 800 222 3344',
            'registered_address' => '5 Murtala Mohammed Way, Jos',
            'state'              => 'Plateau State',
            'status'             => 'active',
            'is_verified'        => true,
        ]);
        $org->users()->attach($applicant->id, ['role' => 'owner', 'is_primary_contact' => true]);

        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();

        $application = Application::create([
            'reference_number'    => 'PIPRA-APP-2026-' . rand(1000, 9999),
            'organisation_id'     => $org->id,
            'user_id'             => $applicant->id,
            'service_id'          => $service->id,
            'status'              => 'submitted',
            'current_stage'       => 'Intake Screening',
            'tracking_code'       => 'TRACK' . rand(1000, 9999),
            'project_title'       => 'Jos North Metropolitan Duct Route A',
            'lga'                 => 'Jos North',
            'location_address'    => 'Tafawa Balewa Way to Polo Roundabout',
            'route_length_meters' => 2000.00,
            'submitted_at'        => now(),
            'total_assessed_fee'  => 440000.00,
        ]);

        return [$applicant, $org, $service, $application];
    }

    public function test_staff_dashboard_renders_with_operational_queues(): void
    {
        $staff = $this->getStaffAdmin();

        $response = $this->actingAs($staff)->get(route('staff.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Regulatory Operations Dashboard');
        $response->assertSee('Intake / Screening');
        $response->assertSee('Technical Review');
        $response->assertSee('Active Regulatory Workflow Queue');
    }

    public function test_staff_can_view_application_queue(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->get(route('staff.applications.index'));
        $response->assertStatus(200);
        $response->assertSee($app->reference_number);
        $response->assertSee($org->name);
    }

    public function test_staff_can_open_application_workspace(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->get(route('staff.applications.show', $app));
        $response->assertStatus(200);
        $response->assertSee($app->reference_number);
        $response->assertSee('Geographic Location');
        $response->assertSee('Document Verification');
    }

    public function test_officer_can_start_completeness_screening(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->post(route('staff.applications.screening.start', $app));
        $response->assertRedirect();

        $app->refresh();
        $this->assertEquals('under_screening', $app->status);
        $this->assertEquals($staff->id, $app->assigned_to_user_id);
        $this->assertNotNull($app->screening_started_at);
    }

    public function test_officer_can_issue_deficiency_notice_and_pause_sla_clock(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->post(route('staff.applications.screening.deficiency', $app), [
            'title'           => 'Trench Cross-Section Required',
            'deficiency_type' => 'technical_clarification',
            'description'     => 'The road crossing profile does not indicate protective steel sleeve casing.',
            'required_action' => 'Upload updated engineering drawing showing steel casing detail.',
            'due_date'        => now()->addDays(5)->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        $app->refresh();

        $this->assertEquals('deficiency_issued', $app->status);
        $this->assertTrue($app->is_clock_paused);
        $this->assertStringContainsString('Trench Cross-Section Required', $app->clock_paused_reason);

        $this->assertDatabaseHas('application_deficiencies', [
            'application_id' => $app->id,
            'title'          => 'Trench Cross-Section Required',
            'status'         => 'open',
        ]);
    }

    public function test_officer_can_complete_screening(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->post(route('staff.applications.screening.complete', $app), [
            'notes' => 'All mandatory CAC, NCC license, and GIS survey documents verified.'
        ]);

        $response->assertRedirect();
        $app->refresh();

        $this->assertEquals('technical_review', $app->status);
        $this->assertFalse($app->is_clock_paused);
        $this->assertNotNull($app->completeness_confirmed_at);
    }

    public function test_officer_can_assign_lead_reviewer(): void
    {
        $staff = $this->getStaffAdmin();
        $director = $this->getDirector();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->post(route('staff.applications.assign', $app), [
            'assigned_to_user_id' => $director->id,
            'assigned_department' => 'Engineering & Civil Infrastructure Unit',
        ]);

        $response->assertRedirect();
        $app->refresh();
        $this->assertEquals($director->id, $app->assigned_to_user_id);
    }

    public function test_technical_reviewer_can_submit_evaluation(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->post(route('staff.applications.technical_review', $app), [
            'recommendation' => 'approve_for_inspection',
            'notes'          => 'Wayleave alignment verified. Proceed to site inspection.',
        ]);

        $response->assertRedirect();
        $app->refresh();
        $this->assertEquals('inspection_scheduled', $app->status);
    }

    public function test_officer_can_schedule_site_inspection(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->post(route('staff.applications.inspections.schedule', $app), [
            'scheduled_at'       => now()->addDays(2)->format('Y-m-d H:i:s'),
            'inspector_user_id'  => $staff->id,
            'inspection_type'    => 'site_verification',
            'site_contact_phone' => '+234 803 999 8888',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inspections', [
            'application_id' => $app->id,
            'status'         => 'scheduled',
        ]);
    }

    public function test_inspector_can_record_field_findings(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $insp = Inspection::create([
            'application_id'    => $app->id,
            'inspection_number' => 'INSP-2026-TEST',
            'inspection_type'   => 'site_verification',
            'scheduled_at'      => now(),
            'inspector_user_id' => $staff->id,
            'status'            => 'scheduled',
        ]);

        $response = $this->actingAs($staff)->post(route('staff.inspections.findings', $insp), [
            'actual_latitude'  => 9.8965,
            'actual_longitude' => 8.8583,
            'findings_summary' => 'Physical route inspected. Road verge clear of drainage obstructions.',
            'recommendation'   => 'approve',
        ]);

        $response->assertRedirect();
        $insp->refresh();
        $this->assertEquals('completed', $insp->status);
        $this->assertEquals('approve', $insp->recommendation);

        $app->refresh();
        $this->assertEquals('fee_assessed', $app->status);
    }

    public function test_officer_can_request_and_update_security_clearance(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($staff)->post(route('staff.applications.security_clearance.request', $app), [
            'external_agency'           => 'Department of State Services (DSS)',
            'agency_tracking_reference' => 'DSS/PL/001',
            'notes'                     => 'Tower location adjacent to government security corridor.',
        ]);

        $response->assertRedirect();
        $sc = SecurityClearance::where('application_id', $app->id)->firstOrFail();
        $this->assertEquals('pending', $sc->status);

        // Update clearance to cleared
        $updateResponse = $this->actingAs($staff)->post(route('staff.security_clearance.update', $sc), [
            'status' => 'cleared',
            'notes'  => 'Security clearance affirmed with no reservations.',
        ]);

        $updateResponse->assertRedirect();
        $sc->refresh();
        $this->assertEquals('cleared', $sc->status);
    }

    public function test_officer_can_generate_fee_assessment_and_verify_payment(): void
    {
        $staff = $this->getStaffAdmin();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        // 1. Generate demand notice
        $assessResponse = $this->actingAs($staff)->post(route('staff.applications.assessments.generate', $app), [
            'penalties' => 0.00,
            'waivers'   => 0.00,
            'notes'     => 'Statutory RoW billing per approved gazette.',
        ]);
        $assessResponse->assertRedirect();

        $assessment = FeeAssessment::where('application_id', $app->id)->firstOrFail();
        $this->assertGreaterThan(0, $assessment->total_amount);

        // 2. Record payment receipt
        $payResponse = $this->actingAs($staff)->post(route('staff.assessments.payments.record', $assessment), [
            'amount'                => $assessment->total_amount,
            'transaction_reference' => 'RRR-2026-987654321',
            'payment_channel'       => 'bank_transfer',
            'payer_name'            => $org->name,
        ]);
        $payResponse->assertRedirect();

        $payment = Payment::where('fee_assessment_id', $assessment->id)->firstOrFail();
        $this->assertEquals('pending', $payment->status);

        // 3. Verify payment by finance
        $verifyResponse = $this->actingAs($staff)->post(route('staff.payments.verify', $payment), [
            'notes' => 'Confirmed on Plateau State TSA Account at Zenith Bank.'
        ]);
        $verifyResponse->assertRedirect();

        $payment->refresh();
        $this->assertEquals('verified', $payment->status);

        $app->refresh();
        $this->assertEquals('payment_verified', $app->status);
        $this->assertEquals('paid', $app->payment_status);
    }

    public function test_director_can_approve_application_and_issue_permit(): void
    {
        Storage::fake('private');

        $director = $this->getDirector();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();
        $app->update(['status' => 'payment_verified']);

        // 1. Executive Approval
        $approvalResponse = $this->actingAs($director)->post(route('staff.applications.decision', $app), [
            'decision' => 'approved',
            'notes'    => 'Approved for statutory permit issuance under PIPRA Law 2017.',
        ]);
        $approvalResponse->assertRedirect();

        $app->refresh();
        $this->assertEquals('approved', $app->status);
        $this->assertEquals($director->id, $app->decided_by_user_id);

        // 2. Issue Permit & PDF
        $permitResponse = $this->actingAs($director)->post(route('staff.applications.permit.issue', $app));
        $permit = Permit::where('application_id', $app->id)->firstOrFail();
        $permitResponse->assertRedirect(route('staff.permits.show', $permit));

        $this->assertEquals('active', $permit->status);
        $this->assertStringStartsWith('PLSG/PIPRA/PERM/', $permit->permit_number);
        $this->assertNotNull($permit->verification_token);
        $this->assertTrue($permit->isValid());

        // Verify PDF file was generated and exists on private disk
        $this->assertNotNull($permit->permit_pdf_path);
        Storage::disk('private')->assertExists($permit->permit_pdf_path);

        // Verify PDF download route
        $pdfResponse = $this->actingAs($director)->get(route('staff.permits.pdf', $permit));
        $pdfResponse->assertStatus(200);
    }

    public function test_staff_can_suspend_and_reinstate_issued_permit(): void
    {
        $director = $this->getDirector();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $permit = Permit::create([
            'permit_number'      => 'PLSG/PIPRA/PERM/2026/TEST',
            'application_id'     => $app->id,
            'organisation_id'    => $org->id,
            'service_id'         => $service->id,
            'issue_date'         => now(),
            'expiry_date'        => now()->addYear(),
            'status'             => 'active',
            'issued_by_user_id'  => $director->id,
            'verification_token' => 'TOKEN12345',
            'verification_url'   => 'http://localhost/verify?code=TOKEN12345',
        ]);

        // Suspend
        $suspendResponse = $this->actingAs($director)->post(route('staff.permits.suspend', $permit), [
            'suspension_reason' => 'Failure to reinstate asphalt carriageway within 48h.',
        ]);
        $suspendResponse->assertRedirect();

        $permit->refresh();
        $this->assertEquals('suspended', $permit->status);
        $this->assertFalse($permit->isValid());

        // Reinstate
        $reinstateResponse = $this->actingAs($director)->post(route('staff.permits.reinstate', $permit));
        $reinstateResponse->assertRedirect();

        $permit->refresh();
        $this->assertEquals('active', $permit->status);
        $this->assertTrue($permit->isValid());
    }

    public function test_public_permit_verification_endpoint_validates_issued_permit(): void
    {
        $director = $this->getDirector();
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $permit = Permit::create([
            'permit_number'      => 'PLSG/PIPRA/PERM/2026/7788',
            'application_id'     => $app->id,
            'organisation_id'    => $org->id,
            'service_id'         => $service->id,
            'issue_date'         => now(),
            'expiry_date'        => now()->addYear(),
            'status'             => 'active',
            'issued_by_user_id'  => $director->id,
            'verification_token' => 'VERIFY7788',
            'verification_url'   => 'http://localhost/verify?code=PLSG/PIPRA/PERM/2026/7788',
        ]);

        $response = $this->get(route('verify.permit', ['code' => 'PLSG/PIPRA/PERM/2026/7788']));
        $response->assertStatus(200);
        $response->assertSee('PLSG/PIPRA/PERM/2026/7788');
        $response->assertSee($org->name);
        $response->assertSee('Official & Valid Permit Certificate');
    }

    public function test_non_staff_user_blocked_from_staff_workspace_with_403(): void
    {
        [$applicant, $org, $service, $app] = $this->createApplicantWithApplication();

        $response = $this->actingAs($applicant)->get(route('staff.dashboard'));
        $response->assertStatus(403);

        $response2 = $this->actingAs($applicant)->get(route('staff.applications.show', $app));
        $response2->assertStatus(403);
    }
}
