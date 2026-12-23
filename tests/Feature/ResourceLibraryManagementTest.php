<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\PppProject;
use App\Models\PppProjectDocument;
use App\Models\ResourceDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResourceLibraryManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected User $systemAdmin;
    protected User $intakeOfficer;
    protected User $applicantUser;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('private');

        $this->systemAdmin = User::where('email', 'admin@pipra.plateaustate.gov.ng')->firstOrFail();
        $this->intakeOfficer = User::where('email', 'intake@pipra.plateaustate.gov.ng')->firstOrFail();
        $this->applicantUser = User::firstOrCreate(
            ['email' => 'applicant.resource.test@telco.ng'],
            [
                'name' => 'Resource Test Applicant',
                'password' => Hash::make('Password@2026'),
                'is_staff' => false,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
    }

    public function test_system_admin_can_view_resources_manager_and_upload_new_resource(): void
    {
        $indexRes = $this->actingAs($this->systemAdmin)
            ->get(route('staff.resources.index'));

        $indexRes->assertStatus(200);
        $indexRes->assertSee('Resource &amp; Document Library Manager', false);

        $createRes = $this->actingAs($this->systemAdmin)
            ->get(route('staff.resources.create'));
        $createRes->assertStatus(200);

        $pdf = UploadedFile::fake()->create('Plateau_RoW_Guidelines_2026.pdf', 512, 'application/pdf');

        $storeRes = $this->actingAs($this->systemAdmin)
            ->post(route('staff.resources.store'), [
                'title'          => 'Plateau State RoW Technical Guidelines 2026',
                'category'       => 'guidelines',
                'description'    => 'Mandatory trench depth, setback, and reinstatement standards.',
                'version'        => '2026.1',
                'effective_date' => '2026-12-01',
                'is_active'      => 1,
                'document_file'  => $pdf,
            ]);

        $storeRes->assertRedirect(route('staff.resources.index'));
        $storeRes->assertSessionHasNoErrors();

        $resource = ResourceDocument::where('title', 'Plateau State RoW Technical Guidelines 2026')->first();
        $this->assertNotNull($resource);
        $this->assertEquals('pdf', $resource->file_extension);
        $this->assertTrue($resource->is_active);
        $this->assertEquals($this->systemAdmin->id, $resource->uploaded_by);
        Storage::disk('public')->assertExists($resource->file_path);

        $this->assertDatabaseHas('audit_logs', [
            'action'         => 'resource.created',
            'auditable_type' => 'ResourceDocument',
            'auditable_id'   => $resource->id,
        ]);

        // Public visitor can view and download the uploaded resource
        $publicIndex = $this->get(route('resources.index'));
        $publicIndex->assertStatus(200);
        $publicIndex->assertSee('Plateau State RoW Technical Guidelines 2026');

        $downloadRes = $this->get(route('resources.download', $resource->id));
        $downloadRes->assertStatus(200);
        $downloadRes->assertDownload('plateau-state-row-technical-guidelines-2026.pdf');

        $resource->refresh();
        $this->assertEquals(1, $resource->download_count);
    }

    public function test_system_admin_can_edit_replace_file_toggle_and_delete_resource(): void
    {
        $oldFile = UploadedFile::fake()->create('old_manual.pdf', 200, 'application/pdf');
        $oldPath = $oldFile->storeAs('resources/pff_framework', 'pff-manual-old.pdf', 'public');

        $resource = ResourceDocument::create([
            'title'          => 'PFF Operational Manual Draft',
            'slug'           => 'pff-operational-manual-draft-' . uniqid(),
            'category'       => 'pff_framework',
            'description'    => 'Initial manual draft',
            'file_path'      => $oldPath,
            'file_size'      => 204800,
            'file_extension' => 'pdf',
            'version'        => '1.0',
            'effective_date' => '2026-01-01',
            'is_active'      => true,
            'uploaded_by'    => $this->systemAdmin->id,
        ]);

        $editRes = $this->actingAs($this->systemAdmin)
            ->get(route('staff.resources.edit', $resource));
        $editRes->assertStatus(200);
        $editRes->assertSee('File Present');

        $newFile = UploadedFile::fake()->create('final_manual.pdf', 400, 'application/pdf');

        $updateRes = $this->actingAs($this->systemAdmin)
            ->put(route('staff.resources.update', $resource), [
                'title'          => 'PFF Operational Manual Final',
                'category'       => 'pff_framework',
                'description'    => 'Updated final manual',
                'version'        => '2.0',
                'effective_date' => '2026-12-15',
                'is_active'      => 1,
                'document_file'  => $newFile,
            ]);

        $updateRes->assertRedirect(route('staff.resources.index'));
        $resource->refresh();

        $this->assertEquals('PFF Operational Manual Final', $resource->title);
        $this->assertEquals('2.0', $resource->version);
        $this->assertNotEquals($oldPath, $resource->file_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($resource->file_path);

        // Toggle visibility to hidden
        $toggleRes = $this->actingAs($this->systemAdmin)
            ->patch(route('staff.resources.toggle', $resource));
        $toggleRes->assertSessionHasNoErrors();
        $resource->refresh();
        $this->assertFalse($resource->is_active);

        // Hidden resource cannot be downloaded publicly
        $this->get(route('resources.download', $resource->id))->assertStatus(404);

        // Delete resource removes record & physical file
        $storedPath = $resource->file_path;
        $delRes = $this->actingAs($this->systemAdmin)
            ->delete(route('staff.resources.destroy', $resource));
        $delRes->assertRedirect(route('staff.resources.index'));
        $this->assertDatabaseMissing('resource_documents', ['id' => $resource->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_unauthorized_roles_cannot_manage_resources(): void
    {
        // Intake officer lacks cms.manage permission
        $this->actingAs($this->intakeOfficer)
            ->get(route('staff.resources.index'))
            ->assertStatus(403);

        $this->actingAs($this->intakeOfficer)
            ->post(route('staff.resources.store'), [])
            ->assertStatus(403);

        // Applicant user blocked by staff middleware
        $this->actingAs($this->applicantUser)
            ->get(route('staff.resources.index'))
            ->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login_for_resources_manager(): void
    {
        $this->get(route('staff.resources.index'))
            ->assertRedirect(route('login'));
    }

    public function test_resource_upload_rejects_disallowed_file_types(): void
    {
        $exe = UploadedFile::fake()->create('script.exe', 100, 'application/x-msdownload');

        $response = $this->actingAs($this->systemAdmin)
            ->post(route('staff.resources.store'), [
                'title'         => 'Invalid Executable Upload',
                'category'      => 'guidelines',
                'version'       => '1.0',
                'document_file' => $exe,
            ]);

        $response->assertSessionHasErrors('document_file');
        $this->assertDatabaseMissing('resource_documents', ['title' => 'Invalid Executable Upload']);
    }

    public function test_ppp_project_public_and_staff_document_downloads_enforce_classification(): void
    {
        $project = PppProject::create([
            'project_code'       => 'PL-PPP-RES-099',
            'slug'               => 'plateau-solar-grid-doc-test',
            'title'              => 'Plateau Solar Micro-Grid Phase II',
            'sector'             => 'Power & Renewable Energy',
            'lga'                => 'Bokkos',
            'sponsoring_mda'     => 'Plateau State Energy Corporation',
            'description'        => 'Solar hybrid micro-grid deployment across Bokkos agricultural clusters.',
            'current_stage'      => 8,
            'stage_name'         => 'Request for Qualifications (RFQ) Publication',
            'status'             => 'procurement',
            'currency'           => 'NGN',
            'published_at'       => now(),
            'created_by_user_id' => $this->systemAdmin->id,
        ]);

        $publicPath = UploadedFile::fake()->create('public_rfq.pdf', 300, 'application/pdf')
            ->store("ppp-projects/{$project->id}/documents", 'private');

        $secretPath = UploadedFile::fake()->create('confidential_model.xlsx', 300, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->store("ppp-projects/{$project->id}/documents", 'private');

        $publicDoc = PppProjectDocument::create([
            'ppp_project_id'      => $project->id,
            'title'               => 'Public RFQ Tender Notice',
            'document_category'   => 'rfq',
            'file_path'           => $publicPath,
            'file_size'           => 307200,
            'mime_type'           => 'application/pdf',
            'classification'      => 'public',
            'disclosure_approved' => true,
            'approved_by_user_id' => $this->systemAdmin->id,
            'published_at'        => now(),
        ]);

        $confidentialDoc = PppProjectDocument::create([
            'ppp_project_id'      => $project->id,
            'title'               => 'Confidential Financial Sensitivity Model',
            'document_category'   => 'feasibility_study',
            'file_path'           => $secretPath,
            'file_size'           => 307200,
            'mime_type'           => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'classification'      => 'confidential',
            'disclosure_approved' => false,
        ]);

        // Public visitor can download public disclosure-approved document
        $this->get(route('projects.documents.download', [$project->slug, $publicDoc->id]))
            ->assertStatus(200)
            ->assertDownload('public-rfq-tender-notice.pdf');

        // Public visitor is blocked from confidential unapproved document
        $this->get(route('projects.documents.download', [$project->slug, $confidentialDoc->id]))
            ->assertStatus(403);

        // Staff user can download internal/confidential document from staff workspace
        $this->actingAs($this->systemAdmin)
            ->get(route('staff.ppp.projects.documents.download', [$project, $confidentialDoc]))
            ->assertStatus(200)
            ->assertDownload('confidential-financial-sensitivity-model.xlsx');
    }
}
