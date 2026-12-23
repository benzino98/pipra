<?php

namespace App\Http\Controllers;

use App\Models\ResourceDocument;
use App\Models\NewsPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request): View
    {
        $query = ResourceDocument::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(function($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $resources = $query->orderBy('effective_date', 'desc')->paginate(12)->withQueryString();

        return view('public.resources.index', compact('resources'));
    }

    public function show(string $slug): View
    {
        $resource = ResourceDocument::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.resources.show', compact('resource'));
    }

    public function download(int $id)
    {
        $resource = ResourceDocument::where('is_active', true)->findOrFail($id);

        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            $resource->increment('download_count');
            $safeName = (Str::slug($resource->title) ?: 'pipra-document') . '.' . ($resource->file_extension ?: 'pdf');
            return Storage::disk('public')->download($resource->file_path, $safeName);
        }

        return redirect()->back()->with('error', 'The requested official document file is currently being digitized by the records office.');
    }

    public function newsIndex(): View
    {
        $posts = NewsPost::where('status', 'published')
            ->orderBy('is_featured', 'desc')
            ->latest('published_at')
            ->paginate(10);

        return view('public.news.index', compact('posts'));
    }

    public function newsShow(string $slug): View
    {
        $post = NewsPost::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $related = NewsPost::where('id', '!=', $post->id)
            ->where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', compact('post', 'related'));
    }
}
