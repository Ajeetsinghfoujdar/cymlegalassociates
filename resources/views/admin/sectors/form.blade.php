@extends('layouts.portal')

@section('title', ($sector->exists ? 'Edit Sector' : 'Add New Sector') . ' | CYM CMS')
@section('heading', $sector->exists ? 'Edit Sector: ' . $sector->name : 'Add New Sector')

@section('content')
<div class="mb-2">
    <a href="{{ route('admin.sectors.index') }}" class="text-sm font-semibold text-navy-900 underline">← Back to All Sectors</a>
</div>

<form method="POST"
      action="{{ $sector->exists ? route('admin.sectors.update', $sector) : route('admin.sectors.store') }}"
      class="grid lg:grid-cols-12 gap-6 text-sm">
    @csrf
    @if($sector->exists) @method('PATCH') @endif

    <!-- Left Content Editor -->
    <div class="lg:col-span-8 min-w-0 space-y-5">
        <div class="card-legal space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Sector Name *</label>
                <input type="text" name="name" value="{{ old('name', $sector->name) }}" required placeholder="e.g. Banking and Financial Services" class="input-legal text-base font-semibold">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">URL Slug (Auto-generated if left blank)</label>
                <input type="text" name="slug" value="{{ old('slug', $sector->slug) }}" placeholder="banking-and-financial-services" class="input-legal">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Short Summary</label>
                <textarea name="short_description" rows="2" placeholder="Concise overview displayed for this industry sector..." class="input-legal">{{ old('short_description', $sector->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Sector Overview &amp; Advisory Scope (CKEditor)</label>
                <textarea id="sector-content-editor" name="overview_html" rows="12" class="input-legal">{{ old('overview_html', $sector->overview_html) }}</textarea>
            </div>
        </div>
    </div>

    <!-- Right Publish & SEO Metaboxes -->
    <div class="lg:col-span-4 min-w-0 space-y-5">
        <div class="card-legal space-y-4">
            <h2 class="text-lg font-serif font-bold text-navy-900">Publish</h2>
            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $sector->is_active ?? true) ? 'checked' : '' }}>
                <span>Active (Show in Sectors Mega Menu)</span>
            </label>
            <div>
                <label class="text-xs font-semibold text-slate-600">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $sector->sort_order ?? 0) }}" min="0" class="input-legal">
            </div>
            <button type="submit" class="btn-gold w-full">
                {{ $sector->exists ? 'Update Sector' : 'Publish Sector' }}
            </button>
            @if($sector->exists)
                <a href="{{ route('sectors.show', $sector->slug) }}" target="_blank" class="block text-center text-xs font-semibold text-navy-900 underline pt-1">
                    View Live Sector Page →
                </a>
            @endif
        </div>

        <div class="card-legal space-y-3">
            <h2 class="text-base font-serif font-bold text-navy-900">SEO Settings</h2>
            <div>
                <label class="text-xs font-semibold text-slate-600">SEO Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $sector->meta_title) }}" class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-600">SEO Meta Description</label>
                <textarea name="meta_description" rows="3" class="input-legal">{{ old('meta_description', $sector->meta_description) }}</textarea>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('sector-content-editor');
    if (el && window.ClassicEditor) {
        ClassicEditor.create(el).catch(function () {});
    }
});
</script>
@endsection
