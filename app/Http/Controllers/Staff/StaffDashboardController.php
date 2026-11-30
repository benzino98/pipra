<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Inspection;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class StaffDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Queue counts
        $intakeQueueCount = Application::whereIn('status', ['submitted', 'under_screening'])->count();
        $technicalReviewCount = Application::where('status', 'technical_review')->count();
        $inspectionQueueCount = Application::where('status', 'inspection_scheduled')->count();
        $securityClearanceCount = Application::where('status', 'security_clearance')->count();
        $awaitingPaymentCount = Application::where('status', 'awaiting_payment')->count();
        $paymentVerificationCount = Payment::where('status', 'pending')->count();
        $pendingApprovalCount = Application::whereIn('status', ['payment_verified', 'pending_approval'])->count();
        $activePermitsCount = Permit::where('status', 'active')->count();

        // Financial totals
        $totalRevenue = Payment::where('status', 'verified')->sum('amount');

        // Recent urgent items
        $urgentApplications = Application::whereNotIn('status', ['permit_issued', 'rejected', 'withdrawn', 'draft'])
            ->with(['service', 'organisation', 'assignedOfficer'])
            ->latest('submitted_at')
            ->take(8)
            ->get();

        // Recent inspections
        $upcomingInspections = Inspection::where('status', 'scheduled')
            ->with(['application.service', 'inspector'])
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        // Recent audit activity
        $recentAudits = AuditLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'intake'        => $intakeQueueCount,
            'tech_review'   => $technicalReviewCount,
            'inspections'   => $inspectionQueueCount,
            'security'      => $securityClearanceCount,
            'finance'       => $awaitingPaymentCount + $paymentVerificationCount,
            'approvals'     => $pendingApprovalCount,
            'permits'       => $activePermitsCount,
            'revenue'       => $totalRevenue,
        ];

        return view('staff.dashboard', compact(
            'user',
            'stats',
            'urgentApplications',
            'upcomingInspections',
            'recentAudits'
        ));
    }
}
