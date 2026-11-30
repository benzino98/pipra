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
Route::get('/apply', function () {
    return redirect()->route('login')->with('info', 'Please sign in or register your corporate organisation to begin an application.');
})->name('apply.start');

/*
|--------------------------------------------------------------------------
| Applicant Portal Routes (Auth required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('portal')->name('portal.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');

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
});

/*
|--------------------------------------------------------------------------
| Staff Back Office Routes (Auth + Staff role required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'staff'])->prefix('staff')->name('staff.')->group(function () {
    // Placeholder — built in Stage 5
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');
});
