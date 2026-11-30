<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;
use App\Models\Service;
use App\Models\Application;
use App\Models\Permit;
use App\Models\FeeAssessment;
use App\Models\Payment;
use App\Models\Grievance;
use App\Models\WorkingDay;
use App\Services\SlaCalculatorService;
use App\Notifications\ApplicationStatusChangedNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;

class StageSevenSlaAndReportingTest extends TestCase
{
    use DatabaseTransactions;

    protected User $staffAdmin;
    protected User $directorUser;
    protected User $applicantUser;
    protected Organisation $organisation;
    protected Service $service;
    protected SlaCalculatorService $slaService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->slaService = app(SlaCalculatorService::class);

        $this->staffAdmin = User::firstOrCreate(
            ['email' => 'admin@pipra.plateaustate.gov.ng'],
            [
                'name' => 'Regulatory Admin',
                'password' => Hash::make('Pipra@Secure2026'),
                'is_staff' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->directorUser = User::firstOrCreate(
            ['email' => 'director.regulatory@pipra.plateaustate.gov.ng'],
            [
                'name' => 'Director Regulatory Enforcement',
                'password' => Hash::make('Pipra@Secure2026'),
                'is_staff' => true,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->applicantUser = User::firstOrCreate(
            ['email' => 'corporate.lead@telco-stage7.ng'],
            [
                'name' => 'Telecoms Regulatory Lead',
                'password' => Hash::make('Operator@Demo2026'),
                'is_staff' => false,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $this->organisation = Organisation::firstOrCreate(
            ['rc_number' => 'RC-S7-889900'],
            [
                'name' => 'Plateau Metro Fiber Corp',
                'slug' => 'plateau-metro-fiber-corp-s7',
                'type' => 'telecom',
                'email' => 'info@metrofiber-s7.ng',
                'phone' => '+2348031112233',
                'address' => 'Plot 14 Yakubu Gowon Way, Jos',
                'kyc_status' => 'verified',
            ]
        );

        if (!$this->organisation->users()->where('user_id', $this->applicantUser->id)->exists()) {
            $this->organisation->users()->attach($this->applicantUser->id, ['role' => 'owner']);
        }

        $this->service = Service::where('code', 'ROW-FIB-01')->first() ?? Service::first();
    }

    public function test_sla_calculator_computes_plateau_working_hours_and_skips_weekends(): void
    {
        // Friday 10:00 to Monday 14:00 (Friday 10:00-16:00 = 6h, Sat/Sun = 0h, Monday 08:00-14:00 = 6h -> Total 12h)
        $friday = Carbon::parse('2026-03-06 10:00:00'); // Friday
        $monday = Carbon::parse('2026-03-09 14:00:00'); // Monday

        $hours = $this->slaService->calculateWorkingHours($friday, $monday);
        $this->assertEquals(12.0, $hours);
    }

    public function test_sla_calculator_metrics_for_application(): void
    {
        $application = Application::create([
            'reference_number' => 'PIPRA-APP-2026-S7-01',
            'tracking_code' => 'TRK-S7-001',
            'organisation_id' => $this->organisation->id,
            'user_id' => $this->applicantUser->id,
            'service_id' => $this->service->id,
            'status' => 'under_screening',
            'current_stage' => 'Intake Screening',
            'project_title' => 'Jos Metro Fibre Trenching',
            'lga' => 'Jos North',
            'submitted_at' => Carbon::now()->subDays(2),
            'completeness_confirmed_at' => Carbon::now()->subDays(2),
        ]);

        $metrics = $this->slaService->getApplicationSlaMetrics($application);

        $this->assertArrayHasKey('target_days', $metrics);
        $this->assertArrayHasKey('elapsed_working_hours', $metrics);
        $this->assertArrayHasKey('status_badge', $metrics);
        $this->assertFalse($metrics['is_breached']);
    }

    public function test_staff_can_view_executive_reports_dashboard_and_kpis(): void
    {
        $response = $this->actingAs($this->staffAdmin)
            ->get(route('staff.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Executive Performance');
        $response->assertSee('SLA Compliance Rate');
        $response->assertSee('Financial Reconciliation Ledger');
        $response->assertSee('Permit Renewal');
    }

    public function test_staff_can_export_applications_and_revenue_csv(): void
    {
        // 1. Export Applications CSV
        $resApps = $this->actingAs($this->staffAdmin)
            ->get(route('staff.reports.export.applications'));

        $resApps->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $resApps->headers->get('content-type'));

        // 2. Export Revenue CSV
        $resRev = $this->actingAs($this->staffAdmin)
            ->get(route('staff.reports.export.revenue'));

        $resRev->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $resRev->headers->get('content-type'));
    }

    public function test_applicant_receives_in_app_notification_and_can_mark_as_read(): void
    {
        // Dispatch test notification
        $this->applicantUser->notify(new ApplicationStatusChangedNotification(
            title: 'Test Regulatory Dispatch',
            message: 'Your application has advanced to technical assessment stage.',
            referenceNumber: 'PIPRA-APP-2026-S7-01',
            actionUrl: '/portal/applications',
            status: 'technical_review',
            type: 'info'
        ));

        $this->assertEquals(1, $this->applicantUser->unreadNotifications()->count());

        // View notifications index
        $resIndex = $this->actingAs($this->applicantUser)
            ->get(route('portal.notifications.index'));

        $resIndex->assertStatus(200);
        $resIndex->assertSee('Test Regulatory Dispatch');
        $resIndex->assertSee('PIPRA-APP-2026-S7-01');

        // Mark as read
        $notifId = $this->applicantUser->unreadNotifications()->first()->id;
        $resRead = $this->actingAs($this->applicantUser)
            ->post(route('portal.notifications.read', $notifId));

        $this->assertEquals(0, $this->applicantUser->fresh()->unreadNotifications()->count());
    }

    public function test_staff_can_view_dispatch_alerts(): void
    {
        $this->staffAdmin->notify(new ApplicationStatusChangedNotification(
            title: 'Staff Workflow Alert',
            message: 'New application lodged by Plateau Metro Fiber Corp.',
            referenceNumber: 'PIPRA-APP-2026-S7-01',
            actionUrl: '/staff/applications',
            status: 'submitted',
            type: 'info'
        ));

        $response = $this->actingAs($this->staffAdmin)
            ->get(route('staff.notifications.index'));

        $response->assertStatus(200);
        $response->assertSee('Staff Workflow Alert');
    }

    public function test_citizen_can_submit_grievance_and_track_resolution(): void
    {
        // 1. Public submission
        $payload = [
            'complainant_name' => 'Comrade Pam Dung Gyang',
            'email' => 'pam.gyang@plateaucommunity.org',
            'phone' => '+2348023344556',
            'organisation_name' => 'Jos South Resident Association',
            'category' => 'service_delay',
            'description' => 'Our application for community solar street lighting RoW has exceeded the 5-working-day statutory timeline without update.',
        ];

        $resSubmit = $this->post(route('grievance.submit'), $payload);
        $resSubmit->assertSessionHasNoErrors();

        $grievance = Grievance::where('complainant_name', 'Comrade Pam Dung Gyang')->first();
        $this->assertNotNull($grievance);
        $this->assertStringStartsWith('PIPRA-GRM-', $grievance->ticket_number);

        // 2. Citizen tracks ticket on public tracker
        $resTrack = $this->get(route('grievance.track', ['ticket' => $grievance->ticket_number]));
        $resTrack->assertStatus(200);
        $resTrack->assertSee($grievance->ticket_number);
        $resTrack->assertSee('Service Delay');

        // 3. Staff views GRM queue
        $resList = $this->actingAs($this->staffAdmin)
            ->get(route('staff.grm.index'));
        $resList->assertStatus(200);
        $resList->assertSee($grievance->ticket_number);

        // 4. Staff assigns ticket to investigator
        $resAssign = $this->actingAs($this->staffAdmin)
            ->post(route('staff.grm.assign', $grievance), [
                'assigned_officer_id' => $this->directorUser->id,
            ]);
        $resAssign->assertSessionHasNoErrors();
        $grievance->refresh();
        $this->assertEquals('assigned', $grievance->status);

        // 5. Staff records formal resolution notes
        $resRespond = $this->actingAs($this->directorUser)
            ->post(route('staff.grm.respond', $grievance), [
                'resolution_notes' => 'Investigation concluded. File was held for external security clearance which has now been received. Permit approved and expedited.',
            ]);
        $resRespond->assertSessionHasNoErrors();
        $grievance->refresh();
        $this->assertEquals('resolved', $grievance->status);
        $this->assertNotNull($grievance->resolved_at);

        // 6. Citizen tracker reflects official resolution
        $resTrackResolved = $this->get(route('grievance.track', ['ticket' => $grievance->ticket_number]));
        $resTrackResolved->assertStatus(200);
        $resTrackResolved->assertSee('Official PIPRA Ombudsman Resolution');
        $resTrackResolved->assertSee('Permit approved and expedited');

        // 7. Staff closes case
        $resClose = $this->actingAs($this->directorUser)
            ->patch(route('staff.grm.close', $grievance));
        $resClose->assertSessionHasNoErrors();
        $grievance->refresh();
        $this->assertEquals('closed', $grievance->status);
    }
}
