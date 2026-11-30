<?php

namespace App\Http\Controllers;

use App\Models\Grievance;
use App\Models\Application;
use App\Models\Permit;
use App\Models\ContentPage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function contact(): View
    {
        return view('public.contact');
    }

    public function grievance(): View
    {
        return view('public.grievance');
    }

    public function trackGrievance(Request $request): View
    {
        $ticketNumber = trim($request->get('ticket', ''));
        $ticket = null;

        if ($ticketNumber) {
            $ticket = Grievance::where('ticket_number', $ticketNumber)->first();
        }

        return view('public.grievance-track', compact('ticket', 'ticketNumber'));
    }

    public function submitGrievance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'complainant_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'organisation_name' => 'nullable|string|max:255',
            'related_application_ref' => 'nullable|string|max:100',
            'category' => 'required|string|in:service_delay,fee_dispute,officer_conduct,right_of_way_encroachment,general',
            'description' => 'required|string|min:20|max:3000',
            'evidence_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('evidence_file')) {
            $filePath = $request->file('evidence_file')->store('grievances', 'public');
        }

        $ticketCount = Grievance::count() + 1;
        $ticketNumber = 'PIPRA-GRM-' . date('Y') . '-' . str_pad($ticketCount, 4, '0', STR_PAD_LEFT);

        Grievance::create([
            'ticket_number'           => $ticketNumber,
            'complainant_name'        => $validated['complainant_name'],
            'email'                   => $validated['email'],
            'phone'                   => $validated['phone'] ?? null,
            'organisation_name'       => $validated['organisation_name'] ?? null,
            'related_application_ref' => $validated['related_application_ref'] ?? null,
            'category'                => $validated['category'],
            'description'             => $validated['description'],
            'evidence_file_path'      => $filePath,
            'status'                  => 'submitted',
        ]);

        return redirect()->route('grievance')->with('success', "Your grievance ticket {$ticketNumber} has been logged under our Grievance Redress Mechanism (GRM). An investigation officer will follow up with you.");
    }

    public function track(Request $request): View
    {
        $reference = trim($request->get('ref', ''));
        $application = null;

        if ($reference) {
            $application = Application::where('reference_number', $reference)
                ->orWhere('tracking_code', $reference)
                ->with(['service', 'statusHistories' => function($q) {
                    $q->where('is_public_to_applicant', true)->latest();
                }])
                ->first();
        }

        return view('public.track', compact('application', 'reference'));
    }

    public function verifyPermit(Request $request): View
    {
        $code = trim($request->get('code', ''));
        $permit = null;

        if ($code) {
            $permit = Permit::where('permit_number', $code)
                ->orWhere('verification_token', $code)
                ->with(['organisation', 'service'])
                ->first();
        }

        return view('public.verify-permit', compact('permit', 'code'));
    }

    public function mandate(): View
    {
        $page = ContentPage::where('slug', 'about-mandate')->first();
        return view('public.about.mandate', compact('page'));
    }

    public function leadership(): View
    {
        return view('public.about.leadership');
    }

    public function privacy(): View
    {
        return view('public.legal.privacy');
    }

    public function terms(): View
    {
        return view('public.legal.terms');
    }

    public function accessibility(): View
    {
        return view('public.legal.accessibility');
    }
}
