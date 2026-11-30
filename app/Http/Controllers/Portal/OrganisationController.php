<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Organisation;
use App\Models\OrganisationKycDocument;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrganisationController extends Controller
{
    // ─── Show create form ───────────────────────────────────────────────────────

    public function create(): View
    {
        $user    = Auth::user();
        $hasOrg  = $user->organisations()->exists();
        return view('portal.org.create', compact('hasOrg'));
    }

    // ─── Store new organisation ─────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'legal_name'          => 'required|string|max:255',
            'trading_name'        => 'nullable|string|max:255',
            'cac_number'          => 'required|string|max:50|unique:organisations,cac_number',
            'tax_id'              => 'nullable|string|max:50',
            'organisation_type'   => 'required|in:private_limited,public_limited,government_agency,ngo,partnership,sole_proprietorship',
            'sector'              => 'required|string|max:100',
            'phone'               => 'required|string|max:50',
            'email'               => 'required|email|max:255',
            'address_line1'       => 'required|string|max:255',
            'city'                => 'required|string|max:100',
            'state'               => 'required|string|max:100',
        ]);

        $user = Auth::user();

        $org = Organisation::create([
            ...$validated,
            'slug'        => \Illuminate\Support\Str::slug($validated['legal_name'] . '-' . $validated['cac_number']),
            'kyc_status'  => 'pending',
            'is_active'   => true,
        ]);

        // Attach the creating user as owner
        $org->users()->attach($user->id, [
            'role'               => 'owner',
            'is_primary_contact' => true,
        ]);

        AuditLog::create([
            'user_id'        => $user->id,
            'action'         => 'organisation.created',
            'auditable_type' => 'Organisation',
            'auditable_id'   => $org->id,
            'new_values'     => json_encode($validated),
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        return redirect()->route('portal.org.show', $org)
            ->with('success', 'Organisation profile created. Please upload your KYC documents to begin submitting applications.');
    }

    // ─── Show organisation profile ──────────────────────────────────────────────

    public function show(Organisation $organisation): View
    {
        $this->authoriseOrgAccess($organisation);

        $organisation->load(['users', 'kycDocuments']);
        $kycDocuments = $organisation->kycDocuments()->latest()->get();

        return view('portal.org.show', compact('organisation', 'kycDocuments'));
    }

    // ─── Edit form ──────────────────────────────────────────────────────────────

    public function edit(Organisation $organisation): View
    {
        $this->authoriseOrgAccess($organisation);
        return view('portal.org.edit', compact('organisation'));
    }

    // ─── Update ─────────────────────────────────────────────────────────────────

    public function update(Request $request, Organisation $organisation): RedirectResponse
    {
        $this->authoriseOrgAccess($organisation);

        $validated = $request->validate([
            'legal_name'        => 'required|string|max:255',
            'trading_name'      => 'nullable|string|max:255',
            'tax_id'            => 'nullable|string|max:50',
            'organisation_type' => 'required|in:private_limited,public_limited,government_agency,ngo,partnership,sole_proprietorship',
            'sector'            => 'required|string|max:100',
            'phone'             => 'required|string|max:50',
            'email'             => 'required|email|max:255',
            'address_line1'     => 'required|string|max:255',
            'city'              => 'required|string|max:100',
            'state'             => 'required|string|max:100',
        ]);

        $organisation->update($validated);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'organisation.updated',
            'auditable_type' => 'Organisation',
            'auditable_id'   => $organisation->id,
            'new_values'     => json_encode($validated),
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        return redirect()->route('portal.org.show', $organisation)
            ->with('success', 'Organisation profile updated successfully.');
    }

    // ─── Upload KYC document ────────────────────────────────────────────────────

    public function uploadKyc(Request $request, Organisation $organisation): RedirectResponse
    {
        $this->authoriseOrgAccess($organisation);

        $request->validate([
            'document_type' => 'required|string|in:cac_certificate,memorandum,tax_clearance,utility_bill,director_id,company_profile,other',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'notes'         => 'nullable|string|max:500',
        ]);

        $path = $request->file('document_file')->store(
            "org-kyc/{$organisation->id}",
            'private'
        );

        OrganisationKycDocument::create([
            'organisation_id' => $organisation->id,
            'document_type'   => $request->document_type,
            'file_path'       => $path,
            'file_name'       => $request->file('document_file')->getClientOriginalName(),
            'mime_type'       => $request->file('document_file')->getMimeType(),
            'file_size'       => $request->file('document_file')->getSize(),
            'notes'           => $request->notes,
            'uploaded_by'     => Auth::id(),
            'status'          => 'pending_review',
        ]);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'org.kyc.uploaded',
            'auditable_type' => 'Organisation',
            'auditable_id'   => $organisation->id,
            'new_values'     => json_encode(['document_type' => $request->document_type, 'file_name' => $request->file('document_file')->getClientOriginalName()]),
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        return redirect()->route('portal.org.show', $organisation)
            ->with('success', 'KYC document uploaded for review.');
    }

    // ─── Download KYC document (signed temp URL) ────────────────────────────────

    public function downloadKyc(Organisation $organisation, OrganisationKycDocument $document): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authoriseOrgAccess($organisation);

        abort_unless($document->organisation_id === $organisation->id, 403);

        return Storage::disk('private')->download($document->file_path, $document->file_name);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    private function authoriseOrgAccess(Organisation $organisation): void
    {
        $user = Auth::user();
        $isMember = $user->organisations()->where('organisations.id', $organisation->id)->exists();
        abort_unless($isMember || $user->isStaff(), 403, 'You are not authorised to access this organisation.');
    }
}
