<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\ApplicationDocument;
use App\Models\AuditLog;
use App\Models\Service;
use App\Models\FeeVersion;
use App\Models\FeeItem;
use App\Models\User;
use App\Models\Organisation;
use App\Notifications\ApplicationStatusChangedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationService
{
    /**
     * Generate the next sequential reference number.
     * Format: PIPRA-APP-YYYY-XXXX (e.g. PIPRA-APP-2026-0001)
     */
    public function generateReferenceNumber(): string
    {
        $year = date('Y');
        $prefix = "PIPRA-APP-{$year}-";

        return DB::transaction(function () use ($prefix, $year) {
            $latest = Application::where('reference_number', 'LIKE', "{$prefix}%")
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            if ($latest) {
                $lastNumber = (int) substr($latest->reference_number, strlen($prefix));
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Calculate initial estimated fee based on current active fee version for service.
     */
    public function calculateEstimatedFee(Service $service, array $data): float
    {
        $feeVersion = $service->currentFeeVersion;
        if (!$feeVersion) {
            return 0.00;
        }

        $total = 0.00;
        $routeMeters = (float) ($data['route_length_meters'] ?? 0);
        $poleCount = (int) ($data['pole_count'] ?? 0);
        $mastCount = (int) ($data['mast_count'] ?? 1);

        foreach ($feeVersion->feeItems ?? [] as $item) {
            switch ($item->fee_type) {
                case 'fixed':
                    $total += (float) $item->base_amount;
                    break;
                case 'per_metre':
                    $total += ((float) $item->base_amount) * $routeMeters;
                    break;
                case 'per_pole':
                    $total += ((float) $item->base_amount) * $poleCount;
                    break;
                case 'per_mast':
                    $total += ((float) $item->base_amount) * $mastCount;
                    break;
                default:
                    $total += (float) $item->base_amount;
                    break;
            }
        }

        return round($total, 2);
    }

    /**
     * Create a new draft application.
     */
    public function createDraft(Service $service, Organisation $organisation, User $user, array $validated): Application
    {
        $refNumber = $this->generateReferenceNumber();
        $trackingCode = Str::upper(Str::random(12));
        $feeVersion = $service->currentFeeVersion;

        $estimatedFee = $this->calculateEstimatedFee($service, $validated);

        return DB::transaction(function () use ($service, $organisation, $user, $validated, $refNumber, $trackingCode, $feeVersion, $estimatedFee) {
            $application = Application::create([
                'reference_number'    => $refNumber,
                'organisation_id'     => $organisation->id,
                'user_id'             => $user->id,
                'service_id'          => $service->id,
                'fee_version_id'      => $feeVersion?->id,
                'form_schema_version' => $service->activeFormSchema?->version ?? 1,
                'status'              => 'draft',
                'current_stage'       => 'Draft',
                'tracking_code'       => $trackingCode,
                'project_title'       => $validated['project_title'],
                'lga'                 => $validated['lga'] ?? null,
                'location_address'    => $validated['location_address'] ?? null,
                'coordinates_lat'     => $validated['coordinates_lat'] ?? null,
                'coordinates_lng'     => $validated['coordinates_lng'] ?? null,
                'route_length_meters' => $validated['route_length_meters'] ?? null,
                'pole_count'          => $validated['pole_count'] ?? null,
                'mast_count'          => $validated['mast_count'] ?? null,
                'form_data'           => $validated['form_data'] ?? [],
                'total_assessed_fee'  => $estimatedFee,
                'payment_status'      => 'unpaid',
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => null,
                'to_status'              => 'draft',
                'user_id'                => $user->id,
                'action_title'           => 'Draft Created',
                'notes'                  => 'Initial application draft initialized.',
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $user->id,
                'action'         => 'application.created_draft',
                'auditable_type' => 'Application',
                'auditable_id'   => $application->id,
                'new_values'     => json_encode(['ref' => $refNumber, 'service' => $service->code]),
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            return $application;
        });
    }

    /**
     * Submit an application (transition from draft to submitted).
     */
    public function submitApplication(Application $application, User $user): Application
    {
        return DB::transaction(function () use ($application, $user) {
            $prevStatus = $application->status;

            // Update financial assessment
            $estimatedFee = $this->calculateEstimatedFee($application->service, [
                'route_length_meters' => $application->route_length_meters,
                'pole_count'          => $application->pole_count,
                'mast_count'          => $application->mast_count,
            ]);

            $application->update([
                'status'             => 'submitted',
                'current_stage'      => 'Intake Screening',
                'submitted_at'       => now(),
                'total_assessed_fee' => $estimatedFee,
                'is_clock_paused'    => false,
            ]);

            ApplicationStatusHistory::create([
                'application_id'         => $application->id,
                'from_status'            => $prevStatus,
                'to_status'              => 'submitted',
                'user_id'                => $user->id,
                'action_title'           => 'Application Submitted',
                'notes'                  => 'Application formally lodged by applicant organization. Transferred to PIPRA Intake & Screening Queue.',
                'is_public_to_applicant' => true,
            ]);

            AuditLog::create([
                'user_id'        => $user->id,
                'action'         => 'application.submitted',
                'auditable_type' => 'Application',
                'auditable_id'   => $application->id,
                'new_values'     => json_encode([
                    'ref' => $application->reference_number,
                    'status' => 'submitted',
                    'assessed_fee' => $estimatedFee
                ]),
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
            ]);

            // Notify applicant
            $user->notify(new ApplicationStatusChangedNotification(
                title: "Application Received & Lodged",
                message: "Your application {$application->reference_number} for {$application->service->name} has been received. Completeness screening has begun.",
                referenceNumber: $application->reference_number,
                actionUrl: route('portal.applications.show', $application),
                status: 'submitted',
                type: 'info'
            ));

            // Alert staff intake desk
            $staffUsers = User::where('is_staff', true)->get();
            foreach ($staffUsers as $staff) {
                $staff->notify(new ApplicationStatusChangedNotification(
                    title: "New Intake Dossier Lodged",
                    message: "A new application {$application->reference_number} was submitted by {$application->organisation->name}. Completeness screening required.",
                    referenceNumber: $application->reference_number,
                    actionUrl: route('staff.applications.show', $application),
                    status: 'submitted',
                    type: 'info'
                ));
            }

            return $application;
        });
    }

    /**
     * Store an uploaded document for an application.
     */
    public function attachDocument(
        Application $application,
        UploadedFile $file,
        string $documentType,
        string $title,
        ?int $deficiencyId = null
    ): ApplicationDocument {
        $path = $file->store("applications/{$application->id}/documents", 'private');
        $checksum = hash_file('sha256', $file->getRealPath());

        return ApplicationDocument::create([
            'application_id' => $application->id,
            'deficiency_id'  => $deficiencyId,
            'document_type'  => $documentType,
            'title'          => $title,
            'file_path'      => $path,
            'original_name'  => $file->getClientOriginalName(),
            'mime_type'      => $file->getMimeType(),
            'file_size'      => $file->getSize(),
            'checksum'       => $checksum,
            'status'         => 'pending',
        ]);
    }
}
