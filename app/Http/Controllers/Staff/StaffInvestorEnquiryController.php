<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\InvestorEnquiry;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class StaffInvestorEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = InvestorEnquiry::with(['project', 'assignedOfficer'])
            ->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($enquiryType = $request->get('enquiry_type')) {
            $query->where('enquiry_type', $enquiryType);
        }

        if ($sector = $request->get('sector')) {
            $query->where('sector_of_interest', $sector);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('organisation_name', 'LIKE', "%{$search}%")
                  ->orWhere('contact_person', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('reference_number', 'LIKE', "%{$search}%");
            });
        }

        $enquiries = $query->paginate(15)->withQueryString();
        $staffUsers = User::where('is_staff', true)->get();

        return view('staff.ppp.enquiries.index', compact('enquiries', 'staffUsers'));
    }

    public function show(InvestorEnquiry $enquiry): View
    {
        $enquiry->load(['project.milestones', 'assignedOfficer']);
        $staffUsers = User::where('is_staff', true)->get();

        return view('staff.ppp.enquiries.show', compact('enquiry', 'staffUsers'));
    }

    public function assign(Request $request, InvestorEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_to_user_id' => 'required|exists:users,id',
            'internal_notes'      => 'nullable|string|max:1000',
        ]);

        $enquiry->update([
            'assigned_to_user_id' => $validated['assigned_to_user_id'],
            'internal_notes'      => $validated['internal_notes'] ?? $enquiry->internal_notes,
            'status'              => 'assigned',
        ]);

        return back()->with('success', 'Investor enquiry assigned.');
    }

    public function reply(Request $request, InvestorEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'reply_message'  => 'required|string|min:10|max:3000',
            'internal_notes' => 'nullable|string|max:1000',
        ]);

        $enquiry->update([
            'status'         => 'replied',
            'replied_at'     => now(),
            'internal_notes' => ($enquiry->internal_notes ? $enquiry->internal_notes . "\n---\n" : '') . "Official Reply Logged: " . $validated['reply_message'],
        ]);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'investor_enquiry.replied',
            'auditable_type' => 'InvestorEnquiry',
            'auditable_id'   => $enquiry->id,
            'new_values'     => json_encode(['ref' => $enquiry->reference_number, 'to' => $enquiry->email]),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        return back()->with('success', "Response logged for {$enquiry->organisation_name}. Status marked as Replied.");
    }

    public function close(InvestorEnquiry $enquiry): RedirectResponse
    {
        $enquiry->update(['status' => 'closed']);
        return back()->with('info', "Enquiry {$enquiry->reference_number} closed.");
    }
}
