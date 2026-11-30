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
use Illuminate\Support\Str;

class OrganisationController extends Controller
{
    // ─── Show create form ───────────────────────────────────────────────────────

    public function create(): View
    {
        $user   = Auth::user();
        $hasOrg = $user->organisations()->exists();
        return view('portal.org.create', compact('hasOrg'));
    }

    // ─── Store new organisation ─────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'trading_name'     => 'nullable|string|max:255',
            'rc_number'        => 'required|string|max:50|unique:organisations,rc_number',
            'tin'              => 'nullable|string|max:50',
            'org_type'         => 'required|in:telecom,power,construction,logistics,general',
            'phone'            => 'required|string|max:50',
            'email'            => 'required|email|max:255|unique:organisations,email',
            'registered_address' => 'required|string|max:500',
            'state'            => 'required|string|max:100',
        ]);

        $user = Auth::user();

        $org = Organisation::create([
            'name'               => $validated['name'],
            'slug'               => Str::slug($validated['name'] . '-' . Str::random(6)),
            'rc_number'          => $validated['rc_number'],
            'tin'                => $validated['tin'] ?? null,
            'org_type'           => $validated['org_type'],
            'phone'              => $validated['phone'],
            'email'              => $validated['email'],
            'registered_address' => $validated['registered_address'],
            'state'              => $validated['state'],
            'status'             => 'active',
            'is_verified'        => false,
        ]);

        $org->users()->attach($user->id, [
            'role'               => 'owner',
            'is_primary_contact' => true,
        ]);

        AuditLog::create([
            'user_id'        => $user->id,
            'action'         => 'organisation.created',
            'auditable_type' => 'Organisation',
            'auditable_id'   => $org->id,
            'new_values'     => json_encode(['name' => $org->name, 'rc_number' => $org->rc_number]),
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
            'name'               => 'required|string|max:255',
            'trading_name'       => 'nullable|string|max:255',
            'tin'                => 'nullable|string|max:50',
            'org_type'           => 'required|in:telecom,power,construction,logistics,general',
            'phone'              => 'required|string|max:50',
            'email'              => 'required|email|max:255|unique:organisations,email,' . $organisation->id,
            'registered_address' => 'required|string|max:500',
            'state'              => 'required|string|max:100',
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
            ->with('success', 'Organisation profile updated.');
    }

    // ─── Upload KYC document ────────────────────────────────────────────────────

    public function uploadKyc(Request $request, Organisation $organisation): RedirectResponse
    {
        $this->authoriseOrgAccess($organisation);

        $request->validate([
            'document_type' => 'required|string|in:cac_certificate,memorandum,tax_clearance,utility_bill,director_id,company_profile,other',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $originalName = $request->file('document_file')->getClientOriginalName();
        $path         = $request->file('document_file')->store("org-kyc/{$organisation->id}", 'private');

        OrganisationKycDocument::create([
            'organisation_id' => $organisation->id,
            'document_type'   => $request->document_type,
            'title'           => ucwords(str_replace('_', ' ', $request->document_type)),
            'file_path'       => $path,
            'original_name'   => $originalName,
            'mime_type'       => $request->file('document_file')->getMimeType(),
            'file_size'       => $request->file('document_file')->getSize(),
            'status'          => 'pending',
        ]);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'org.kyc.uploaded',
            'auditable_type' => 'Organisation',
            'auditable_id'   => $organisation->id,
            'new_values'     => json_encode(['document_type' => $request->document_type, 'file' => $originalName]),
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        return redirect()->route('portal.org.show', $organisation)
            ->with('success', 'KYC document uploaded for review.');
    }

    // ─── Download KYC document ──────────────────────────────────────────────────

    public function downloadKyc(Organisation $organisation, OrganisationKycDocument $document): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authoriseOrgAccess($organisation);
        abort_unless($document->organisation_id === $organisation->id, 403);
        return Storage::disk('private')->download($document->file_path, $document->original_name);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    private function authoriseOrgAccess(Organisation $organisation): void
    {
        $user     = Auth::user();
        $isMember = $user->organisations()->where('organisations.id', $organisation->id)->exists();
        abort_unless($isMember || $user->isStaff(), 403, 'You are not authorised to access this organisation.');
    }
}
