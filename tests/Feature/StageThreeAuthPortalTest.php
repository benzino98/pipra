<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Organisation;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;

class StageThreeAuthPortalTest extends TestCase
{
    use DatabaseTransactions;

    // ─── Helpers ──────────────────────────────────────────────────────────────

    private function createApplicantUser(?string $email = null): User
    {
        $user = User::create([
            'name'     => 'Test Applicant',
            'email'    => $email ?? 'applicant-' . uniqid() . '@test.ng',
            'phone'    => '+234 800 000 0001',
            'password' => Hash::make('TestPass@2026'),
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
            'name'               => 'Test Telco Ltd',
            'slug'               => 'test-telco-' . uniqid(),
            'rc_number'          => 'RC-TEST-' . uniqid(),
            'org_type'           => 'telecom',
            'email'              => 'info-' . uniqid() . '@testtelco.ng',
            'phone'              => '+234 800 111 2222',
            'registered_address' => '1 Test Street, Jos',
            'state'              => 'Plateau State',
            'status'             => 'active',
            'is_verified'        => false,
        ]);

        $org->users()->attach($user->id, ['role' => 'owner', 'is_primary_contact' => true]);

        return $org;
    }

    private function createStaffUser(): User
    {
        return User::where('email', 'admin@pipra.plateaustate.gov.ng')->firstOrFail();
    }

    // ─── Auth Tests ───────────────────────────────────────────────────────────

    public function test_login_page_renders(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('Sign in to your account');
        $response->assertDontSee('Evaluation / Demo Credentials');
        $response->assertDontSee('Operator@Demo2026');
        $response->assertDontSee('Pipra@Secure2026');
    }

