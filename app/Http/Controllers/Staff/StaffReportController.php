<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\FeeAssessment;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PppProject;
use App\Models\InvestorEnquiry;
use App\Models\Service;
use App\Models\AuditLog;
use App\Services\SlaCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffReportController extends Controller
{
    public function __construct(
        protected SlaCalculatorService $slaCalculator
    ) {}

    /**
     * Executive and operational analytics dashboard.
     */
    public function index(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->subMonths(6)->startOfDay();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();

        // 1. Applications & Pipeline Volumes
        $totalApplications = Application::whereBetween('created_at', [$startDate, $endDate])->count();
        $applicationsByStatus = Application::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $applicationsByService = Application::with('service')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('service_id, count(*) as count')
            ->groupBy('service_id')
            ->get();

        // 2. SLA & Turnaround Metrics
        $completedApps = Application::whereNotNull('permit_issued_at')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $turnaroundDaysList = [];
        $onTimeCount = 0;

        foreach ($completedApps as $app) {
            $metrics = $this->slaCalculator->getApplicationSlaMetrics($app);
            $turnaroundDaysList[] = $metrics['elapsed_working_days'];
            if (!$metrics['is_breached']) {
                $onTimeCount++;
            }
        }

        $totalCompleted = count($turnaroundDaysList);
        $slaComplianceRate = $totalCompleted > 0 ? round(($onTimeCount / $totalCompleted) * 100, 1) : 100.0;
        $avgTurnaroundDays = $totalCompleted > 0 ? round(array_sum($turnaroundDaysList) / $totalCompleted, 1) : 0.0;

        // Median turnaround
        sort($turnaroundDaysList);
        $medianTurnaroundDays = 0.0;
        if ($totalCompleted > 0) {
            $middle = floor($totalCompleted / 2);
            $medianTurnaroundDays = $totalCompleted % 2 === 0
                ? round(($turnaroundDaysList[$middle - 1] + $turnaroundDaysList[$middle]) / 2, 1)
                : $turnaroundDaysList[$middle];
        }

        // Active bottlenecks & Overdue check
        $activeApplications = Application::whereNotIn('status', ['draft', 'approved', 'rejected', 'withdrawn'])
            ->with(['service', 'organisation'])
            ->get();

        $overdueCount = 0;
        $approachingCount = 0;
        $bottleneckList = [];

        foreach ($activeApplications as $activeApp) {
            $sla = $this->slaCalculator->getApplicationSlaMetrics($activeApp);
            if ($sla['is_breached']) {
                $overdueCount++;
            } elseif ($sla['status_badge'] === 'approaching_deadline') {
                $approachingCount++;
            }

            $stageKey = $activeApp->status;
            $bottleneckList[$stageKey] = ($bottleneckList[$stageKey] ?? 0) + 1;
        }

        // 3. Financial Ledger & Revenue Reconciliation
        $totalAssessed = (float) FeeAssessment::whereBetween('created_at', [$startDate, $endDate])->sum('total_amount');
        $totalVerifiedRevenue = (float) Payment::where('status', 'verified')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');
        $totalPendingReconciliation = (float) Payment::where('status', 'pending')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');
        $outstandingDemand = max(0.0, $totalAssessed - $totalVerifiedRevenue);

        // 4. Permit Lifecycle & Renewal Forecasting
        $activePermitsCount = Permit::where('status', 'active')->count();
        $renewals30Days = Permit::where('status', 'active')
            ->whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addDays(30)])
            ->count();
        $renewals60Days = Permit::where('status', 'active')
            ->whereBetween('expiry_date', [Carbon::now()->addDays(31), Carbon::now()->addDays(60)])
            ->count();
        $renewals90Days = Permit::where('status', 'active')
            ->whereBetween('expiry_date', [Carbon::now()->addDays(61), Carbon::now()->addDays(90)])
            ->count();
        $suspendedPermitsCount = Permit::where('status', 'suspended')->count();
        $expiredPermitsCount = Permit::where('status', 'expired')->count();

        // 5. PPP Capital Pipeline Summary
        $pppTotalCapex = (float) PppProject::sum('estimated_capital_value');
        $pppProjectsByStage = PppProject::selectRaw('current_stage, count(*) as count')
            ->groupBy('current_stage')
            ->pluck('count', 'current_stage')
            ->toArray();
        $totalInvestorEnquiries = InvestorEnquiry::count();
        $repliedInvestorEnquiries = InvestorEnquiry::where('status', 'replied')->count();
        $investorResponseRate = $totalInvestorEnquiries > 0 ? round(($repliedInvestorEnquiries / $totalInvestorEnquiries) * 100, 1) : 100.0;

        return view('staff.reports.index', compact(
            'startDate',
            'endDate',
            'totalApplications',
            'applicationsByStatus',
            'applicationsByService',
            'slaComplianceRate',
            'avgTurnaroundDays',
            'medianTurnaroundDays',
            'totalCompleted',
            'overdueCount',
            'approachingCount',
            'bottleneckList',
            'totalAssessed',
            'totalVerifiedRevenue',
            'totalPendingReconciliation',
            'outstandingDemand',
            'activePermitsCount',
            'renewals30Days',
            'renewals60Days',
            'renewals90Days',
            'suspendedPermitsCount',
            'expiredPermitsCount',
            'pppTotalCapex',
            'pppProjectsByStage',
            'totalInvestorEnquiries',
            'repliedInvestorEnquiries',
            'investorResponseRate'
        ));
    }

    /**
     * CSV Export of Applications Register.
     */
    public function exportApplications(Request $request): StreamedResponse
    {
        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'report.export_applications',
            'auditable_type' => 'Application',
            'auditable_id'   => 0,
            'new_values'     => json_encode(['format' => 'csv']),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        $fileName = 'pipra_applications_register_' . now()->format('Y_m_d_His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Reference Number',
                'Tracking Code',
                'Organisation',
                'Service',
                'Status',
                'LGA',
                'Total Fee (NGN)',
                'Payment Status',
                'Submitted At',
                'Permit Issued At',
            ]);

            Application::with(['organisation', 'service'])->chunk(100, function ($apps) use ($handle) {
                foreach ($apps as $app) {
                    fputcsv($handle, [
                        $app->reference_number,
                        $app->tracking_code,
                        $app->organisation->name ?? 'N/A',
                        $app->service->name ?? 'N/A',
                        $app->status,
                        $app->lga,
                        number_format($app->total_assessed_fee ?? 0, 2, '.', ''),
                        $app->payment_status,
                        $app->submitted_at ? Carbon::parse($app->submitted_at)->toDateTimeString() : '',
                        $app->permit_issued_at ? Carbon::parse($app->permit_issued_at)->toDateTimeString() : '',
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    /**
     * CSV Export of Financial Revenue Ledger.
     */
    public function exportRevenue(Request $request): StreamedResponse
    {
        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'report.export_revenue',
            'auditable_type' => 'Payment',
            'auditable_id'   => 0,
            'new_values'     => json_encode(['format' => 'csv']),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        $fileName = 'pipra_revenue_ledger_' . now()->format('Y_m_d_His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Payment Reference',
                'Assessment Reference',
                'Application Reference',
                'Organisation',
                'Amount (NGN)',
                'Payment Method',
                'Transaction Ref',
                'Status',
                'Reconciled At',
            ]);

            Payment::with(['assessment.application.organisation'])->chunk(100, function ($payments) use ($handle) {
                foreach ($payments as $p) {
                    fputcsv($handle, [
                        $p->payment_reference ?? 'PAY-' . $p->id,
                        $p->assessment->assessment_number ?? 'N/A',
                        $p->assessment->application->reference_number ?? 'N/A',
                        $p->assessment->application->organisation->name ?? 'N/A',
                        number_format($p->amount ?? 0, 2, '.', ''),
                        $p->payment_method ?? 'Bank Transfer',
                        $p->transaction_reference ?? '',
                        $p->status,
                        $p->verified_at ? Carbon::parse($p->verified_at)->toDateTimeString() : '',
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }
}
