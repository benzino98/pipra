<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\FeeVersion;
use Illuminate\View\View;

class ServicePublicController extends Controller
{
    public function index(): View
    {
        $categories = ServiceCategory::where('is_active', true)
            ->with(['services' => function ($q) {
                $q->where('is_active', true)->with(['requirements', 'currentFeeVersion.items']);
            }])
            ->orderBy('sort_order')
            ->get();

        return view('public.services.index', compact('categories'));
    }

    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'requirements', 'currentFeeVersion.items', 'activeFormSchema'])
            ->firstOrFail();

        return view('public.services.show', compact('service'));
    }

    public function fees(): View
    {
        $feeVersions = FeeVersion::where('status', 'approved')
            ->with(['service.category', 'items'])
            ->orderBy('service_id')
            ->get();

        return view('public.services.fees', compact('feeVersions'));
    }
}
