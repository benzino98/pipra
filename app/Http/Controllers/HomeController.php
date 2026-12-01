<?php

namespace App\Http\Controllers;

use App\Models\PppProject;
use App\Models\Service;
use App\Models\NewsPost;
use App\Models\ResourceDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function applyStart(): RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('portal.applications.select_service');
        }

        return redirect()->route('login')->with('info', 'Please sign in or register your corporate organisation to begin an application.');
    }

    public function index(): View
    {
        $featuredProjects = PppProject::where('is_featured', true)
            ->whereNotNull('published_at')
            ->take(3)
            ->get();

        $services = Service::where('is_active', true)
            ->with(['category', 'currentFeeVersion.items'])
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $latestNews = NewsPost::where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();

        $featuredPolicies = ResourceDocument::where('is_active', true)
            ->take(4)
            ->get();

        return view('public.home', compact('featuredProjects', 'services', 'latestNews', 'featuredPolicies'));
    }
}
