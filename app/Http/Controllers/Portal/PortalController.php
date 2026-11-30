<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Permit;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class PortalController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();
        $org  = $user->primaryOrganisation();

        // Core metrics
        $activeApplications = $org
            ? Application::where('organisation_id', $org->id)
                ->whereNotIn('status', ['permit_issued', 'rejected', 'withdrawn'])
                ->with('service')
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $recentApplications = $org
            ? Application::where('organisation_id', $org->id)
                ->with('service')
                ->latest()
                ->take(10)
                ->get()
            : collect();

        $issuedPermits = $org
            ? Permit::whereHas('application', fn($q) => $q->where('organisation_id', $org->id))
                ->where('status', 'active')
                ->with('service')
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $pendingDeficiencies = $org
            ? Application::where('organisation_id', $org->id)
                ->where('status', 'deficiency_issued')
                ->count()
            : 0;

        $stats = [
            'total_applications'    => $org ? Application::where('organisation_id', $org->id)->count() : 0,
            'active_applications'   => $activeApplications->count(),
            'active_permits'        => $issuedPermits->count(),
            'pending_deficiencies'  => $pendingDeficiencies,
        ];

        return view('portal.dashboard', compact(
            'user', 'org', 'stats', 'activeApplications',
            'recentApplications', 'issuedPermits', 'pendingDeficiencies'
        ));
    }
}
