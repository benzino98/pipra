<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Define Permissions
        $permissions = [
            // Applications
            ['name' => 'View Applications', 'slug' => 'applications.view', 'group' => 'applications'],
            ['name' => 'Screen Intake Completeness', 'slug' => 'applications.intake_screen', 'group' => 'applications'],
            ['name' => 'Issue Deficiency Notice', 'slug' => 'applications.issue_deficiency', 'group' => 'applications'],
            ['name' => 'Conduct Technical Review', 'slug' => 'applications.technical_review', 'group' => 'applications'],
            ['name' => 'Approve or Reject Application', 'slug' => 'applications.approve_reject', 'group' => 'applications'],
            ['name' => 'Submit Application', 'slug' => 'applications.submit', 'group' => 'applications'],

            // Inspections
            ['name' => 'Schedule Inspection', 'slug' => 'inspections.schedule', 'group' => 'inspections'],
            ['name' => 'Submit Inspection Report', 'slug' => 'inspections.report', 'group' => 'inspections'],

            // Clearances
            ['name' => 'Manage Security Clearance', 'slug' => 'clearances.manage', 'group' => 'clearances'],

            // Fees & Payments
            ['name' => 'Assess Application Fees', 'slug' => 'fees.assess', 'group' => 'finance'],
            ['name' => 'Verify Payment Reconciliation', 'slug' => 'payments.verify', 'group' => 'finance'],
            ['name' => 'Manage Fee Tariffs', 'slug' => 'fees.manage_tariffs', 'group' => 'finance'],

            // Permits
            ['name' => 'Generate and Issue Permit', 'slug' => 'permits.issue', 'group' => 'permits'],
            ['name' => 'Suspend or Revoke Permit', 'slug' => 'permits.revoke', 'group' => 'permits'],

            // PPP Module
            ['name' => 'Manage PPP Projects', 'slug' => 'ppp.manage', 'group' => 'ppp'],
            ['name' => 'Approve PPP Disclosures', 'slug' => 'ppp.disclose', 'group' => 'ppp'],
            ['name' => 'Manage Investor Enquiries', 'slug' => 'investors.manage', 'group' => 'investors'],

            // CMS & Resources
            ['name' => 'Manage Website Content', 'slug' => 'cms.manage', 'group' => 'cms'],
            ['name' => 'Publish Content', 'slug' => 'cms.publish', 'group' => 'cms'],

            // Grievance Redress
            ['name' => 'Manage Grievances', 'slug' => 'grievances.manage', 'group' => 'grm'],

            // System Administration
            ['name' => 'Manage Users and Roles', 'slug' => 'system.manage_users', 'group' => 'admin'],
            ['name' => 'View Audit Logs', 'slug' => 'system.view_audit', 'group' => 'admin'],
            ['name' => 'View Executive Reports', 'slug' => 'reports.view_executive', 'group' => 'reports'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }

        // 2. Define Roles
        $roles = [
            [
                'name' => 'System Administrator',
                'slug' => 'system_admin',
                'description' => 'Maintains platform configurations, user accounts, and technical integrity.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['system.manage_users', 'system.view_audit', 'reports.view_executive', 'cms.manage', 'cms.publish']
            ],
            [
                'name' => 'Approving Director',
                'slug' => 'approving_director',
                'description' => 'Statutory delegated authority to approve/reject permits and fee structures.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['applications.view', 'applications.approve_reject', 'permits.issue', 'permits.revoke', 'fees.manage_tariffs', 'ppp.disclose', 'reports.view_executive']
            ],
            [
                'name' => 'Application Intake Officer',
                'slug' => 'intake_officer',
                'description' => 'Performs preliminary completeness screenings and issues deficiency notices.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['applications.view', 'applications.intake_screen', 'applications.issue_deficiency']
            ],
            [
                'name' => 'Technical Reviewer',
                'slug' => 'technical_reviewer',
                'description' => 'Performs engineering, wayleave, and technical specification assessments.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['applications.view', 'applications.technical_review', 'applications.issue_deficiency', 'inspections.schedule']
            ],
            [
                'name' => 'Inspection Officer',
                'slug' => 'inspection_officer',
                'description' => 'Conducts on-site verification, captures field evidence, and files inspection reports.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['applications.view', 'inspections.report']
            ],
            [
                'name' => 'Security Clearance Liaison',
                'slug' => 'security_liaison',
                'description' => 'Tracks external security agency communications, references, and outcome evidence.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['applications.view', 'clearances.manage']
            ],
            [
                'name' => 'Finance & Revenue Officer',
                'slug' => 'finance_officer',
                'description' => 'Assesses regulatory charges, verifies bank/gateway receipts, and reconciles revenue.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['applications.view', 'fees.assess', 'payments.verify', 'reports.view_executive']
            ],
            [
                'name' => 'PPP Project Officer',
                'slug' => 'ppp_officer',
                'description' => 'Maintains the 14-stage project pipeline, milestones, and investor expressions of interest.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['ppp.manage', 'investors.manage', 'reports.view_executive']
            ],
            [
                'name' => 'Content Editor',
                'slug' => 'content_editor',
                'description' => 'Publishes official announcements, news, laws, and public guidelines.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['cms.manage', 'cms.publish']
            ],
            [
                'name' => 'Executive Viewer',
                'slug' => 'executive_viewer',
                'description' => 'Read-only access to executive dashboards, SLA turnaround metrics, and revenue summaries.',
                'type' => 'staff',
                'is_system' => true,
                'perms' => ['applications.view', 'reports.view_executive']
            ],
            [
                'name' => 'Applicant Corporate Admin',
                'slug' => 'applicant_admin',
                'description' => 'Manages corporate organisation profile, delegates user access, and submits permits.',
                'type' => 'applicant',
                'is_system' => true,
                'perms' => ['applications.submit']
            ],
            [
                'name' => 'Applicant Agent',
                'slug' => 'applicant_agent',
                'description' => 'Submits applications and uploads technical documents on behalf of an organisation.',
                'type' => 'applicant',
                'is_system' => true,
                'perms' => ['applications.submit']
            ],
        ];

        foreach ($roles as $r) {
            $perms = $r['perms'];
            unset($r['perms']);
            $role = Role::firstOrCreate(['slug' => $r['slug']], $r);
            
            $permissionIds = Permission::whereIn('slug', $perms)->pluck('id');
            $role->permissions()->sync($permissionIds);
        }

        // 3. Seed Default Staff Accounts
        $defaultPassword = Hash::make('Pipra@Secure2026');

        $staffUsers = [
            [
                'name' => 'Admin PIPRA',
                'email' => 'admin@pipra.plateaustate.gov.ng',
                'phone' => '+234 803 000 0001',
                'designation' => 'Principal Systems Architect',
                'department' => 'ICT & Digital Innovation',
                'role' => 'system_admin',
            ],
            [
                'name' => 'Director Regulatory Services',
                'email' => 'director.regulatory@pipra.plateaustate.gov.ng',
                'phone' => '+234 803 000 0002',
                'designation' => 'Director of Infrastructure Regulation',
                'department' => 'Regulatory & Permits Directorate',
                'role' => 'approving_director',
            ],
            [
                'name' => 'Intake Desk Officer',
                'email' => 'intake@pipra.plateaustate.gov.ng',
                'phone' => '+234 803 000 0003',
                'designation' => 'Senior Intake Officer',
                'department' => 'Registry & Customer Service',
                'role' => 'intake_officer',
            ],
            [
                'name' => 'Lead Technical Reviewer',
                'email' => 'tech.reviewer@pipra.plateaustate.gov.ng',
                'phone' => '+234 803 000 0004',
                'designation' => 'Principal Telecommunications Engineer',
                'department' => 'Technical & Engineering Services',
                'role' => 'technical_reviewer',
            ],
            [
                'name' => 'Chief Field Inspector',
                'email' => 'inspector@pipra.plateaustate.gov.ng',
                'phone' => '+234 803 000 0005',
                'designation' => 'Field Inspection Specialist',
                'department' => 'Compliance & Field Monitoring',
                'role' => 'inspection_officer',
            ],
            [
                'name' => 'Revenue & Accounts Officer',
                'email' => 'finance@pipra.plateaustate.gov.ng',
                'phone' => '+234 803 000 0006',
                'designation' => 'Senior Revenue Accountant',
                'department' => 'Finance & Accounts',
                'role' => 'finance_officer',
            ],
            [
                'name' => 'PPP & Investment Officer',
                'email' => 'ppp@pipra.plateaustate.gov.ng',
                'phone' => '+234 803 000 0007',
                'designation' => 'PPP Development Specialist',
                'department' => 'Public-Private Partnerships & PFF',
                'role' => 'ppp_officer',
            ],
        ];

        foreach ($staffUsers as $s) {
            $roleSlug = $s['role'];
            unset($s['role']);

            $user = User::firstOrCreate(
                ['email' => $s['email']],
                array_merge($s, [
                    'password' => $defaultPassword,
                    'is_staff' => true,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ])
            );

            $role = Role::where('slug', $roleSlug)->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }
        }
    }
}
