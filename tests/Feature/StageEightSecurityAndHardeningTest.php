<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;
use App\Models\Service;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\OrganisationKycDocument;
use App\Models\AuditLog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StageEightSecurityAndHardeningTest extends TestCase
{
    use DatabaseTransactions;

    protected User $applicantA;
    protected User $applicantB;
    protected User $staffUser;
    protected Organisation $orgA;
    protected Organisation $orgB;
    protected Service $service;
    protected Application $appA;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('private');

        // Applicant A
        $this->applicantA = User::firstOrCreate(
            ['email' => 'operator.a@security-audit.ng'],
            [
                'name' => 'Operator Alpha Lead',
                'password' => Hash::make('Operator@Secure2026'),
                'is_staff' => false,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->orgA = Organisation::firstOrCreate(
            ['rc_number' => 'RC-SEC-ALPHA-01'],
            [
                'name' => 'Alpha Infrastructure Network Ltd',
                'slug' => 'alpha-infrastructure-network-ltd',
                'type' => 'telecom',
                'email' => 'legal@alphainfra.ng',
                'phone' => '+2348030000001',
                'address' => 'Jos Commercial District',
                'kyc_status' => 'verified',
            ]
        );
        if (!$this->orgA->users()->where('user_id', $this->applicantA->id)->exists()) {
            $this->orgA->users()->attach($this->applicantA->id, ['role' => 'owner']);
        }

        // Applicant B (separate corporate entity)
        $this->applicantB = User::firstOrCreate(
            ['email' => 'operator.b@security-audit.ng'],
            [
                'name' => 'Operator Beta Lead',
                'password' => Hash::make('Operator@Secure2026'),
                'is_staff' => false,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->orgB = Organisation::firstOrCreate(
            ['rc_number' => 'RC-SEC-BETA-02'],
            [
                'name' => 'Beta Power Grid Consortium',
                'slug' => 'beta-power-grid-consortium',
                'type' => 'power',
                'email' => 'regulatory@betapower.ng',
                'phone' => '+2348030000002',
                'address' => 'Bukuru Expressway, Jos',
                'kyc_status' => 'verified',
            ]
        );
        if (!$this->orgB->users()->where('user_id', $this->applicantB->id)->exists()) {
            $this->orgB->users()->attach($this->applicantB->id, ['role' => 'owner']);
        }

        // Staff Admin
        $this->staffUser = User::firstOrCreate(
            ['email' => 'admin@pipra.plateaustate.gov.ng'],
            [
                'name' => 'PIPRA Security Officer',
                'password' => Hash::make('Pipra@Secure2026'),
                'is_staff' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->service = Service::where('code', 'TEL-MAST-01')->first() ?? Service::first();

        // Application belonging to Org A
        $this->appA = Application::create([
            'reference_number' => 'PIPRA-APP-SEC-001',
            'tracking_code' => 'TRK-SEC-001',
            'organisation_id' => $this->orgA->id,
            'user_id' => $this->applicantA->id,
            'service_id' => $this->service->id,
            'status' => 'submitted',
            'current_stage' => 'Intake Screening',
            'project_title' => 'Alpha Mast Erection Rayfield',
            'lga' => 'Jos South',
            'submitted_at' => now(),
        ]);
    }

    public function test_idor_applicant_b_cannot_view_applicant_a_application(): void
    {
        // Applicant B attempts to access Org A's application
        $response = $this->actingAs($this->applicantB)
            ->get(route('portal.applications.show', $this->appA));

        // Expect 403 Forbidden due to tenant isolation
        $response->assertStatus(403);
    }

    public function test_idor_applicant_b_cannot_download_applicant_a_application_document(): void
    {
        $fakeFile = UploadedFile::fake()->create('confidential_drawing.pdf', 500, 'application/pdf');
        $filePath = $fakeFile->store("applications/{$this->appA->id}/documents", 'private');

        $doc = ApplicationDocument::create([
            'application_id' => $this->appA->id,
            'document_type' => 'STRUCT_ENG_CALC',
            'title' => 'Proprietary Structural Design',
            'file_path' => $filePath,
            'original_name' => 'confidential_drawing.pdf',
            'file_size' => 512000,
            'mime_type' => 'application/pdf',
            'status' => 'submitted',
        ]);

        // Applicant B attempts to download Org A's document
        $response = $this->actingAs($this->applicantB)
            ->get(route('portal.applications.documents.download', [$this->appA, $doc]));

        $response->assertStatus(403);
    }

    public function test_idor_applicant_b_cannot_view_or_download_applicant_a_kyc_dossier(): void
    {
        $fakeKyc = UploadedFile::fake()->create('cac_certificate.pdf', 300, 'application/pdf');
        $kycPath = $fakeKyc->store("organisations/{$this->orgA->id}/kyc", 'private');

        $kycDoc = OrganisationKycDocument::create([
            'organisation_id' => $this->orgA->id,
            'document_type' => 'cac_certificate',
            'title' => 'CAC Certificate of Incorporation',
            'file_path' => $kycPath,
            'original_name' => 'cac_certificate.pdf',
            'file_size' => 307200,
            'mime_type' => 'application/pdf',
            'status' => 'verified',
        ]);

        // Applicant B attempts to download Org A's KYC document
        $resDownload = $this->actingAs($this->applicantB)
            ->get(route('portal.org.kyc.download', [$this->orgA, $kycDoc]));

        $resDownload->assertStatus(403);

        // Applicant B attempts to view Org A's profile
        $resProfile = $this->actingAs($this->applicantB)
            ->get(route('portal.org.show', $this->orgA));

        $resProfile->assertStatus(403);
    }

    public function test_applicant_blocked_from_all_staff_routes(): void
    {
        $staffRoutes = [
            route('staff.dashboard'),
            route('staff.applications.index'),
            route('staff.permits.index'),
            route('staff.reports.index'),
            route('staff.ppp.projects.index'),
            route('staff.grm.index'),
            route('staff.notifications.index'),
        ];

        foreach ($staffRoutes as $url) {
            $response = $this->actingAs($this->applicantA)->get($url);
            $this->assertEquals(403, $response->status(), "Applicant was not blocked from staff route: {$url}");
        }
    }

    public function test_unauthenticated_guests_redirected_to_login_for_protected_routes(): void
    {
        $protectedRoutes = [
            route('portal.dashboard'),
            route('portal.applications.index'),
            route('staff.dashboard'),
            route('staff.reports.index'),
        ];

        foreach ($protectedRoutes as $url) {
            $response = $this->get($url);
            $response->assertRedirect(route('login'));
        }
    }

    public function test_file_upload_enforces_mime_and_extension_validation(): void
    {
        // Malicious executable file disguised as drawing
        $fakeExe = UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload');

        $response = $this->actingAs($this->applicantA)
            ->post(route('portal.applications.documents.upload', $this->appA), [
                'document_type' => 'TOWER_STRUCT_DRAWING',
                'title' => 'Malicious File',
                'document_file' => $fakeExe,
            ]);

        $response->assertSessionHasErrors('document_file');
        $this->assertDatabaseMissing('application_documents', [
            'original_name' => 'malware.exe',
        ]);
    }

    public function test_audit_trail_immutably_records_critical_actions(): void
    {
        $initialAuditCount = AuditLog::count();

        // Trigger staff viewing / exporting
        $this->actingAs($this->staffUser)->get(route('staff.reports.export.applications'));

        $this->assertGreaterThan($initialAuditCount, AuditLog::count());

        $latestLog = AuditLog::latest('id')->first();
        $this->assertEquals($this->staffUser->id, $latestLog->user_id);
        $this->assertEquals('report.export_applications', $latestLog->action);
        $this->assertNotNull($latestLog->ip_address);
    }
}
