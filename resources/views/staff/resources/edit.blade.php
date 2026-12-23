@extends('layouts.staff')

@section('title', 'Edit Resource — ' . $resource->title)
@section('page_title', 'Edit / Replace Public Resource')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('staff.resources.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium">
            ← Back to Resource Library Manager
        </a>
        <span class="text-xs font-mono text-slate-400">Slug: {{ $resource->slug }}</span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 bg-slate-900 text-white flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold">Edit Resource &amp; File Attachment</h1>
                <p class="text-xs text-slate-300 mt-0.5">{{ $resource->title }}</p>
            </div>
            <span class="text-xs px-2.5 py-1 rounded font-mono font-bold {{ $fileExists ? 'bg-emerald-700 text-white' : 'bg-amber-600 text-white' }}">
                {{ $fileExists ? 'File Present' : 'File Missing' }}
            </span>
        </div>

        <form method="POST" action="{{ route('staff.resources.update', $resource) }}" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg text-xs text-red-700 space-y-1">
                    <p class="font-bold">Please correct the highlighted fields:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!$fileExists)
                <div class="p-4 bg-amber-50 border-l-4 border-amber-500 rounded-r-lg text-xs text-amber-900">
                    <strong>Physical file missing:</strong> No file exists yet at <code>{{ $resource->file_path }}</code>. Upload a PDF/document below so visitors can download it.
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Document Title *</label>
                <input type="text" name="title" value="{{ old('title', $resource->title) }}" required
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                    <select name="category" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $resource->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Version *</label>
                    <input type="text" name="version" value="{{ old('version', $resource->version) }}" required
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Effective Date</label>
                    <input type="date" name="effective_date" value="{{ old('effective_date', $resource->effective_date?->toDateString()) }}"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Summary / Scope Description</label>
                <textarea name="description" rows="4"
                          class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('description', $resource->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    {{ $fileExists ? 'Replace Document File (Optional — leave blank to keep current file)' : 'Upload Document File (PDF, DOC/DOCX, XLS/XLSX, CSV, ZIP — max 25MB)' }}
                </label>
                <input type="file" name="document_file"
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.zip"
                       class="w-full text-xs border border-slate-300 rounded-lg file:mr-3 file:py-2 file:px-3 file:rounded-l-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                <p class="text-[11px] text-slate-500 mt-1">
                    Current path: <span class="font-mono">{{ $resource->file_path }}</span> ({{ strtoupper($resource->file_extension) }}, {{ round($resource->file_size / 1024, 1) }} KB)
                </p>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $resource->is_active) ? 'checked' : '' }}
                       class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                <label for="is_active" class="text-xs font-semibold text-slate-700">
                    Published in public Resource &amp; Documentation Library (/resources)
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t">
                <a href="{{ route('staff.resources.index') }}" class="px-4 py-2 border border-slate-300 text-xs font-bold rounded-lg text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
