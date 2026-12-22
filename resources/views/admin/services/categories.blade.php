@extends('layouts.portal')

@section('title', 'Parent Service Categories | CYM CMS')
@section('heading', 'Parent Service Categories (Shown on Home Page)')

@section('content')
@include('admin.services._tabs')

<div class="grid lg:grid-cols-12 gap-6 text-sm">
    <!-- Left Column: Add or Edit Parent Category -->
    <div class="lg:col-span-5 min-w-0">
        <form method="POST"
              action="{{ $editing ? route('admin.services.categories.update', $editing) : route('admin.services.categories.store') }}"
              class="card-legal space-y-4">
            @csrf
            @if($editing) @method('PATCH') @endif

            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <h2 class="text-lg font-serif font-bold text-navy-900">
                    {{ $editing ? 'Edit Parent Category' : '+ Add Parent Category' }}
                </h2>
                @if($editing)
                    <a href="{{ route('admin.services.categories') }}" class="text-xs font-semibold text-navy-900 underline">Cancel Edit</a>
                @endif
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Category Name *</label>
                <input type="text" name="name" value="{{ old('name', $editing?->name) }}" required placeholder="e.g. Corporate Law" class="input-legal">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-slate-600">URL Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $editing?->slug) }}" placeholder="auto-generated" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-slate-600">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $editing?->sort_order ?? ($categories->count() + 1)) }}" min="0" class="input-legal">
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Service Icon Style</label>
                <select name="icon_key" class="input-legal">
                    @foreach($iconOptions as $iKey => $iLabel)
                        <option value="{{ $iKey }}" {{ old('icon_key', $editing?->icon_key) === $iKey ? 'selected' : '' }}>{{ $iLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Short Description (Home Page Card)</label>
                <textarea name="short_description" rows="2" placeholder="Concise summary displayed on Home Page..." class="input-legal">{{ old('short_description', $editing?->short_description) }}</textarea>
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Overview &amp; Scope HTML (Detail Page)</label>
                <textarea id="cat-overview-editor" name="overview_html" rows="6" class="input-legal">{{ old('overview_html', $editing?->overview_html) }}</textarea>
            </div>

            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $editing?->is_active ?? true) ? 'checked' : '' }}>
                <span>Active (Show on Homepage &amp; Website)</span>
            </label>

            <button type="submit" class="btn-gold w-full">
                {{ $editing ? 'Update Parent Category' : 'Add Parent Category' }}
            </button>
        </form>
    </div>

    <!-- Right Column: Parent Categories List -->
    <div class="lg:col-span-7 min-w-0">
        <div class="card-legal !p-0 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-lg font-serif font-bold text-navy-900">All Parent Categories ({{ $categories->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-3 pl-5 pr-3">Category</th>
                            <th class="py-3 px-3">Sub Cats</th>
                            <th class="py-3 px-3">Services</th>
                            <th class="py-3 pl-3 pr-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($categories as $cat)
                            <tr class="hover:bg-slate-50/80">
                                <td class="py-3 pl-5 pr-3">
                                    <div class="font-bold text-navy-900">{{ $cat->name }}</div>
                                    <div class="text-xs text-slate-500">/services/{{ $cat->slug }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('admin.services.sub-categories', ['category_id' => $cat->id]) }}" class="underline font-semibold text-navy-900">{{ $cat->sub_categories_count }}</a>
                                </td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('admin.services.index', ['category_id' => $cat->id]) }}" class="underline font-semibold text-gold-700">{{ $cat->services_count }}</a>
                                </td>
                                <td class="py-3 pl-3 pr-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('services.category.show', $cat->slug) }}" target="_blank" title="View" aria-label="View"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition">
                                            <x-action-icon type="view" />
                                        </a>
                                        <a href="{{ route('admin.services.categories', ['edit' => $cat->id]) }}" title="Edit" aria-label="Edit"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                            <x-action-icon type="edit" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.services.categories.destroy', $cat) }}" onsubmit="return confirm('Delete this category and all its sub-categories/services?')" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="Delete" aria-label="Delete"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition">
                                                <x-action-icon type="delete" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('cat-overview-editor');
    if (el && window.ClassicEditor) {
        window.ClassicEditor.create(el, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'undo', 'redo']
        }).then(editor => {
            const form = el.closest('form');
            if (form) form.addEventListener('submit', () => editor.updateSourceElement());
        }).catch(() => {});
    }
});
</script>
@endsection
