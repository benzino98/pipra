<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Permit;
use App\Services\RegulatoryWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffPermitController extends Controller
{
    public function __construct(
        protected RegulatoryWorkflowService $workflowService
    ) {}

    public function index(Request $request): View
    {
        $query = Permit::with(['organisation', 'service.category', 'issuer'])
            ->latest('issue_date');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('permit_number', 'LIKE', "%{$search}%")
                  ->orWhere('verification_token', 'LIKE', "%{$search}%")
                  ->orWhereHas('organisation', function ($oq) use ($search) {
                      $oq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('rc_number', 'LIKE', "%{$search}%");
                  });
            });
        }

        $permits = $query->paginate(15)->withQueryString();

        return view('staff.permits.index', compact('permits'));
    }

    public function show(Permit $permit): View
    {
        $permit->load([
            'application.documents',
            'application.inspections',
            'organisation.users',
            'service.category',
            'issuer',
        ]);

        return view('staff.permits.show', compact('permit'));
    }

    public function downloadPdf(Permit $permit): StreamedResponse
    {
        if (!$permit->permit_pdf_path || !Storage::disk('private')->exists($permit->permit_pdf_path)) {
            $this->workflowService->generatePermitPdf($permit);
            $permit->refresh();
        }

        $fileName = str_replace(['/', '\\'], '-', $permit->permit_number) . '.pdf';
        return Storage::disk('private')->download($permit->permit_pdf_path, $fileName);
    }

    public function suspend(Request $request, Permit $permit): RedirectResponse
    {
        $validated = $request->validate([
            'suspension_reason' => 'required|string|min:10|max:1000',
        ]);

        $permit->update([
            'status'            => 'suspended',
            'suspension_reason' => $validated['suspension_reason'],
        ]);

        return back()->with('warning', "Permit {$permit->permit_number} has been suspended.");
    }

    public function reinstate(Permit $permit): RedirectResponse
    {
        $permit->update([
            'status'            => 'active',
            'suspension_reason' => null,
        ]);

        return back()->with('success', "Permit {$permit->permit_number} has been reinstated to active status.");
    }
}
