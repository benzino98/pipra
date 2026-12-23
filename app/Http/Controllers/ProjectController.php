<?php

namespace App\Http\Controllers;

use App\Models\PppProject;
use App\Models\PppProjectDocument;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = PppProject::query()->whereNotNull('published_at');

        if ($request->filled('sector')) {
            $query->where('sector', $request->sector);
        }

        if ($request->filled('stage')) {
            $query->where('current_stage', $request->stage);
        }

        if ($request->filled('investment_ready') && $request->investment_ready == '1') {
            $query->where('is_open_for_investment', true);
        }

        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('lga', 'like', "%{$term}%");
            });
        }

        $projects = $query->orderBy('is_featured', 'desc')
            ->orderBy('updated_at', 'desc')
            ->paginate(9)
            ->withQueryString();

        $sectors = json_decode(SystemSetting::get('plateau_sectors', '[]'), true);

        return view('public.projects.index', compact('projects', 'sectors'));
    }

    public function show(string $slug): View
    {
        $project = PppProject::where('slug', $slug)
            ->whereNotNull('published_at')
            ->with(['milestones', 'publicDocuments', 'currentDisclosure'])
            ->firstOrFail();

        return view('public.projects.show', compact('project'));
    }

    public function framework(): View
    {
        return view('public.projects.framework');
    }

    public function downloadDocument(string $slug, PppProjectDocument $document)
    {
        $project = PppProject::where('slug', $slug)
            ->whereNotNull('published_at')
            ->firstOrFail();

        if ($document->ppp_project_id !== $project->id || $document->classification !== 'public' || !$document->disclosure_approved) {
            abort(403, 'This project document is not approved for public disclosure.');
        }

        if (!$document->file_path || !Storage::disk('private')->exists($document->file_path)) {
            return redirect()->back()->with('error', 'The requested project document file is currently unavailable.');
        }

        $ext = pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf';
        $safeName = (Str::slug($document->title) ?: 'project-document') . ".{$ext}";

        return Storage::disk('private')->download($document->file_path, $safeName);
    }
}
