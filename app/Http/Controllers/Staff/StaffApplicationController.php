<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationDeficiency;
use App\Models\Inspection;
use App\Models\SecurityClearance;
use App\Models\FeeAssessment;
use App\Models\Payment;
use App\Models\User;
use App\Models\Service;
use App\Services\RegulatoryWorkflowService;
use App\Services\SlaCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class StaffApplicationController extends Controller
{
    public function __construct(
        protected RegulatoryWorkflowService $workflowService,
        protected SlaCalculatorService $slaCalculator
    ) {}

    /**
     * Applications intake and workflow directory.
     */
    public function index(Request $request): View
    {
        $query = Application::with(['service.category', 'organisation', 'assignedOfficer'])
            ->latest('submitted_at');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($stage = $request->get('stage')) {
            $query->where('current_stage', 'LIKE', "%{$stage}%");
        }

        if ($serviceId = $request->get('service_id')) {
            $query->where('service_id', $serviceId);
        }

        if ($lga = $request->get('lga')) {
            $query->where('lga', $lga);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'LIKE', "%{$search}%")
                  ->orWhere('project_title', 'LIKE', "%{$search}%")
                  ->orWhere('tracking_code', 'LIKE', "%{$search}%")
                  ->orWhereHas('organisation', function ($oq) use ($search) {
                      $oq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('rc_number', 'LIKE', "%{$search}%");
                  });
            });
        }

        $applications = $query->paginate(15)->withQueryString();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $staffUsers = User::where('is_staff', true)->get();

        return view('staff.applications.index', compact('applications', 'services', 'staffUsers'));
    }

    /**
     * 360-degree regulatory workspace for an application.
     */
    public function show(Application $application): View
    {
        $application->load([
            'service.category',
            'service.requirements',
            'service.currentFeeVersion.feeItems',
            'organisation.users',
            'user',
            'documents',
            'statusHistories.user',
            'deficiencies.issuedBy',
            'inspections.inspector',
            'securityClearances.liaison',
            'feeAssessments.items',
            'feeAssessments.payments.verifier',
            'payments.verifier',
            'permit.issuer',
            'assignedOfficer',
            'decidedBy',
        ]);

        $staffUsers = User::where('is_staff', true)->orderBy('name')->get();
        $slaMetrics = $this->slaCalculator->getApplicationSlaMetrics($application);

        return view('staff.applications.show', compact('application', 'staffUsers', 'slaMetrics'));
    }

    /**
     * Start completeness screening.
     */
    public function startScreening(Application $application): RedirectResponse
    {
        $this->workflowService->startScreening($application, Auth::user());
        return back()->with('success', "Completeness screening commenced on {$application->reference_number}.");
    }

    /**
     * Issue Deficiency Notice.
     */
    public function issueDeficiency(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'deficiency_type' => 'required|string|in:incomplete_documents,technical_clarification,alignment_deviation,payment_query,other',
            'description'     => 'required|string|min:10|max:2000',
            'required_action' => 'required|string|min:10|max:2000',
            'due_date'        => 'nullable|date|after:today',
        ]);

        $this->workflowService->issueDeficiency($application, Auth::user(), $validated);

        return back()->with('warning', "Deficiency Notice issued. SLA clock paused pending applicant resubmission.");
    }

    /**
     * Mark screening complete and advance.
     */
    public function completeScreening(Request $request, Application $application): RedirectResponse
    {
        $notes = $request->input('notes');
        $this->workflowService->completeScreening($application, Auth::user(), $notes);

        return back()->with('success', "Completeness screening confirmed. Routed to Technical Review.");
    }

    /**
     * Assign / Reassign officer.
     */
    public function assignOfficer(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_to_user_id' => 'required|exists:users,id',
            'assigned_department' => 'nullable|string|max:100',
        ]);

        $application->update($validated);

        return back()->with('success', 'Application assigned successfully.');
    }

    /**
     * Submit engineering technical review findings.
     */
    public function submitTechnicalReview(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'recommendation' => 'required|in:approve_for_inspection,approve_for_clearance,approve_direct,recommend_rejection',
            'notes'          => 'nullable|string|max:2000',
        ]);

        $this->workflowService->submitTechnicalReview(
            $application,
            Auth::user(),
            $validated['recommendation'],
            $validated['notes'] ?? null
        );

        return back()->with('success', 'Technical review evaluation submitted.');
    }

    /**
     * Schedule site inspection.
     */
    public function scheduleInspection(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'scheduled_at'       => 'required|date|after:now',
            'inspector_user_id'  => 'required|exists:users,id',
            'inspection_type'    => 'required|string|in:site_verification,pre_construction,reinstatement,annual_compliance',
            'location_address'   => 'nullable|string|max:500',
            'site_contact_name'  => 'nullable|string|max:255',
            'site_contact_phone' => 'nullable|string|max:50',
        ]);

        $inspection = $this->workflowService->scheduleInspection($application, Auth::user(), $validated);

        return back()->with('success', "Site inspection {$inspection->inspection_number} scheduled.");
    }

    /**
     * Record completed inspection report.
     */
    public function recordInspectionFindings(Request $request, Inspection $inspection): RedirectResponse
    {
        $validated = $request->validate([
            'actual_latitude'   => 'nullable|numeric|between:-90,90',
            'actual_longitude'  => 'nullable|numeric|between:-180,180',
            'findings_summary'  => 'required|string|min:10|max:3000',
            'recommendation'    => 'required|in:approve,approve_with_conditions,remediation_required,reject',
            'checklist_results' => 'nullable|array',
        ]);

        $this->workflowService->recordInspectionFindings($inspection, Auth::user(), $validated);

        return back()->with('success', "Inspection findings filed. Application advanced to Fee Assessment.");
    }

    /**
     * Request security clearance.
     */
    public function requestSecurityClearance(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'external_agency'           => 'required|string|max:255',
            'agency_tracking_reference' => 'nullable|string|max:100',
            'notes'                     => 'nullable|string|max:2000',
        ]);

        $this->workflowService->requestSecurityClearance($application, Auth::user(), $validated);

        return back()->with('info', "Security clearance request dispatched to {$validated['external_agency']}.");
    }

    /**
     * Update security clearance outcome.
     */
    public function updateSecurityClearance(Request $request, SecurityClearance $clearance): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:cleared,flagged,rejected',
            'notes'  => 'nullable|string|max:2000',
        ]);

        $this->workflowService->updateSecurityClearance($clearance, Auth::user(), $validated['status'], $validated['notes'] ?? null);

        return back()->with('success', "Security clearance updated to: {$validated['status']}.");
    }

    /**
     * Generate official Fee Assessment invoice.
     */
    public function generateAssessment(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'penalties' => 'nullable|numeric|min:0',
            'waivers'   => 'nullable|numeric|min:0',
            'notes'     => 'nullable|string|max:1000',
        ]);

        $penalties = (float) ($validated['penalties'] ?? 0);
        $waivers   = (float) ($validated['waivers'] ?? 0);
        $notes     = $validated['notes'] ?? null;

        $assessment = $this->workflowService->generateFeeAssessment($application, Auth::user(), $penalties, $waivers, $notes);

        return back()->with('success', "Demand Notice {$assessment->assessment_number} generated (₦" . number_format($assessment->total_amount, 2) . ").");
    }

    /**
     * Record manual/bank payment.
     */
    public function recordPayment(Request $request, FeeAssessment $assessment): RedirectResponse
    {
        $validated = $request->validate([
            'amount'                => 'required|numeric|min:1',
            'transaction_reference' => 'required|string|max:100',
            'payment_channel'       => 'required|string|in:bank_transfer,remita,card,direct_debit',
            'payer_name'            => 'nullable|string|max:255',
            'reconciliation_notes'  => 'nullable|string|max:1000',
        ]);

        $this->workflowService->recordPayment($assessment, $validated);

        return back()->with('success', "Payment receipt logged for verification.");
    }

    /**
     * Finance Officer verifies and reconciles payment.
     */
    public function verifyPayment(Request $request, Payment $payment): RedirectResponse
    {
        $notes = $request->input('notes');
        $this->workflowService->verifyPayment($payment, Auth::user(), $notes);

        return back()->with('success', "Payment {$payment->payment_reference} verified. Application ready for final approval.");
    }

    /**
     * Executive Approval Gate (Director / DG).
     */
    public function executiveDecision(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'notes'    => 'nullable|string|max:2000',
        ]);

        $this->workflowService->makeExecutiveDecision($application, Auth::user(), $validated['decision'], $validated['notes'] ?? null);

        if ($validated['decision'] === 'approved') {
            return back()->with('success', "Executive Approval granted. Proceed to generate official permit.");
        }

        return back()->with('warning', "Application has been formally declined.");
    }

    /**
     * Issue official permit.
     */
    public function issuePermit(Request $request, Application $application): RedirectResponse
    {
        if ($application->status !== 'approved') {
            return back()->with('error', 'Only approved applications can have a permit issued.');
        }

        $permit = $this->workflowService->issuePermit($application, Auth::user());
        $this->workflowService->generatePermitPdf($permit);

        return redirect()->route('staff.permits.show', $permit)
            ->with('success', "Statutory Permit {$permit->permit_number} issued and PDF generated successfully.");
    }

    /**
     * Verify individual uploaded document (approve / reject).
     */
    public function verifyDocument(Request $request, Application $application, ApplicationDocument $document): RedirectResponse
    {
        $validated = $request->validate([
            'status'           => 'required|in:verified,rejected',
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $document->update([
            'status'              => $validated['status'],
            'verified_by_user_id' => Auth::id(),
            'verified_at'         => now(),
            'rejection_reason'    => $validated['rejection_reason'] ?? null,
        ]);

        return back()->with('success', "Document {$document->title} marked as {$validated['status']}.");
    }
}
