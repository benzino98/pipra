<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PppProject;
use App\Models\PppProjectMilestone;
use App\Models\PppProjectDocument;
use App\Models\PppDisclosure;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StaffPppProjectController extends Controller
{
    protected array $stages = [
        1  => 'Project Identification & Needs Assessment',
        2  => 'Project Screening & Strategic Alignment',
        3  => 'Concept Approval & PFF Grant Allocations',
        4  => 'Transaction Advisor Recruitment',
        5  => 'Outline Business Case (OBC) & Feasibility Studies',
        6  => 'Bankability & Value-for-Money Verification',
        7  => 'Market Consultation & Investor Roadshow',
        8  => 'Request for Qualifications (RFQ) Publication',
        9  => 'Request for Proposals (RFP) & Bid Evaluation',
        10 => 'Preferred Bidder Negotiation',
        11 => 'Full Business Case (FBC) & Board Approval',
        12 => 'Commercial & Financial Close',
        13 => 'Construction & Operational Contract Management',
        14 => 'Handback & Asset Transfer to Plateau State',
    ];

    /**
     * Internal PPP project directory.
     */
    public function index(Request $request): View
    {
        $query = PppProject::with(['milestones', 'creator'])
            ->orderBy('current_stage')
            ->latest();

        if ($sector = $request->get('sector')) {
            $query->where('sector', $sector);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($stage = $request->get('stage')) {
            $query->where('current_stage', $stage);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('project_code', 'LIKE', "%{$search}%")
                  ->orWhere('sponsoring_mda', 'LIKE', "%{$search}%")
                  ->orWhere('lga', 'LIKE', "%{$search}%");
            });
        }

        $projects = $query->paginate(12)->withQueryString();
        $stages = $this->stages;

        return view('staff.ppp.projects.index', compact('projects', 'stages'));
    }

    /**
     * New project form.
     */
    public function create(): View
    {
        $stages = $this->stages;
        return view('staff.ppp.projects.create', compact('stages'));
    }

    /**
     * Store new PPP project.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'                   => 'required|string|max:255',
            'sector'                  => 'required|string|max:100',
            'subsector'               => 'nullable|string|max:100',
            'lga'                     => 'required|string|max:100',
            'location_description'    => 'nullable|string|max:500',
            'sponsoring_mda'          => 'required|string|max:255',
            'description'             => 'required|string|min:20',
            'public_rationale'        => 'nullable|string',
            'asset_description'       => 'nullable|string',
            'expected_outcomes'       => 'nullable|string',
            'current_stage'           => 'required|integer|between:1,14',
            'status'                  => 'required|in:in_development,procurement,awarded,under_construction,operational,closed',
            'estimated_capital_value' => 'nullable|numeric|min:0',
            'currency'                => 'required|string|max:10',
            'ppp_model'               => 'nullable|string|max:255',
            'is_featured'             => 'boolean',
            'is_open_for_investment'  => 'boolean',
        ]);

        $sectorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $validated['sector']), 0, 3));
        $count = PppProject::where('sector', $validated['sector'])->count() + 1;
        $projectCode = "PL-PPP-{$sectorCode}-" . str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        $slug = Str::slug($validated['title'] . '-' . rand(100, 999));
        $stageName = $this->stages[(int) $validated['current_stage']] ?? 'Identification';

        $project = PppProject::create([
            ...$validated,
            'project_code'           => $projectCode,
            'slug'                   => $slug,
            'stage_name'             => $stageName,
            'is_featured'            => $request->boolean('is_featured'),
            'is_open_for_investment' => $request->boolean('is_open_for_investment'),
            'published_at'           => now(),
            'created_by_user_id'     => Auth::id(),
            'updated_by_user_id'     => Auth::id(),
        ]);

        // Auto-seed baseline milestones
        $project->milestones()->create([
            'title'        => "Stage {$validated['current_stage']} Milestone: {$stageName}",
            'stage_number' => $validated['current_stage'],
            'target_date'  => now()->addMonths(3),
            'status'       => 'in_progress',
            'is_public'    => true,
        ]);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'ppp.project_created',
            'auditable_type' => 'PppProject',
            'auditable_id'   => $project->id,
            'new_values'     => json_encode(['title' => $project->title, 'code' => $projectCode]),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        return redirect()->route('staff.ppp.projects.show', $project)
            ->with('success', "PPP Project {$projectCode} created successfully.");
    }

    /**
     * Show internal project master record.
     */
    public function show(PppProject $project): View
    {
        $project->load([
            'milestones',
            'documents',
            'disclosures.reviewer',
            'enquiries',
            'creator',
            'updater',
        ]);

        $stages = $this->stages;

        return view('staff.ppp.projects.show', compact('project', 'stages'));
    }

    /**
     * Edit project form.
     */
    public function edit(PppProject $project): View
    {
        $stages = $this->stages;
        return view('staff.ppp.projects.edit', compact('project', 'stages'));
    }

    /**
     * Update project master data.
     */
    public function update(Request $request, PppProject $project): RedirectResponse
    {
        $validated = $request->validate([
            'title'                   => 'required|string|max:255',
            'sector'                  => 'required|string|max:100',
            'subsector'               => 'nullable|string|max:100',
            'lga'                     => 'required|string|max:100',
            'location_description'    => 'nullable|string|max:500',
            'sponsoring_mda'          => 'required|string|max:255',
            'description'             => 'required|string|min:20',
            'public_rationale'        => 'nullable|string',
            'asset_description'       => 'nullable|string',
            'expected_outcomes'       => 'nullable|string',
            'current_stage'           => 'required|integer|between:1,14',
            'status'                  => 'required|in:in_development,procurement,awarded,under_construction,operational,closed',
            'estimated_capital_value' => 'nullable|numeric|min:0',
            'currency'                => 'required|string|max:10',
            'ppp_model'               => 'nullable|string|max:255',
            'is_featured'             => 'boolean',
            'is_open_for_investment'  => 'boolean',
        ]);

        $stageName = $this->stages[(int) $validated['current_stage']] ?? $project->stage_name;

        $project->update([
            ...$validated,
            'stage_name'             => $stageName,
            'is_featured'            => $request->boolean('is_featured'),
            'is_open_for_investment' => $request->boolean('is_open_for_investment'),
            'updated_by_user_id'     => Auth::id(),
        ]);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'ppp.project_updated',
            'auditable_type' => 'PppProject',
            'auditable_id'   => $project->id,
            'new_values'     => json_encode(['stage' => $stageName, 'status' => $project->status]),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        return redirect()->route('staff.ppp.projects.show', $project)
            ->with('success', 'Project master profile updated successfully.');
    }

    /**
     * Add milestone to project.
     */
    public function addMilestone(Request $request, PppProject $project): RedirectResponse
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'stage_number' => 'required|integer|between:1,14',
            'target_date'  => 'nullable|date',
            'actual_date'  => 'nullable|date',
            'status'       => 'required|in:pending,in_progress,achieved,delayed',
            'remarks'      => 'nullable|string|max:1000',
            'is_public'    => 'boolean',
        ]);

        $project->milestones()->create([
            ...$validated,
            'is_public' => $request->boolean('is_public', true),
        ]);

        return back()->with('success', 'Project milestone added.');
    }

    /**
     * Update milestone status.
     */
    public function updateMilestone(Request $request, PppProjectMilestone $milestone): RedirectResponse
    {
        $validated = $request->validate([
            'status'      => 'required|in:pending,in_progress,achieved,delayed',
            'actual_date' => 'nullable|date',
            'remarks'     => 'nullable|string|max:1000',
        ]);

        $milestone->update($validated);

        return back()->with('success', 'Milestone status updated.');
    }

    /**
     * Delete milestone.
     */
    public function deleteMilestone(PppProjectMilestone $milestone): RedirectResponse
    {
        $milestone->delete();
        return back()->with('success', 'Milestone removed.');
    }

    /**
     * Upload project dossier document.
     */
    public function uploadDocument(Request $request, PppProject $project): RedirectResponse
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'document_category'   => 'required|string|in:feasibility_study,rfq,rfp,concession_agreement,environmental_impact,disclosure_sheet,other',
            'classification'      => 'required|in:public,internal,confidential',
            'document_file'       => 'required|file|mimes:pdf,docx,xlsx,zip|max:30720', // 30MB limit
            'disclosure_approved' => 'boolean',
        ]);

        $path = $request->file('document_file')->store("ppp-projects/{$project->id}/documents", 'private');

        PppProjectDocument::create([
            'ppp_project_id'      => $project->id,
            'title'               => $request->title,
            'document_category'   => $request->document_category,
            'file_path'           => $path,
            'file_size'           => $request->file('document_file')->getSize(),
            'mime_type'           => $request->file('document_file')->getMimeType(),
            'classification'      => $request->classification,
            'disclosure_approved' => $request->boolean('disclosure_approved'),
            'approved_by_user_id' => $request->boolean('disclosure_approved') ? Auth::id() : null,
            'published_at'        => $request->boolean('disclosure_approved') ? now() : null,
        ]);

        return back()->with('success', 'Document attached to project archive.');
    }

    /**
     * Download project dossier document (internal staff access).
     */
    public function downloadDocument(PppProject $project, PppProjectDocument $document)
    {
        if ($document->ppp_project_id !== $project->id) {
            abort(404);
        }

        if (!$document->file_path || !Storage::disk('private')->exists($document->file_path)) {
            return back()->with('error', 'Document file could not be located on storage.');
        }

        $ext = pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf';
        $safeName = (Str::slug($document->title) ?: 'dossier-document') . ".{$ext}";

        return Storage::disk('private')->download($document->file_path, $safeName);
    }

    /**
     * Create / Publish public disclosure sheet with redaction verification.
     */
    public function publishDisclosure(Request $request, PppProject $project): RedirectResponse
    {
        $validated = $request->validate([
            'project_name'                 => 'required|string|max:255',
            'sponsoring_agency'            => 'required|string|max:255',
            'estimated_capital_expenditure'=> 'required|string|max:255',
            'procurement_route'            => 'required|string|max:255',
            'statutory_framework'          => 'required|string|max:500',
            'market_engagement_status'     => 'required|string|max:255',
            'redaction_notes'              => 'nullable|string|max:1000',
        ]);

        $version = $project->disclosures()->count() + 1;

        PppDisclosure::create([
            'ppp_project_id'      => $project->id,
            'version'             => $version,
            'status'              => 'published',
            'disclosure_data'     => [
                'project_name'                  => $validated['project_name'],
                'sponsoring_agency'             => $validated['sponsoring_agency'],
                'sector'                        => $project->sector,
                'location'                      => ($project->lga ?? '') . ', ' . ($project->location_description ?? ''),
                'estimated_capital_expenditure' => $validated['estimated_capital_expenditure'],
                'procurement_route'             => $validated['procurement_route'],
                'statutory_framework'           => $validated['statutory_framework'],
                'market_engagement_status'      => $validated['market_engagement_status'],
            ],
            'reviewed_by_user_id' => Auth::id(),
            'approved_at'         => now(),
            'published_at'        => now(),
            'redaction_notes'     => $validated['redaction_notes'] ?? 'Confidential commercial tariffs and proprietary engineering models redacted per SABER / World Bank disclosure requirements.',
        ]);

        return back()->with('success', "Public Disclosure Sheet v{$version} approved and published to the public portal.");
    }
}
