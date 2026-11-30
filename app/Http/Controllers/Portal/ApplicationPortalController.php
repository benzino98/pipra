<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationDeficiency;
use App\Models\ApplicationComment;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SystemSetting;
use App\Services\ApplicationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationPortalController extends Controller
{
    public function __construct(
        protected ApplicationService $applicationService
    ) {}

    /**
     * List all applications for the applicant's organisation.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $org = $user->primaryOrganisation();

        $query = Application::where('organisation_id', $org->id)
            ->with(['service.category', 'assignedOfficer'])
            ->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($serviceId = $request->get('service_id')) {
            $query->where('service_id', $serviceId);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'LIKE', "%{$search}%")
                  ->orWhere('project_title', 'LIKE', "%{$search}%")
                  ->orWhere('tracking_code', 'LIKE', "%{$search}%");
            });
        }

        $applications = $query->paginate(10)->withQueryString();
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('portal.applications.index', compact('applications', 'services', 'org'));
    }

    /**
     * Service catalogue selection screen.
     */
    public function selectService(): View
    {
        $categories = ServiceCategory::where('is_active', true)
            ->with(['services' => function ($q) {
                $q->where('is_active', true)
                  ->with(['requirements', 'currentFeeVersion.feeItems']);
            }])
            ->orderBy('sort_order')
            ->get();

        return view('portal.applications.select_service', compact('categories'));
    }

    /**
     * Show multi-step application form for a specific service.
     */
    public function create(Service $service): View
    {
        $service->load(['requirements', 'activeFormSchema', 'currentFeeVersion.feeItems']);
        $schema = $service->activeFormSchema?->schema_data ?? [];
        $user = Auth::user();
        $org = $user->primaryOrganisation();

        // Plateau LGAs from system setting or standard Plateau list
        $lgas = [
            'Barkin Ladi', 'Bassa', 'Bokkos', 'Jos East', 'Jos North', 'Jos South',
            'Kanam', 'Kanke', 'Langtang North', 'Langtang South', 'Mangu', 'Mikang',
            'Pankshin', 'Qua\'an Pan', 'Riyom', 'Shendam', 'Wase'
        ];

        return view('portal.applications.create', compact('service', 'schema', 'org', 'lgas'));
    }

    /**
     * Store new application draft.
     */
    public function store(Request $request, Service $service): RedirectResponse
    {
        $user = Auth::user();
        $org = $user->primaryOrganisation();

        $validated = $request->validate([
            'project_title'       => 'required|string|max:255',
            'lga'                 => 'required|string|max:100',
            'location_address'    => 'required|string|max:500',
            'coordinates_lat'     => 'nullable|numeric|between:-90,90',
            'coordinates_lng'     => 'nullable|numeric|between:-180,180',
            'route_length_meters' => 'nullable|numeric|min:0',
            'pole_count'          => 'nullable|integer|min:0',
            'mast_count'          => 'nullable|integer|min:0',
            'form_data'           => 'nullable|array',
            'action'              => 'required|in:draft,submit',
        ]);

        $application = $this->applicationService->createDraft($service, $org, $user, $validated);

        if ($validated['action'] === 'submit') {
            $this->applicationService->submitApplication($application, $user);
            return redirect()->route('portal.applications.show', $application)
                ->with('success', "Application {$application->reference_number} successfully submitted to PIPRA Intake.");
        }

        return redirect()->route('portal.applications.edit', $application)
            ->with('info', "Draft application {$application->reference_number} saved. You can now upload required documents and finalize.");
    }

    /**
     * Edit / Resume a draft application.
     */
    public function edit(Application $application): View|RedirectResponse
    {
        $this->authorizeAccess($application);

        if ($application->status !== 'draft') {
            return redirect()->route('portal.applications.show', $application)
                ->with('info', 'This application has already been submitted and cannot be edited directly.');
        }

        $application->load(['service.requirements', 'service.activeFormSchema', 'documents']);
        $schema = $application->service->activeFormSchema?->schema_data ?? [];
        $lgas = [
            'Barkin Ladi', 'Bassa', 'Bokkos', 'Jos East', 'Jos North', 'Jos South',
            'Kanam', 'Kanke', 'Langtang North', 'Langtang South', 'Mangu', 'Mikang',
            'Pankshin', 'Qua\'an Pan', 'Riyom', 'Shendam', 'Wase'
        ];

        return view('portal.applications.edit', compact('application', 'schema', 'lgas'));
    }

    /**
     * Update draft application details.
     */
    public function update(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        if ($application->status !== 'draft') {
            return redirect()->route('portal.applications.show', $application)
                ->with('error', 'Only draft applications can be modified.');
        }

        $validated = $request->validate([
            'project_title'       => 'required|string|max:255',
            'lga'                 => 'required|string|max:100',
            'location_address'    => 'required|string|max:500',
            'coordinates_lat'     => 'nullable|numeric|between:-90,90',
            'coordinates_lng'     => 'nullable|numeric|between:-180,180',
            'route_length_meters' => 'nullable|numeric|min:0',
            'pole_count'          => 'nullable|integer|min:0',
            'mast_count'          => 'nullable|integer|min:0',
            'form_data'           => 'nullable|array',
            'action'              => 'required|in:save,submit',
        ]);

        $estimatedFee = $this->applicationService->calculateEstimatedFee($application->service, $validated);

        $application->update([
            'project_title'       => $validated['project_title'],
            'lga'                 => $validated['lga'],
            'location_address'    => $validated['location_address'],
            'coordinates_lat'     => $validated['coordinates_lat'] ?? null,
            'coordinates_lng'     => $validated['coordinates_lng'] ?? null,
            'route_length_meters' => $validated['route_length_meters'] ?? null,
            'pole_count'          => $validated['pole_count'] ?? null,
            'mast_count'          => $validated['mast_count'] ?? null,
            'form_data'           => $validated['form_data'] ?? [],
            'total_assessed_fee'  => $estimatedFee,
        ]);

        if ($validated['action'] === 'submit') {
            $this->applicationService->submitApplication($application, Auth::user());
            return redirect()->route('portal.applications.show', $application)
                ->with('success', "Application {$application->reference_number} has been submitted for official regulatory review.");
        }

        return back()->with('success', 'Draft changes saved successfully.');
    }

    /**
     * Submit application from draft.
     */
    public function submit(Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        if ($application->status !== 'draft') {
            return redirect()->route('portal.applications.show', $application)
                ->with('info', 'Application is already submitted.');
        }

        $this->applicationService->submitApplication($application, Auth::user());

        return redirect()->route('portal.applications.show', $application)
            ->with('success', "Application {$application->reference_number} officially lodged with PIPRA. Tracking code: {$application->tracking_code}");
    }

    /**
     * Show single application details, SLA clock, status timeline, documents.
     */
    public function show(Application $application): View
    {
        $this->authorizeAccess($application);

        $application->load([
            'service.category',
            'service.requirements',
            'documents',
            'statusHistories.user',
            'deficiencies.issuedBy',
            'comments' => fn($q) => $q->where('is_internal', false)->with('user'),
            'organisation',
            'permit',
        ]);

        return view('portal.applications.show', compact('application'));
    }

    /**
     * Upload an attachment document to the application.
     */
    public function uploadDocument(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAccess($application);

        $request->validate([
            'document_type' => 'required|string|max:100',
            'title'         => 'required|string|max:255',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png,dwg,zip|max:20480', // 20MB limit
            'deficiency_id' => 'nullable|exists:application_deficiencies,id',
        ]);

        $this->applicationService->attachDocument(
            $application,
            $request->file('document_file'),
            $request->document_type,
            $request->title,
            $request->deficiency_id ? (int) $request->deficiency_id : null
        );

        return back()->with('success', 'Document uploaded securely.');
    }

    /**
     * Download an uploaded application document securely.
     */
    public function downloadDocument(Application $application, ApplicationDocument $document): StreamedResponse
    {
        $this->authorizeAccess($application);
        abort_unless($document->application_id === $application->id, 403);

        return Storage::disk('private')->download($document->file_path, $document->original_name);
    }

    /**
     * Delete an uploaded document (draft stage only).
     */
    public function deleteDocument(Application $application, ApplicationDocument $document): RedirectResponse
    {
        $this->authorizeAccess($application);
        abort_unless($document->application_id === $application->id, 403);

        if ($application->status !== 'draft') {
            return back()->with('error', 'Cannot delete documents after formal submission.');
        }

        Storage::disk('private')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document removed.');
    }

    /**
     * Respond to an active Deficiency Notice.
     */
    public function respondDeficiency(Request $request, Application $application, ApplicationDeficiency $deficiency): RedirectResponse
    {
        $this->authorizeAccess($application);
        abort_unless($deficiency->application_id === $application->id, 403);

        $validated = $request->validate([
            'applicant_response' => 'required|string|min:10|max:2000',
            'attachment'         => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:20480',
        ]);

        if ($request->hasFile('attachment')) {
            $this->applicationService->attachDocument(
                $application,
                $request->file('attachment'),
                $deficiency->deficiency_type,
                "Response Document for Deficiency #{$deficiency->id}",
                $deficiency->id
            );
        }

        $deficiency->update([
            'applicant_response' => $validated['applicant_response'],
            'responded_at'       => now(),
            'status'             => 'responded',
        ]);

        // If application was on deficiency_issued, resume clock and update stage
        if ($application->status === 'deficiency_issued') {
            $application->update([
                'status'          => 'under_screening',
                'current_stage'   => 'Intake Screening (Resubmitted)',
                'is_clock_paused' => false,
            ]);
        }

        return back()->with('success', 'Your response to the deficiency notice has been logged for review.');
    }

    /**
     * Printable formal acknowledgement slip / receipt.
     */
    public function receipt(Application $application): View
    {
        $this->authorizeAccess($application);
        $application->load(['service.category', 'organisation', 'user']);

        return view('portal.applications.receipt', compact('application'));
    }

    /**
     * Helper to verify multi-tenancy access control.
     */
    private function authorizeAccess(Application $application): void
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            return;
        }

        $org = $user->primaryOrganisation();
        abort_unless($org && $application->organisation_id === $org->id, 403, 'Unauthorized access to this application record.');
    }
}
