<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Service;
use App\Models\FeeVersion;
use App\Models\PppProject;
use App\Models\WorkingDay;
use App\Models\Organisation;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class StageOneArchitectureTest extends TestCase
{
    use DatabaseTransactions;

    public function test_core_roles_and_permissions_are_seeded(): void
    {
        $this->assertDatabaseHas('roles', ['slug' => 'system_admin']);
        $this->assertDatabaseHas('roles', ['slug' => 'approving_director']);
        $this->assertDatabaseHas('roles', ['slug' => 'technical_reviewer']);
        $this->assertDatabaseHas('roles', ['slug' => 'intake_officer']);
        $this->assertDatabaseHas('roles', ['slug' => 'inspection_officer']);
        $this->assertDatabaseHas('roles', ['slug' => 'finance_officer']);
        $this->assertDatabaseHas('roles', ['slug' => 'ppp_officer']);
        $this->assertDatabaseHas('roles', ['slug' => 'applicant_admin']);
    }

    public function test_services_and_dynamic_schemas_are_configured(): void
    {
        $this->assertDatabaseHas('services', ['code' => 'ROW-FIB-01']);
        $this->assertDatabaseHas('services', ['code' => 'TEL-MAST-01']);
        $this->assertDatabaseHas('services', ['code' => 'PWR-ROW-01']);

        $rowService = Service::where('code', 'ROW-FIB-01')->first();
        $this->assertNotNull($rowService);
        $this->assertNotNull($rowService->activeFormSchema);
        $this->assertNotEmpty($rowService->requirements);
        $this->assertEquals(5, $rowService->target_sla_days);
    }

    public function test_ppp_project_pipeline_and_disclosures_are_seeded(): void
    {
        $this->assertDatabaseHas('ppp_projects', ['project_code' => 'PL-PPP-TRN-001']);
        $dryPort = PppProject::where('project_code', 'PL-PPP-TRN-001')->first();
        $this->assertNotNull($dryPort);
        $this->assertTrue($dryPort->is_featured);
        $this->assertNotNull($dryPort->currentDisclosure);
    }

    public function test_working_calendar_and_holidays_are_configured(): void
    {
        $this->assertDatabaseHas('working_days_and_holidays', [
            'date' => '2026-01-01',
            'is_holiday' => true,
        ]);
    }

    public function test_demo_organisation_and_applicant_user_exist(): void
    {
        $this->assertDatabaseHas('organisations', ['rc_number' => 'RC-11223344']);
        $applicant = User::where('email', 'lead.regulatory@plateaubroadband.ng')->first();
        $this->assertNotNull($applicant);
        $this->assertFalse($applicant->isStaff());
        $this->assertTrue($applicant->isApplicant());
        $this->assertNotNull($applicant->primaryOrganisation());
    }
}
