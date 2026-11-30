<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\ApplicationDeficiency;
use App\Models\ApplicationComment;
use App\Models\ApplicationDocument;
use App\Models\Inspection;
use App\Models\SecurityClearance;
use App\Models\FeeAssessment;
use App\Models\FeeAssessmentItem;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ApplicationService;
use App\Notifications\ApplicationStatusChangedNotification;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegulatoryWorkflowService
{
    public function __construct(
        protected ApplicationService $applicationService
    ) {}

    /**
     * Start completeness screening on a submitted application.
     */
    public function startScreening(Application $application, User $staff): Application
    {
        return DB::transaction(function () use ($application, $staff) {
            $prev = $application->status;
            $application->update([
                'status'               => 'under_screening',
                'current_stage'        => 'Intake Screening',
                'screening_started_at' => now(),
                'assigned_to_user_id'  => $staff->id,
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => $prev,
                'to_status'              => 'under_screening',
                'user_id'                => $staff->id,
                'action_title'           => 'Completeness Screening Started',
                'notes'                  => "Officer {$staff->name} commenced statutory document and alignment completeness screening.",
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $staff->id,
                'action'         => 'workflow.screening_started',
                'auditable_type' => 'Application',
                'auditable_id'   => $application->id,
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            return $application;
        });
    }

    /**
     * Issue a formal Deficiency Notice (pauses SLA clock).
     */
    public function issueDeficiency(Application $application, User $staff, array $data): ApplicationDeficiency
    {
        return DB::transaction(function () use ($application, $staff, $data) {
            $prev = $application->status;

            $deficiency = ApplicationDeficiency::create([
                'application_id'    => $application->id,
                'issued_by_user_id' => $staff->id,
                'deficiency_type'   => $data['deficiency_type'] ?? 'incomplete_documents',
                'title'             => $data['title'],
                'description'       => $data['description'],
                'required_action'   => $data['required_action'],
                'due_date'          => $data['due_date'] ?? now()->addDays(7),
                'status'            => 'open',
            ]);

            $application->update([
                'status'              => 'deficiency_issued',
                'current_stage'       => 'Deficiency Notice Issued',
                'is_clock_paused'     => true,
                'clock_paused_reason' => "Deficiency Notice: {$data['title']}",
                'clock_paused_at'     => now(),
                'waiting_for_applicant_at' => now(),
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => $prev,
                'to_status'              => 'deficiency_issued',
                'user_id'                => $staff->id,
                'action_title'           => 'Deficiency Notice Issued',
                'notes'                  => "Deficiency notice issued: {$data['title']}. Statutory SLA clock paused pending applicant remedy.",
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $staff->id,
                'action'         => 'workflow.deficiency_issued',
                'auditable_type' => 'ApplicationDeficiency',
                'auditable_id'   => $deficiency->id,
                'new_values'     => json_encode(['title' => $deficiency->title, 'app_ref' => $application->reference_number]),
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            if ($application->user) {
                $application->user->notify(new ApplicationStatusChangedNotification(
                    title: "Deficiency Notice Issued",
                    message: "A deficiency notice was issued for application {$application->reference_number}: {$data['title']}. Please review and supply required corrections.",
                    referenceNumber: $application->reference_number,
                    actionUrl: route('portal.applications.show', $application),
                    status: 'deficiency_issued',
                    type: 'warning'
                ));
            }

            return $deficiency;
        });
    }

    /**
     * Complete screening and route to Technical Review / Site Inspection.
     */
    public function completeScreening(Application $application, User $staff, ?string $notes = null): Application
    {
        return DB::transaction(function () use ($application, $staff, $notes) {
            $prev = $application->status;
            $application->update([
                'status'                    => 'technical_review',
                'current_stage'             => 'Technical Review',
                'completeness_confirmed_at' => now(),
                'technical_review_started_at' => now(),
                'is_clock_paused'           => false,
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => $prev,
                'to_status'              => 'technical_review',
                'user_id'                => $staff->id,
                'action_title'           => 'Completeness Screening Passed',
                'notes'                  => $notes ?? 'All mandatory requirements and specifications verified complete. Transferred to Engineering & Technical Review.',
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $staff->id,
                'action'         => 'workflow.screening_completed',
                'auditable_type' => 'Application',
                'auditable_id'   => $application->id,
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            return $application;
        });
    }

    /**
     * Submit engineering technical review findings.
     */
    public function submitTechnicalReview(Application $application, User $staff, string $recommendation, ?string $notes = null): Application
    {
        return DB::transaction(function () use ($application, $staff, $recommendation, $notes) {
            $prev = $application->status;

            // Route based on recommendation
            $nextStatus = match ($recommendation) {
                'approve_for_inspection' => 'inspection_scheduled',
                'approve_for_clearance'  => 'security_clearance',
                'approve_direct'         => 'fee_assessed',
                'recommend_rejection'    => 'pending_approval',
                default                  => 'technical_review',
            };

            $application->update([
                'status'         => $nextStatus,
                'current_stage'  => match ($nextStatus) {
                    'inspection_scheduled' => 'Site Inspection',
                    'security_clearance'   => 'Security Liaison',
                    'fee_assessed'         => 'Fee Assessment & Billing',
                    'pending_approval'     => 'Executive Decision',
                    default                => 'Technical Review',
                },
                'decision_notes' => $notes,
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => $prev,
                'to_status'              => $nextStatus,
                'user_id'                => $staff->id,
                'action_title'           => 'Technical Review Completed: ' . ucwords(str_replace('_', ' ', $recommendation)),
                'notes'                  => $notes ?? 'Technical specifications assessed by engineering unit.',
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $staff->id,
                'action'         => 'workflow.technical_review',
                'auditable_type' => 'Application',
                'auditable_id'   => $application->id,
                'new_values'     => json_encode(['recommendation' => $recommendation]),
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            return $application;
        });
    }

    /**
     * Schedule a site inspection.
     */
    public function scheduleInspection(Application $application, User $staff, array $data): Inspection
    {
        return DB::transaction(function () use ($application, $staff, $data) {
            $count = Inspection::count() + 1;
            $inspNumber = 'INSP-' . date('Y') . '-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);

            $inspection = Inspection::create([
                'application_id'     => $application->id,
                'inspection_number'  => $inspNumber,
                'inspection_type'    => $data['inspection_type'] ?? 'site_verification',
                'scheduled_at'       => $data['scheduled_at'],
                'inspector_user_id'  => $data['inspector_user_id'] ?? $staff->id,
                'status'             => 'scheduled',
                'location_address'   => $data['location_address'] ?? $application->location_address,
                'site_contact_name'  => $data['site_contact_name'] ?? null,
                'site_contact_phone' => $data['site_contact_phone'] ?? null,
            ]);

            $application->update([
                'status'                 => 'inspection_scheduled',
                'current_stage'          => 'Site Inspection',
                'inspection_pending_at'  => now(),
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => $application->status,
                'to_status'              => 'inspection_scheduled',
                'user_id'                => $staff->id,
                'action_title'           => "Inspection Scheduled ({$inspNumber})",
                'notes'                  => "Field inspection scheduled for " . date('d M Y, h:i A', strtotime($data['scheduled_at'])),
                'is_public_to_applicant' => true,
            ]);

            return $inspection;
        });
    }

    /**
     * Record completed inspection findings and field report.
     */
    public function recordInspectionFindings(Inspection $inspection, User $inspector, array $data): Inspection
    {
        return DB::transaction(function () use ($inspection, $inspector, $data) {
            $inspection->update([
                'status'             => 'completed',
                'actual_latitude'    => $data['actual_latitude'] ?? null,
                'actual_longitude'   => $data['actual_longitude'] ?? null,
                'findings_summary'   => $data['findings_summary'],
                'recommendation'     => $data['recommendation'],
                'checklist_results'  => $data['checklist_results'] ?? [],
                'completed_at'       => now(),
            ]);

            $application = $inspection->application;

            // Transition application to fee assessment or next gate
            $application->update([
                'status'        => 'fee_assessed',
                'current_stage' => 'Fee Assessment & Billing',
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => 'inspection_scheduled',
                'to_status'              => 'fee_assessed',
                'user_id'                => $inspector->id,
                'action_title'           => 'Field Inspection Completed',
                'notes'                  => "Inspector filed findings. Recommendation: " . ucfirst(str_replace('_', ' ', $data['recommendation'])),
                'is_public_to_applicant' => true,
            ]);

            return $inspection;
        });
    }

    /**
     * Request security clearance from external agency (DSS, Police, NSCDC).
     */
    public function requestSecurityClearance(Application $application, User $liaison, array $data): SecurityClearance
    {
        return DB::transaction(function () use ($application, $liaison, $data) {
            $count = SecurityClearance::count() + 1;
            $scRef = 'SC-' . date('Y') . '-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);

            $clearance = SecurityClearance::create([
                'application_id'           => $application->id,
                'clearance_reference'      => $scRef,
                'external_agency'          => $data['external_agency'],
                'agency_tracking_reference'=> $data['agency_tracking_reference'] ?? null,
                'liaison_user_id'          => $liaison->id,
                'requested_at'             => now(),
                'status'                   => 'pending',
                'notes'                    => $data['notes'] ?? null,
            ]);

            $application->update([
                'status'                        => 'security_clearance',
                'current_stage'                 => 'Security Clearance',
                'security_clearance_pending_at' => now(),
                'is_clock_paused'               => true,
                'clock_paused_reason'           => "Security clearance liaison with {$data['external_agency']}",
                'clock_paused_at'               => now(),
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => 'security_clearance',
                'to_status'              => 'security_clearance',
                'user_id'                => $liaison->id,
                'action_title'           => "Security Clearance Requested ({$scRef})",
                'notes'                  => "Formal clearance dossier dispatched to {$data['external_agency']}. SLA paused per statutory inter-agency protocol.",
                'is_public_to_applicant' => true,
            ]);

            return $clearance;
        });
    }

    /**
     * Update security clearance outcome.
     */
    public function updateSecurityClearance(SecurityClearance $clearance, User $staff, string $status, ?string $notes = null): SecurityClearance
    {
        return DB::transaction(function () use ($clearance, $staff, $status, $notes) {
            $clearance->update([
                'status'       => $status,
                'outcome_date' => now(),
                'notes'        => $notes ?? $clearance->notes,
            ]);

            $application = $clearance->application;

            if ($status === 'cleared') {
                $application->update([
                    'status'          => 'fee_assessed',
                    'current_stage'   => 'Fee Assessment & Billing',
                    'is_clock_paused' => false,
                ]);

                ApplicationStatusHistory::create([
                    'application_id'         => $application->id,
                    'from_status'            => 'security_clearance',
                    'to_status'              => 'fee_assessed',
                    'user_id'                => $staff->id,
                    'action_title'           => 'Security Clearance Granted',
                    'notes'                  => "Clearance confirmed by {$clearance->external_agency}. Clock resumed.",
                    'is_public_to_applicant' => true,
                ]);
            }

            return $clearance;
        });
    }

    /**
     * Generate official formal Fee Assessment / Demand Notice.
     */
    public function generateFeeAssessment(Application $application, User $assessor, float $penalties = 0.00, float $waivers = 0.00, ?string $notes = null): FeeAssessment
    {
        return DB::transaction(function () use ($application, $assessor, $penalties, $waivers, $notes) {
            $count = FeeAssessment::count() + 1;
            $assessmentNumber = 'PIPRA-INV-' . date('Y') . '-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);

            $service = $application->service;
            $feeVersion = $service->currentFeeVersion;

            $subtotal = 0.00;
            $itemsData = [];

            if ($feeVersion) {
                $routeMeters = (float) ($application->route_length_meters ?? 0);
                $poleCount   = (int) ($application->pole_count ?? 0);
                $mastCount   = (int) ($application->mast_count ?? 1);

                foreach ($feeVersion->feeItems as $item) {
                    $qty = 1.00;
                    $lineTotal = (float) $item->base_amount;

                    if ($item->fee_type === 'per_metre') {
                        $qty = $routeMeters;
                        $lineTotal = ((float) $item->base_amount) * $qty;
                    } elseif ($item->fee_type === 'per_pole') {
                        $qty = $poleCount;
                        $lineTotal = ((float) $item->base_amount) * $qty;
                    } elseif ($item->fee_type === 'per_mast') {
                        $qty = $mastCount;
                        $lineTotal = ((float) $item->base_amount) * $qty;
                    }

                    $subtotal += $lineTotal;

                    $itemsData[] = [
                        'fee_item_id'        => $item->id,
                        'name'               => $item->name,
                        'fee_type'           => $item->fee_type,
                        'unit_rate'          => $item->base_amount,
                        'quantity'           => $qty,
                        'total_amount'       => $lineTotal,
                        'beneficiary_agency' => $item->collecting_agency ?? 'PIPRA',
                    ];
                }
            } else {
                $subtotal = (float) $application->total_assessed_fee;
                $itemsData[] = [
                    'fee_item_id'        => null,
                    'name'               => "Statutory Assessment: {$service->name}",
                    'fee_type'           => 'fixed',
                    'unit_rate'          => $subtotal,
                    'quantity'           => 1.00,
                    'total_amount'       => $subtotal,
                    'beneficiary_agency' => 'PIPRA',
                ];
            }

            $totalAmount = max(0.00, ($subtotal + $penalties) - $waivers);

            $assessment = FeeAssessment::create([
                'application_id'      => $application->id,
                'assessment_number'   => $assessmentNumber,
                'subtotal'            => $subtotal,
                'penalties'           => $penalties,
                'waivers'             => $waivers,
                'total_amount'        => $totalAmount,
                'status'              => 'assessed',
                'due_date'            => now()->addDays(14),
                'assessed_by_user_id' => $assessor->id,
                'notes'               => $notes,
            ]);

            foreach ($itemsData as $item) {
                $assessment->items()->create($item);
            }

            $application->update([
                'status'              => 'awaiting_payment',
                'current_stage'       => 'Awaiting Tariff Payment',
                'total_assessed_fee'  => $totalAmount,
                'fee_assessed_at'     => now(),
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => 'fee_assessed',
                'to_status'              => 'awaiting_payment',
                'user_id'                => $assessor->id,
                'action_title'           => "Fee Assessment Issued ({$assessmentNumber})",
                'notes'                  => "Demand notice issued for ₦" . number_format($totalAmount, 2) . ". Payment due by " . now()->addDays(14)->format('d M Y'),
                'is_public_to_applicant' => true,
            ]);

            return $assessment;
        });
    }

    /**
     * Record a payment against an assessment (e.g. bank transfer or gateway).
     */
    public function recordPayment(FeeAssessment $assessment, array $data): Payment
    {
        return DB::transaction(function () use ($assessment, $data) {
            $count = Payment::count() + 1;
            $payRef = 'PIPRA-PAY-' . date('Y') . '-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);

            $payment = Payment::create([
                'fee_assessment_id'    => $assessment->id,
                'application_id'       => $assessment->application_id,
                'payment_reference'    => $payRef,
                'transaction_reference'=> $data['transaction_reference'] ?? ('RRR-' . rand(10000000, 99999999)),
                'payment_channel'      => $data['payment_channel'] ?? 'bank_transfer',
                'amount'               => $data['amount'] ?? $assessment->total_amount,
                'currency'             => 'NGN',
                'status'               => $data['status'] ?? 'pending',
                'payer_name'           => $data['payer_name'] ?? $assessment->application->organisation->name,
                'payer_email'          => $data['payer_email'] ?? $assessment->application->user->email,
                'proof_file_path'      => $data['proof_file_path'] ?? null,
                'reconciliation_notes' => $data['reconciliation_notes'] ?? null,
            ]);

            return $payment;
        });
    }

    /**
     * Finance officer verifies and reconciles a payment.
     */
    public function verifyPayment(Payment $payment, User $financeOfficer, ?string $notes = null): Payment
    {
        return DB::transaction(function () use ($payment, $financeOfficer, $notes) {
            $payment->update([
                'status'               => 'verified',
                'verified_by_user_id'  => $financeOfficer->id,
                'verified_at'          => now(),
                'reconciliation_notes' => $notes ?? 'Bank credit confirmed against Plateau State TSA collection account.',
            ]);

            $assessment = $payment->feeAssessment;
            $assessment->update(['status' => 'paid']);

            $application = $payment->application;
            $application->update([
                'status'         => 'payment_verified',
                'current_stage'  => 'Payment Verified — Ready for Final Approval',
                'payment_status' => 'paid',
                'paid_at'        => now(),
                'total_paid_fee' => $payment->amount,
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => 'awaiting_payment',
                'to_status'              => 'payment_verified',
                'user_id'                => $financeOfficer->id,
                'action_title'           => "Payment Verified (₦" . number_format($payment->amount, 2) . ")",
                'notes'                  => "Payment reference {$payment->payment_reference} cleared and verified.",
                'is_public_to_applicant' => true,
            ]);

            return $payment;
        });
    }

    /**
     * Executive Approval Gate (Director / DG).
     */
    public function makeExecutiveDecision(Application $application, User $director, string $decision, ?string $notes = null): Application
    {
        return DB::transaction(function () use ($application, $director, $decision, $notes) {
            $prev = $application->status;
            $isApproved = ($decision === 'approved');

            $application->update([
                'status'             => $isApproved ? 'approved' : 'rejected',
                'current_stage'      => $isApproved ? 'Statutory Approval Granted' : 'Application Declined',
                'decision_at'        => now(),
                'decided_by_user_id' => $director->id,
                'decision_notes'     => $notes,
                'rejected_at'        => $isApproved ? null : now(),
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => $prev,
                'to_status'              => $isApproved ? 'approved' : 'rejected',
                'user_id'                => $director->id,
                'action_title'           => $isApproved ? 'Executive Permit Approval Granted' : 'Application Formally Declined',
                'notes'                  => $notes ?? ($isApproved ? 'All statutory gates cleared. Final authorization granted.' : 'Application declined by executive authority.'),
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $director->id,
                'action'         => $isApproved ? 'workflow.approved' : 'workflow.rejected',
                'auditable_type' => 'Application',
                'auditable_id'   => $application->id,
                'new_values'     => json_encode(['decision' => $decision, 'notes' => $notes]),
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            return $application;
        });
    }

    /**
     * Generate official Permit and sequential permit number.
     */
    public function issuePermit(Application $application, User $director, ?array $conditions = null): Permit
    {
        return DB::transaction(function () use ($application, $director, $conditions) {
            $year = date('Y');
            $count = Permit::whereYear('created_at', $year)->count() + 1;
            $permitNumber = "PLSG/PIPRA/PERM/{$year}/" . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $token = Str::upper(Str::random(32));

            $service = $application->service;
            $validityMonths = $service->validity_months ?: 12;

            $defaultConditions = [
                'Execution of works must conform strictly with submitted technical drawings and GIS coordinates.',
                'Excavated road corridors and shoulders must be reinstated within 48 hours of backfilling.',
                'Work zones must maintain adequate warning signage, barricades, and public safety precautions.',
                'The permit holder must notify PIPRA 24 hours prior to commencement of physical civil works.',
                'Subject to periodic statutory compliance monitoring and unannounced safety audits.',
            ];

            $permit = Permit::create([
                'permit_number'      => $permitNumber,
                'application_id'     => $application->id,
                'organisation_id'    => $application->organisation_id,
                'service_id'         => $application->service_id,
                'issue_date'         => now(),
                'expiry_date'        => now()->addMonths($validityMonths),
                'status'             => 'active',
                'issued_by_user_id'  => $director->id,
                'verification_token' => $token,
                'verification_url'   => route('verify.permit', ['code' => $permitNumber]),
                'conditions'         => $conditions ?? $defaultConditions,
                'assets_covered'     => [
                    'project_title'       => $application->project_title,
                    'lga'                 => $application->lga,
                    'location_address'    => $application->location_address,
                    'coordinates'         => "{$application->coordinates_lat}, {$application->coordinates_lng}",
                    'route_length_meters' => $application->route_length_meters,
                    'mast_count'          => $application->mast_count,
                    'pole_count'          => $application->pole_count,
                ],
            ]);

            $application->update([
                'status'           => 'permit_issued',
                'current_stage'    => 'Statutory Infrastructure Permit Issued',
                'permit_issued_at' => now(),
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => 'approved',
                'to_status'              => 'permit_issued',
                'user_id'                => $director->id,
                'action_title'           => "Statutory Permit Issued ({$permitNumber})",
                'notes'                  => "Official infrastructure permit generated. Valid until " . now()->addMonths($validityMonths)->format('d M Y'),
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $director->id,
                'action'         => 'workflow.permit_issued',
                'auditable_type' => 'Permit',
                'auditable_id'   => $permit->id,
                'new_values'     => json_encode(['permit_number' => $permitNumber]),
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            if ($application->user) {
                $application->user->notify(new ApplicationStatusChangedNotification(
                    title: "Infrastructure Permit Approved & Issued",
                    message: "Congratulations! Your application {$application->reference_number} has been approved. Permit #{$permitNumber} is available for download in your portal.",
                    referenceNumber: $application->reference_number,
                    actionUrl: route('portal.applications.show', $application),
                    status: 'permit_issued',
                    type: 'success'
                ));
            }

            return $permit;
        });
    }

    /**
     * Render and generate the official PDF for a permit using DomPDF.
     */
    public function generatePermitPdf(Permit $permit): string
    {
        $permit->load(['application', 'organisation', 'service.category', 'issuer']);

        $html = view('staff.permits.pdf', compact('permit'))->render();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $pdfContent = $dompdf->output();
        $fileName = "permits/{$permit->id}/" . str_replace('/', '_', $permit->permit_number) . ".pdf";

        Storage::disk('private')->put($fileName, $pdfContent);
        $permit->update(['permit_pdf_path' => $fileName]);

        return $fileName;
    }
}
