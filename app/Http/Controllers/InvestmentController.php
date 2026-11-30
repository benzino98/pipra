<?php

namespace App\Http\Controllers;

use App\Models\PppProject;
use App\Models\InvestorEnquiry;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvestmentController extends Controller
{
    public function why(): View
    {
        return view('public.invest.why');
    }

    public function sectors(): View
    {
        $sectors = json_decode(SystemSetting::get('plateau_sectors', '[]'), true);
        return view('public.invest.sectors', compact('sectors'));
    }

    public function enquiry(Request $request): View
    {
        $selectedProjectId = $request->get('project_id');
        $selectedProject = $selectedProjectId ? PppProject::find($selectedProjectId) : null;
        $sectors = json_decode(SystemSetting::get('plateau_sectors', '[]'), true);

        return view('public.invest.enquiry', compact('selectedProject', 'sectors'));
    }

    public function submitEnquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organisation_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'country' => 'required|string|max:100',
            'sector_of_interest' => 'nullable|string|max:100',
            'ppp_project_id' => 'nullable|exists:ppp_projects,id',
            'enquiry_type' => 'required|string|in:general,ppp_pipeline,eoi,incentives,one_stop_center',
            'message' => 'required|string|min:20|max:3000',
        ]);

        $count = InvestorEnquiry::count() + 1;
        $refNumber = 'PIPRA-ENQ-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        InvestorEnquiry::create(array_merge($validated, [
            'reference_number' => $refNumber,
            'status' => 'new',
        ]));

        return redirect()->route('invest.enquiry')->with('success', "Your investor enquiry has been registered with reference {$refNumber}. Our One-Stop Investment Centre will contact you within 2 working days.");
    }
}
