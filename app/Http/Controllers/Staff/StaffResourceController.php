<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ResourceDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StaffResourceController extends Controller
{
    public const CATEGORIES = [
        'laws_acts'       => 'Enabling Laws & Acts',
        'ppp_policies'    => 'PPP Policies & Disclosures',
        'pff_framework'   => 'Project Facilitation Fund (PFF)',
        'guidelines'      => 'SLA & Citizen Charters',
        'forms_templates' => 'Forms & Templates',
        'reports'         => 'Official Reports & Gazette Notices',
    ];

    protected function authorizeCmsManager(): void
    {
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('cms.manage') && !$user->hasRole(['system_admin', 'content_editor']))) {
            abort(403, 'Unauthorized. Only System Administrators or Content Editors may manage downloadable resources.');
        }
    }

    /**
     * List all downloadable resources for management.
     */
    public function index(Request $request): View
    {
        $this->authorizeCmsManager();

        $query = ResourceDocument::with('uploader')->latest();

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('version', 'like', "%{$search}%");
            });
        }

        $resources = $query->paginate(15)->withQueryString();
        $categories = self::CATEGORIES;

        return view('staff.resources.index', compact('resources', 'categories'));
    }

    /**
     * Show upload form for a new downloadable resource.
     */
    public function create(): View
    {
        $this->authorizeCmsManager();

        $categories = self::CATEGORIES;

        return view('staff.resources.create', compact('categories'));
    }

    /**
     * Store a newly uploaded downloadable resource.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeCmsManager();

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|in:' . implode(',', array_keys(self::CATEGORIES)),
            'description'    => 'nullable|string|max:2000',
            'version'        => 'required|string|max:50',
            'effective_date' => 'nullable|date',
            'is_active'      => 'boolean',
            'document_file'  => 'required|file|mimes:pdf,doc,docx,xls,xlsx,csv,zip|max:25600',
        ]);

        $slug = $this->generateUniqueSlug($validated['title']);
        $file = $request->file('document_file');
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'pdf');
        $filename = "{$slug}-" . time() . ".{$extension}";
        $path = $file->storeAs("resources/{$validated['category']}", $filename, 'public');

        $resource = ResourceDocument::create([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'category'       => $validated['category'],
            'description'    => $validated['description'] ?? null,
            'file_path'      => $path,
            'file_size'      => $file->getSize(),
            'file_extension' => $extension,
            'version'        => $validated['version'],
            'effective_date' => $validated['effective_date'] ?? null,
            'is_active'      => $request->boolean('is_active', true),
            'download_count' => 0,
            'uploaded_by'    => Auth::id(),
        ]);

        $this->logAudit('resource.created', $resource, null, [
            'title' => $resource->title,
            'category' => $resource->category,
            'file_path' => $resource->file_path,
        ]);

        return redirect()->route('staff.resources.index')
            ->with('success', "Resource '{$resource->title}' uploaded and saved to the library.");
    }

    /**
     * Show edit / file replacement form for an existing resource.
     */
    public function edit(ResourceDocument $resource): View
    {
        $this->authorizeCmsManager();

        $categories = self::CATEGORIES;
        $fileExists = Storage::disk('public')->exists($resource->file_path);

        return view('staff.resources.edit', compact('resource', 'categories', 'fileExists'));
    }

    /**
     * Update resource metadata and optionally replace the attached file.
     */
    public function update(Request $request, ResourceDocument $resource): RedirectResponse
    {
        $this->authorizeCmsManager();

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'required|string|in:' . implode(',', array_keys(self::CATEGORIES)),
            'description'    => 'nullable|string|max:2000',
            'version'        => 'required|string|max:50',
            'effective_date' => 'nullable|date',
            'is_active'      => 'boolean',
            'document_file'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,csv,zip|max:25600',
        ]);

        $oldValues = [
            'title' => $resource->title,
            'category' => $resource->category,
            'version' => $resource->version,
            'is_active' => $resource->is_active,
            'file_path' => $resource->file_path,
        ];

        $updateData = [
            'title'          => $validated['title'],
            'category'       => $validated['category'],
            'description'    => $validated['description'] ?? null,
            'version'        => $validated['version'],
            'effective_date' => $validated['effective_date'] ?? null,
            'is_active'      => $request->boolean('is_active'),
        ];

        if ($request->hasFile('document_file')) {
            if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
                Storage::disk('public')->delete($resource->file_path);
            }

            $file = $request->file('document_file');
            $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'pdf');
            $filename = "{$resource->slug}-" . time() . ".{$extension}";
            $path = $file->storeAs("resources/{$validated['category']}", $filename, 'public');

            $updateData['file_path'] = $path;
            $updateData['file_size'] = $file->getSize();
            $updateData['file_extension'] = $extension;
            $updateData['uploaded_by'] = Auth::id();
        }

        $resource->update($updateData);

        $this->logAudit('resource.updated', $resource, $oldValues, [
            'title' => $resource->title,
            'category' => $resource->category,
            'version' => $resource->version,
            'is_active' => $resource->is_active,
            'file_path' => $resource->file_path,
        ]);

        return redirect()->route('staff.resources.index')
            ->with('success', "Resource '{$resource->title}' updated successfully.");
    }

    /**
     * Toggle active/published visibility on public portal.
     */
    public function toggle(ResourceDocument $resource): RedirectResponse
    {
        $this->authorizeCmsManager();

        $oldActive = $resource->is_active;
        $resource->update(['is_active' => !$oldActive]);

        $this->logAudit('resource.toggled', $resource, ['is_active' => $oldActive], ['is_active' => $resource->is_active]);

        $stateLabel = $resource->is_active ? 'published to public library' : 'unpublished from public library';

        return back()->with('success', "Resource '{$resource->title}' {$stateLabel}.");
    }

    /**
     * Delete resource record and physical file.
     */
    public function destroy(ResourceDocument $resource): RedirectResponse
    {
        $this->authorizeCmsManager();

        $title = $resource->title;
        $snapshot = ['title' => $title, 'file_path' => $resource->file_path];

        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $this->logAudit('resource.deleted', $resource, $snapshot, null);
        $resource->delete();

        return redirect()->route('staff.resources.index')
            ->with('success', "Resource '{$title}' deleted.");
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'resource-document';
        $slug = $baseSlug;
        $counter = 2;

        while (ResourceDocument::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function logAudit(string $action, ResourceDocument $resource, ?array $oldValues, ?array $newValues): void
    {
        AuditLog::create([
            'user_id'        => Auth::id(),
            'user_email'     => Auth::user()?->email,
            'action'         => $action,
            'auditable_type' => 'ResourceDocument',
            'auditable_id'   => $resource->id,
            'old_values'     => $oldValues ? json_encode($oldValues) : null,
            'new_values'     => $newValues ? json_encode($newValues) : null,
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);
    }
}
