<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Grievance;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class StaffGrmController extends Controller
{
    /**
     * Grievance tickets queue.
     */
    public function index(Request $request): View
    {
        $query = Grievance::with('assignedOfficer')->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'LIKE', "%{$search}%")
                  ->orWhere('complainant_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('organisation_name', 'LIKE', "%{$search}%")
                  ->orWhere('related_application_ref', 'LIKE', "%{$search}%");
            });
        }

        $tickets = $query->paginate(15)->withQueryString();
        $staffUsers = User::where('is_staff', true)->get();

        return view('staff.grm.index', compact('tickets', 'staffUsers'));
    }

    /**
     * View grievance ticket detail.
     */
    public function show(Grievance $grievance): View
    {
        $grievance->load('assignedOfficer');
        $staffUsers = User::where('is_staff', true)->get();

        return view('staff.grm.show', compact('grievance', 'staffUsers'));
    }

    /**
     * Assign grievance to investigation officer.
     */
    public function assign(Request $request, Grievance $grievance): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_officer_id' => 'required|exists:users,id',
            'internal_notes'      => 'nullable|string|max:1000',
        ]);

        $grievance->update([
            'assigned_officer_id' => $validated['assigned_officer_id'],
            'status'              => 'assigned',
        ]);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'grm.ticket_assigned',
            'auditable_type' => 'Grievance',
            'auditable_id'   => $grievance->id,
            'new_values'     => json_encode(['assigned_to' => $validated['assigned_officer_id']]),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        return back()->with('success', "Ticket {$grievance->ticket_number} assigned successfully.");
    }

    /**
     * Record formal response / resolution notes.
     */
    public function respond(Request $request, Grievance $grievance): RedirectResponse
    {
        $validated = $request->validate([
            'resolution_notes' => 'required|string|min:15|max:3000',
        ]);

        $grievance->update([
            'resolution_notes' => $validated['resolution_notes'],
            'status'           => 'resolved',
            'resolved_at'      => now(),
        ]);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'grm.ticket_resolved',
            'auditable_type' => 'Grievance',
            'auditable_id'   => $grievance->id,
            'new_values'     => json_encode(['ticket' => $grievance->ticket_number, 'status' => 'resolved']),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        return back()->with('success', "Resolution recorded for ticket {$grievance->ticket_number}. Status updated to Resolved.");
    }

    /**
     * Close grievance ticket.
     */
    public function close(Grievance $grievance): RedirectResponse
    {
        $grievance->update(['status' => 'closed']);

        AuditLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'grm.ticket_closed',
            'auditable_type' => 'Grievance',
            'auditable_id'   => $grievance->id,
            'new_values'     => json_encode(['ticket' => $grievance->ticket_number, 'status' => 'closed']),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        return back()->with('success', "Ticket {$grievance->ticket_number} marked as Closed.");
    }
}
