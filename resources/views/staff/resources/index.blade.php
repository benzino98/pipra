@extends('layouts.staff')

@section('title', 'Resource & Document Library Manager')
@section('page_title', 'Public Resource & Document Library')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Resource &amp; Document Library Manager</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Upload and manage public laws, PPP policies, PFF manuals, SLA guidelines, and downloadable templates.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('resources.index') }}" target="_blank"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-bold px-3.5 py-2.5 rounded-lg transition shadow-xs">
                🌐 View Public Library
            </a>
            <a href="{{ route('staff.resources.create') }}"
               class="inline-flex items-center gap-1.5 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition shadow-xs">
                ＋ Upload New Resource
            </a>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('staff.resources.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Title / Description</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. PIPRA Law, SLA, PFF"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Category</label>
                <select name="category" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Visibility</label>
                <select name="status" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Published (Active)</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Hidden (Draft/Unpublished)</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2 px-3 rounded-lg transition shadow-xs">
                    Filter
                </button>
                <a href="{{ route('staff.resources.index') }}" class="text-xs text-slate-500 hover:text-slate-800 py-2 px-2">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Resources Table --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Document Title</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Version / Date</th>
                        <th class="py-3 px-4">File Status</th>
                        <th class="py-3 px-4">Downloads</th>
                        <th class="py-3 px-4">Visibility</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($resources as $resource)
                        @php
                            $hasFile = $resource->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($resource->file_path);
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 max-w-xs">
                                <span class="font-bold text-slate-900 block">{{ $resource->title }}</span>
                                <span class="text-[11px] text-slate-500 block truncate">{{ $resource->description }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $categories[$resource->category] ?? ucwords(str_replace('_', ' ', $resource->category)) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-slate-800 block">v{{ $resource->version }}</span>
                                <span class="text-[11px] text-slate-500">{{ $resource->effective_date?->format('d M Y') ?? '—' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($hasFile)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded">
                                        ✓ {{ strtoupper($resource->file_extension) }} ({{ round($resource->file_size / 1024, 1) }} KB)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-800 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded">
                                        ⚠ File Missing (Upload PDF)
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-700">
                                {{ number_format($resource->download_count) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <form method="POST" action="{{ route('staff.resources.toggle', $resource) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="text-[10px] font-bold px-2.5 py-1 rounded-full transition
                                            {{ $resource->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        {{ $resource->is_active ? '● Published' : '○ Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                @if($hasFile && $resource->is_active)
                                    <a href="{{ route('resources.download', $resource->id) }}"
                                       class="font-bold text-slate-600 hover:text-slate-900">Download</a>
                                @endif
                                <a href="{{ route('staff.resources.edit', $resource) }}"
                                   class="font-bold text-pipra-800 hover:underline">Edit / Replace File</a>
                                <form method="POST" action="{{ route('staff.resources.destroy', $resource) }}"
                                      onsubmit="return confirm('Delete this resource document and its file permanently?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-bold text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No downloadable resources found. Click "Upload New Resource" to publish one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($resources->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $resources->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
