<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServicePublicController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\Portal\OrganisationController;
use App\Http\Controllers\Portal\ApplicationPortalController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Staff\StaffApplicationController;
use App\Http\Controllers\Staff\StaffPermitController;
use App\Http\Controllers\Staff\StaffPppProjectController;
use App\Http\Controllers\Staff\StaffInvestorEnquiryController;
use App\Http\Controllers\Portal\NotificationController;
use App\Http\Controllers\Staff\StaffNotificationController;
use App\Http\Controllers\Staff\StaffReportController;
use App\Http\Controllers\Staff\StaffGrmController;
use App\Http\Controllers\Staff\StaffResourceController;

/*
|--------------------------------------------------------------------------
| Public Institutional & Regulatory Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// About PIPRA
Route::prefix('about')->group(function () {
    Route::get('/mandate', [ContactController::class, 'mandate'])->name('about.mandate');
    Route::get('/leadership', [ContactController::class, 'leadership'])->name('about.leadership');
    Route::get('/', [ContactController::class, 'mandate'])->name('about.index');
});

// Projects & PPP Pipeline
Route::prefix('projects')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/pipeline', [ProjectController::class, 'index'])->name('projects.pipeline');
    Route::get('/framework', [ProjectController::class, 'framework'])->name('ppp.framework');
    Route::get('/{slug}/documents/{document}/download', [ProjectController::class, 'downloadDocument'])->name('projects.documents.download');
    Route::get('/{slug}', [ProjectController::class, 'show'])->name('projects.show');
});

// Invest in Plateau
Route::prefix('invest')->group(function () {
    Route::get('/why', [InvestmentController::class, 'why'])->name('invest.why');
    Route::get('/sectors', [InvestmentController::class, 'sectors'])->name('invest.sectors');
    Route::get('/enquiry', [InvestmentController::class, 'enquiry'])->name('invest.enquiry');
    Route::post('/enquiry', [InvestmentController::class, 'submitEnquiry'])->name('invest.enquiry.submit');
    Route::get('/', [InvestmentController::class, 'why'])->name('invest.index');
});

// Regulatory Services & Fees
Route::prefix('services')->group(function () {
    Route::get('/', [ServicePublicController::class, 'index'])->name('services.index');
    Route::get('/{slug}', [ServicePublicController::class, 'show'])->name('services.show');
});
Route::get('/fees', [ServicePublicController::class, 'fees'])->name('fees.index');

// Resources & Publications Library
Route::prefix('resources')->group(function () {
    Route::get('/', [ResourceController::class, 'index'])->name('resources.index');
    Route::get('/{slug}', [ResourceController::class, 'show'])->name('resources.show');
    Route::get('/{id}/download', [ResourceController::class, 'download'])->name('resources.download');
});

// News & Announcements
Route::prefix('news')->group(function () {
    Route::get('/', [ResourceController::class, 'newsIndex'])->name('news.index');
    Route::get('/{slug}', [ResourceController::class, 'newsShow'])->name('news.show');
});

// Citizen Services & Transparency
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
Route::get('/grievance', [ContactController::class, 'grievance'])->name('grievance');
Route::post('/grievance', [ContactController::class, 'submitGrievance'])->name('grievance.submit');
Route::get('/grievance/track', [ContactController::class, 'trackGrievance'])->name('grievance.track');
Route::get('/track-application', [ContactController::class, 'track'])->name('track');
Route::get('/verify-permit', [ContactController::class, 'verifyPermit'])->name('verify.permit');

// Legal & Accessibility
Route::get('/privacy', [ContactController::class, 'privacy'])->name('privacy');
Route::get('/terms', [ContactController::class, 'terms'])->name('terms');
Route::get('/accessibility', [ContactController::class, 'accessibility'])->name('accessibility');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Apply shortcut (public entry)
Route::get('/apply', [HomeController::class, 'applyStart'])->name('apply.start');

/*
|--------------------------------------------------------------------------
| Applicant Portal Routes (Auth required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('portal')->name('portal.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');

    // Notifications Center
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read_all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Organisation profile
    Route::prefix('organisation')->name('org.')->group(function () {
        Route::get('/create', [OrganisationController::class, 'create'])->name('create');
        Route::post('/create', [OrganisationController::class, 'store'])->name('store');
        Route::get('/{organisation}', [OrganisationController::class, 'show'])->name('show');
        Route::get('/{organisation}/edit', [OrganisationController::class, 'edit'])->name('edit');
        Route::put('/{organisation}', [OrganisationController::class, 'update'])->name('update');
        Route::post('/{organisation}/kyc', [OrganisationController::class, 'uploadKyc'])->name('kyc.upload');
        Route::get('/{organisation}/kyc/{document}/download', [OrganisationController::class, 'downloadKyc'])->name('kyc.download');
    });

    // Application & Permitting Engine (Org membership required)
    Route::middleware(['has.org'])->group(function () {
        Route::get('/apply', [ApplicationPortalController::class, 'selectService'])->name('applications.select_service');
        Route::get('/apply/{service:slug}', [ApplicationPortalController::class, 'create'])->name('applications.create');
        Route::post('/apply/{service:slug}', [ApplicationPortalController::class, 'store'])->name('applications.store');

        Route::get('/applications', [ApplicationPortalController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [ApplicationPortalController::class, 'show'])->name('applications.show');
        Route::get('/applications/{application}/edit', [ApplicationPortalController::class, 'edit'])->name('applications.edit');
        Route::put('/applications/{application}', [ApplicationPortalController::class, 'update'])->name('applications.update');
        Route::post('/applications/{application}/submit', [ApplicationPortalController::class, 'submit'])->name('applications.submit');
        Route::get('/applications/{application}/receipt', [ApplicationPortalController::class, 'receipt'])->name('applications.receipt');

        // Document attachment endpoints
        Route::post('/applications/{application}/documents', [ApplicationPortalController::class, 'uploadDocument'])->name('applications.documents.upload');
        Route::get('/applications/{application}/documents/{document}/download', [ApplicationPortalController::class, 'downloadDocument'])->name('applications.documents.download');
        Route::delete('/applications/{application}/documents/{document}', [ApplicationPortalController::class, 'deleteDocument'])->name('applications.documents.delete');

        // Deficiency response
        Route::post('/applications/{application}/deficiencies/{deficiency}/respond', [ApplicationPortalController::class, 'respondDeficiency'])->name('applications.deficiencies.respond');
    });
});

/*
|--------------------------------------------------------------------------
| Staff Back Office Routes (Auth + Staff role required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    // Applications & Workflow Operations
    Route::get('/applications', [StaffApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [StaffApplicationController::class, 'show'])->name('applications.show');

    // Workflow stage transitions
    Route::post('/applications/{application}/screening/start', [StaffApplicationController::class, 'startScreening'])->name('applications.screening.start');
    Route::post('/applications/{application}/screening/deficiency', [StaffApplicationController::class, 'issueDeficiency'])->name('applications.screening.deficiency');
    Route::post('/applications/{application}/screening/complete', [StaffApplicationController::class, 'completeScreening'])->name('applications.screening.complete');
    Route::post('/applications/{application}/assign', [StaffApplicationController::class, 'assignOfficer'])->name('applications.assign');
    Route::post('/applications/{application}/technical-review', [StaffApplicationController::class, 'submitTechnicalReview'])->name('applications.technical_review');
    Route::post('/applications/{application}/inspections', [StaffApplicationController::class, 'scheduleInspection'])->name('applications.inspections.schedule');
    Route::post('/inspections/{inspection}/findings', [StaffApplicationController::class, 'recordInspectionFindings'])->name('inspections.findings');
    Route::post('/applications/{application}/security-clearances', [StaffApplicationController::class, 'requestSecurityClearance'])->name('applications.security_clearance.request');
    Route::post('/security-clearances/{clearance}', [StaffApplicationController::class, 'updateSecurityClearance'])->name('security_clearance.update');
    Route::post('/applications/{application}/assessments', [StaffApplicationController::class, 'generateAssessment'])->name('applications.assessments.generate');
    Route::post('/assessments/{assessment}/payments', [StaffApplicationController::class, 'recordPayment'])->name('assessments.payments.record');
    Route::post('/payments/{payment}/verify', [StaffApplicationController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/applications/{application}/decision', [StaffApplicationController::class, 'executiveDecision'])->name('applications.decision');
    Route::post('/applications/{application}/permit', [StaffApplicationController::class, 'issuePermit'])->name('applications.permit.issue');
    Route::post('/applications/{application}/documents/{document}/verify', [StaffApplicationController::class, 'verifyDocument'])->name('applications.documents.verify');

    // Issued Permits Register
    Route::get('/permits', [StaffPermitController::class, 'index'])->name('permits.index');
    Route::get('/permits/{permit}', [StaffPermitController::class, 'show'])->name('permits.show');
    Route::get('/permits/{permit}/pdf', [StaffPermitController::class, 'downloadPdf'])->name('permits.pdf');
    Route::post('/permits/{permit}/suspend', [StaffPermitController::class, 'suspend'])->name('permits.suspend');
    Route::post('/permits/{permit}/reinstate', [StaffPermitController::class, 'reinstate'])->name('permits.reinstate');

    // PPP Pipeline Projects Management
    Route::prefix('ppp')->name('ppp.')->group(function () {
        Route::get('/projects', [StaffPppProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [StaffPppProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [StaffPppProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}', [StaffPppProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{project}/edit', [StaffPppProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [StaffPppProjectController::class, 'update'])->name('projects.update');

        // Milestones
        Route::post('/projects/{project}/milestones', [StaffPppProjectController::class, 'addMilestone'])->name('projects.milestones.add');
        Route::match(['put', 'patch'], '/milestones/{milestone}', [StaffPppProjectController::class, 'updateMilestone'])->name('projects.milestones.update');
        Route::delete('/milestones/{milestone}', [StaffPppProjectController::class, 'deleteMilestone'])->name('projects.milestones.delete');

        // Documents & Disclosures
        Route::post('/projects/{project}/documents', [StaffPppProjectController::class, 'uploadDocument'])->name('projects.documents.upload');
        Route::get('/projects/{project}/documents/{document}/download', [StaffPppProjectController::class, 'downloadDocument'])->name('projects.documents.download');
        Route::post('/projects/{project}/disclosures', [StaffPppProjectController::class, 'publishDisclosure'])->name('projects.disclosures.publish');

        // Investor Enquiries Management
        Route::get('/enquiries', [StaffInvestorEnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('/enquiries/{enquiry}', [StaffInvestorEnquiryController::class, 'show'])->name('enquiries.show');
        Route::post('/enquiries/{enquiry}/assign', [StaffInvestorEnquiryController::class, 'assign'])->name('enquiries.assign');
        Route::post('/enquiries/{enquiry}/reply', [StaffInvestorEnquiryController::class, 'reply'])->name('enquiries.reply');
        Route::match(['post', 'patch'], '/enquiries/{enquiry}/close', [StaffInvestorEnquiryController::class, 'close'])->name('enquiries.close');
    });

    // Executive Performance & Operational Analytics
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [StaffReportController::class, 'index'])->name('index');
        Route::get('/export/applications', [StaffReportController::class, 'exportApplications'])->name('export.applications');
        Route::get('/export/revenue', [StaffReportController::class, 'exportRevenue'])->name('export.revenue');
    });

    // Grievance Redress Mechanism (GRM)
    Route::prefix('grm')->name('grm.')->group(function () {
        Route::get('/', [StaffGrmController::class, 'index'])->name('index');
        Route::get('/{grievance}', [StaffGrmController::class, 'show'])->name('show');
        Route::post('/{grievance}/assign', [StaffGrmController::class, 'assign'])->name('assign');
        Route::post('/{grievance}/respond', [StaffGrmController::class, 'respond'])->name('respond');
        Route::match(['post', 'patch'], '/{grievance}/close', [StaffGrmController::class, 'close'])->name('close');
    });

    // Staff Regulatory Notifications & Dispatch Log
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [StaffNotificationController::class, 'index'])->name('index');
        Route::post('/read-all', [StaffNotificationController::class, 'markAllAsRead'])->name('read_all');
        Route::post('/{id}/read', [StaffNotificationController::class, 'markAsRead'])->name('read');
    });

    // Public Resource Library Management (CMS Managers / System Admins)
    Route::prefix('resources')->name('resources.')->group(function () {
        Route::get('/', [StaffResourceController::class, 'index'])->name('index');
        Route::get('/create', [StaffResourceController::class, 'create'])->name('create');
        Route::post('/', [StaffResourceController::class, 'store'])->name('store');
        Route::get('/{resource}/edit', [StaffResourceController::class, 'edit'])->name('edit');
        Route::put('/{resource}', [StaffResourceController::class, 'update'])->name('update');
        Route::patch('/{resource}/toggle', [StaffResourceController::class, 'toggle'])->name('toggle');
        Route::delete('/{resource}', [StaffResourceController::class, 'destroy'])->name('destroy');
    });
});