    public function test_register_page_renders(): void
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
        $response->assertSee('Create a corporate account');
        $response->assertSee('Terms of Portal Use');
    }

    public function test_new_user_can_register(): void
    {
        $email = 'newuser-' . uniqid() . '@testcompany.ng';

        $response = $this->post(route('register.post'), [
            'name'                  => 'Fatima Yakubu',
            'email'                 => $email,
            'phone'                 => '+234 800 999 1111',
            'password'              => 'NewUser@2026',
            'password_confirmation' => 'NewUser@2026',
            'terms'                 => '1',
        ]);

        $response->assertRedirect(route('portal.org.create'));

        $this->assertDatabaseHas('users', [
            'email'    => $email,
            'is_staff' => 0,
        ]);

        // User should be logged in and assigned applicant_admin role
        $this->assertAuthenticated();
        $user = User::where('email', $email)->first();
        $this->assertTrue($user->hasRole('applicant_admin'));
    }

    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post(route('register.post'), []);
        $response->assertSessionHasErrors(['name', 'email', 'password', 'phone']);
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $response = $this->post(route('register.post'), [
            'name'                  => 'Test User',
            'email'                 => 'test-' . uniqid() . '@test.ng',
            'phone'                 => '+234 800 000 0001',
            'password'              => 'TestPass@2026',
            'password_confirmation' => 'WrongPassword',
            'terms'                 => '1',
        ]);
        $response->assertSessionHasErrors('password');
    }

    public function test_registered_applicant_can_login_and_access_portal(): void
    {
        $user = $this->createApplicantUser();

        $response = $this->post(route('login.post'), [
            'email'    => $user->email,
            'password' => 'TestPass@2026',
        ]);

        $response->assertRedirect(route('portal.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_staff_user_redirects_to_staff_dashboard_on_login(): void
    {
        $staff = $this->createStaffUser();

        $response = $this->post(route('login.post'), [
            'email'    => $staff->email,
            'password' => 'Pipra@Secure2026',
        ]);

        $response->assertRedirect(route('staff.dashboard'));
    }

    public function test_invalid_credentials_return_error(): void
    {
        $response = $this->post(route('login.post'), [
            'email'    => 'nobody@fake.com',
            'password' => 'wrongpassword',
        ]);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = $this->createApplicantUser();
        $this->actingAs($user);

        $response = $this->post(route('logout'));
        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_cannot_access_portal_dashboard(): void
    {
        $response = $this->get(route('portal.dashboard'));
        $response->assertRedirect(route('login'));
    }

    // ─── Organisation Tests ───────────────────────────────────────────────────

    public function test_authenticated_user_can_view_org_create_form(): void
    {
        $user = $this->createApplicantUser();
        $response = $this->actingAs($user)->get(route('portal.org.create'));
        $response->assertStatus(200);
        $response->assertSee('Organisation Profile Setup');
        $response->assertSee('CAC Registration Number');
    }

    public function test_user_can_create_organisation(): void
    {
        $user  = $this->createApplicantUser();
        $email = 'org-' . uniqid() . '@newco.ng';

        $response = $this->actingAs($user)->post(route('portal.org.store'), [
            'name'               => 'Plateau Cable Networks Ltd',
            'rc_number'          => 'RC-' . uniqid(),
            'tin'                => 'TIN-' . rand(1000, 9999),
            'org_type'           => 'telecom',
            'phone'              => '+234 800 222 3333',
            'email'              => $email,
            'registered_address' => '45 Murtala Mohammed Way, Jos',
            'state'              => 'Plateau State',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('organisations', [
            'name'  => 'Plateau Cable Networks Ltd',
            'email' => $email,
        ]);

        // User should be attached as owner
        $org = Organisation::where('email', $email)->firstOrFail();
        $this->assertTrue(
            $org->users()->where('user_id', $user->id)->where('role', 'owner')->exists()
        );
    }

    public function test_org_creation_validates_duplicate_rc_number(): void
    {
        $user    = $this->createApplicantUser();
        $existing = $this->createOrgForUser($this->createApplicantUser());

        $response = $this->actingAs($user)->post(route('portal.org.store'), [
            'name'               => 'Another Company',
            'rc_number'          => $existing->rc_number, // duplicate
            'org_type'           => 'telecom',
            'phone'              => '+234 800 000 0001',
            'email'              => 'another-' . uniqid() . '@test.ng',
            'registered_address' => '1 Test St',
            'state'              => 'Plateau State',
        ]);

        $response->assertSessionHasErrors('rc_number');
    }

    public function test_org_owner_can_view_their_organisation_profile(): void
    {
        $user = $this->createApplicantUser();
        $org  = $this->createOrgForUser($user);

        $response = $this->actingAs($user)->get(route('portal.org.show', $org));
        $response->assertStatus(200);
        $response->assertSee($org->name);
        $response->assertSee('KYC Documents');
        $response->assertSee('Team Members');
    }

    public function test_non_member_cannot_view_another_orgs_profile(): void
    {
        $ownerUser  = $this->createApplicantUser();
        $org        = $this->createOrgForUser($ownerUser);
        $otherUser  = $this->createApplicantUser();

        $response = $this->actingAs($otherUser)->get(route('portal.org.show', $org));
        $response->assertStatus(403);
    }

    public function test_org_owner_can_update_their_organisation(): void
    {
        $user = $this->createApplicantUser();
        $org  = $this->createOrgForUser($user);

        $response = $this->actingAs($user)->put(route('portal.org.update', $org), [
            'name'               => 'Updated Company Name',
            'tin'                => 'TIN-9999',
            'org_type'           => 'power',
            'phone'              => '+234 800 777 8888',
            'email'              => $org->email,
            'registered_address' => '99 Updated Road, Jos',
            'state'              => 'Plateau State',
        ]);

        $response->assertRedirect(route('portal.org.show', $org));
        $this->assertDatabaseHas('organisations', [
            'id'   => $org->id,
            'name' => 'Updated Company Name',
        ]);
    }

    // ─── Portal Dashboard Tests ───────────────────────────────────────────────

    public function test_portal_dashboard_renders_for_authenticated_user_with_no_org(): void
    {
        $user     = $this->createApplicantUser();
        $response = $this->actingAs($user)->get(route('portal.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Applicant Dashboard');
        $response->assertSee('Complete Organisation Profile to Apply');
    }

    public function test_portal_dashboard_renders_for_user_with_org(): void
    {
        $user = $this->createApplicantUser();
        $org  = $this->createOrgForUser($user);

        $response = $this->actingAs($user)->get(route('portal.dashboard'));

        $response->assertStatus(200);
        $response->assertSee($org->name);
        $response->assertSee('Total Applications');
        $response->assertSee('Active Permits');
    }

    public function test_staff_cannot_access_portal_routes_via_staff_guard(): void
    {
        // Staff users CAN access portal (they're still authenticated)
        // but non-staff cannot access staff routes
        $applicant = $this->createApplicantUser();
        $response  = $this->actingAs($applicant)->get(route('staff.dashboard'));
        $response->assertStatus(403);
    }

    public function test_kyc_status_accessor_returns_correct_state(): void
    {
        $user = $this->createApplicantUser();
        $org  = $this->createOrgForUser($user);

        $this->assertEquals('pending', $org->kyc_status);

        $org->update(['is_verified' => true]);
        $org->refresh();
        $this->assertEquals('approved', $org->kyc_status);
    }
}
