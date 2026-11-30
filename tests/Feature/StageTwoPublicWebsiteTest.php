<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\PppProject;
use App\Models\Service;
use App\Models\ResourceDocument;
use App\Models\NewsPost;
use App\Models\InvestorEnquiry;
use App\Models\Grievance;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class StageTwoPublicWebsiteTest extends TestCase
{
    use DatabaseTransactions;

    public function test_homepage_renders_successfully_with_mandate_and_proof_points(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Enabling Sustainable');
        $response->assertSee('Infrastructure Investment');
        $response->assertSee('5-Working-Day SLA');
        $response->assertSee('Access Regulatory Services');
        $response->assertSee('Explore PPP Project Pipeline');
    }

    public function test_projects_directory_and_filtering(): void
    {
        $response = $this->get(route('projects.index'));
        $response->assertStatus(200);
        $response->assertSee('PPP Project Pipeline');
        $response->assertSee('Heipang');

        // Filter by sector
        $filteredResponse = $this->get(route('projects.index', ['sector' => 'Transportation, Roads & Logistics']));
        $filteredResponse->assertStatus(200);
        $filteredResponse->assertSee('Heipang');
    }

    public function test_project_disclosure_page_renders_verified_data(): void
    {
        $project = PppProject::where('project_code', 'PL-PPP-TRN-001')->firstOrFail();
        $response = $this->get(route('projects.show', $project->slug));
        $response->assertStatus(200);
        $response->assertSee($project->title);
        $response->assertSee('Basic Project Information');
        $response->assertSee('Milestone History');
        $response->assertSee('Barkin Ladi LGA');
    }

    public function test_services_catalogue_and_detail_page(): void
    {
        $response = $this->get(route('services.index'));
        $response->assertStatus(200);
        $response->assertSee('Regulatory Services & Infrastructure Permits');
        $response->assertSee('Fibre-Optic');

        $service = Service::where('code', 'ROW-FIB-01')->firstOrFail();
        $detailResponse = $this->get(route('services.show', $service->slug));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($service->name);
        $detailResponse->assertSee('Required KYC & Technical Documents');
        $detailResponse->assertSee('SLA: 5 Working Days');
    }

    public function test_public_fees_schedule_renders_approved_tariffs(): void
    {
        $response = $this->get(route('fees.index'));
        $response->assertStatus(200);
        $response->assertSee('Official Tariffs & Regulatory Fee Schedule');
        $response->assertSee('ROW_FIB_PER_MTR');
        $response->assertSee('145.00');
    }

    public function test_resources_library_and_news(): void
    {
        $resResponse = $this->get(route('resources.index'));
        $resResponse->assertStatus(200);
        $resResponse->assertSee('Resource & Documentation Library');
        $resResponse->assertSee('Plateau State PPP Policy');

        $newsResponse = $this->get(route('news.index'));
        $newsResponse->assertStatus(200);
        $newsResponse->assertSee('News & Official Press Releases');
    }

    public function test_investor_enquiry_form_submission(): void
    {
        $data = [
            'organisation_name' => 'African Infrastructure Fund LLC',
            'contact_person' => 'Amina Usman',
            'email' => 'amina@africainfra.com',
            'phone' => '+234 809 111 2222',
            'country' => 'Nigeria',
            'enquiry_type' => 'ppp_pipeline',
            'sector_of_interest' => 'Power & Renewable Energy',
            'message' => 'We are interested in co-financing the cascaded small hydro project with an indicative budget of 15 billion NGN.',
        ];

        $response = $this->post(route('invest.enquiry.submit'), $data);
        $response->assertRedirect(route('invest.enquiry'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('investor_enquiries', [
            'organisation_name' => 'African Infrastructure Fund LLC',
            'email' => 'amina@africainfra.com',
        ]);
    }

    public function test_grievance_redress_form_submission(): void
    {
        $data = [
            'complainant_name' => 'Bitrus Pam',
            'email' => 'bitrus.pam@example.com',
            'phone' => '+234 803 999 8888',
            'category' => 'service_delay',
            'description' => 'Our right of way application has exceeded the statutory 5 working day turnaround without deficiency notice.',
        ];

        $response = $this->post(route('grievance.submit'), $data);
        $response->assertRedirect(route('grievance'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('grievances', [
            'complainant_name' => 'Bitrus Pam',
            'email' => 'bitrus.pam@example.com',
            'category' => 'service_delay',
        ]);
    }

    public function test_track_and_verify_permit_pages(): void
    {
        $trackResponse = $this->get(route('track'));
        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('Track Infrastructure Permit Application');

        $verifyResponse = $this->get(route('verify.permit'));
        $verifyResponse->assertStatus(200);
        $verifyResponse->assertSee('Verify Issued Infrastructure Permit');
    }

    public function test_institutional_pages_render_correctly(): void
    {
        $this->get(route('about.mandate'))->assertStatus(200)->assertSee('Mandate, Vision & Statutory Powers');
        $this->get(route('about.leadership'))->assertStatus(200)->assertSee('Leadership & Organizational Structure');
        $this->get(route('ppp.framework'))->assertStatus(200)->assertSee('The 14-Stage Standard Lifecycle');
        $this->get(route('invest.why'))->assertStatus(200)->assertSee('Why Invest in Plateau State');
        $this->get(route('invest.sectors'))->assertStatus(200)->assertSee('Priority Investment Sectors');
        $this->get(route('contact'))->assertStatus(200)->assertSee('Agency Headquarters');
        $this->get(route('privacy'))->assertStatus(200)->assertSee('Privacy Notice');
        $this->get(route('terms'))->assertStatus(200)->assertSee('Terms of Portal Use');
        $this->get(route('accessibility'))->assertStatus(200)->assertSee('Accessibility Commitment');
    }
}
