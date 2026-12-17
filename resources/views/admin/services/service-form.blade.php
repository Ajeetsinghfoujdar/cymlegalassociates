@extends('layouts.portal')

@section('title', ($service->exists ? 'Edit Service' : 'Add New Service') . ' | CYM CMS')
@section('heading', $service->exists ? 'Edit Service Post: ' . $service->title : 'Add New Service Post')

@section('content')
@include('admin.services._tabs')

@php
    $selectedCategoryId = old('service_category_id', $service->service_category_id ?: $categories->first()?->id);
    $selectedSubCategoryId = old('service_sub_category_id', $service->service_sub_category_id);
    $subCategoryMap = $categories->mapWithKeys(fn ($cat) => [
        $cat->id => $cat->subCategories->map(fn ($sub) => ['id' => $sub->id, 'name' => $sub->name])->values(),
    ]);
@endphp

<form method="POST"
      action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
      class="grid lg:grid-cols-12 gap-6 text-sm">
    @csrf
    @if($service->exists) @method('PATCH') @endif

    <!-- Left WordPress Post Editor -->
    <div class="lg:col-span-8 min-w-0 space-y-5">
        <div class="card-legal space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Service Title *</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required placeholder="e.g. Private Limited Company Registration" class="input-legal text-base font-semibold">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">URL Slug (Auto-generated if left blank)</label>
                <input type="text" name="slug" value="{{ old('slug', $service->slug) }}" placeholder="private-limited-company-registration" class="input-legal">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Short Summary</label>
                <textarea name="short_description" rows="2" placeholder="Concise overview displayed under this service..." class="input-legal">{{ old('short_description', $service->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Full Service Description (CKEditor)</label>
                <textarea id="service-content-editor" name="content_html" rows="12" class="input-legal">{{ old('content_html', $service->content_html) }}</textarea>
            </div>
        </div>
    </div>

    <!-- Right WordPress Metaboxes -->
    <div class="lg:col-span-4 min-w-0 space-y-5">
        <div class="card-legal space-y-4">
            <h2 class="text-lg font-serif font-bold text-navy-900">Publish</h2>
            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                <span>Published (Visible on Website)</span>
            </label>
            <div>
                <label class="text-xs font-semibold text-slate-600">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0" class="input-legal">
            </div>
            <button type="submit" class="btn-gold w-full">
                {{ $service->exists ? 'Update Service Post' : 'Publish Service Post' }}
            </button>
            @if($service->exists && $service->category)
                <a href="{{ route('services.category.show', $service->category->slug) }}" target="_blank" class="block text-center text-xs font-semibold text-navy-900 underline pt-1">
                    View Live Category Page →
                </a>
            @endif
        </div>

        <div class="card-legal space-y-4">
            <h2 class="text-lg font-serif font-bold text-navy-900">Category &amp; Sub Category</h2>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Select Parent Category *</label>
                <select id="serviceCategorySelect" name="service_category_id" required class="input-legal">
                    <option value="">-- Select Parent Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $selectedCategoryId === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Select Sub Category *</label>
                <select id="serviceSubCategorySelect" name="service_sub_category_id" required class="input-legal">
                    <option value="">-- Select Sub Category --</option>
                </select>
                <p class="text-[11px] text-slate-500 mt-1">
                    Missing a category? Add it in <a href="{{ route('admin.services.categories') }}" class="underline text-navy-900">Parent Categories</a> or <a href="{{ route('admin.services.sub-categories') }}" class="underline text-navy-900">Sub Categories</a>.
                </p>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const subCategoryMap = @json($subCategoryMap);
    const catSelect = document.getElementById('serviceCategorySelect');
    const subSelect = document.getElementById('serviceSubCategorySelect');
    let initialSubId = @json((string) $selectedSubCategoryId);

    function refreshSubCategories(catId, preferredSubId) {
        const list = subCategoryMap[catId] || [];
        subSelect.innerHTML = '<option value="">-- Select Sub Category --</option>';
        list.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.name;
            if (preferredSubId && String(item.id) === String(preferredSubId)) {
                opt.selected = true;
            }
            subSelect.appendChild(opt);
        });
    }

    if (catSelect) {
        refreshSubCategories(catSelect.value, initialSubId);
        catSelect.addEventListener('change', () => {
            refreshSubCategories(catSelect.value, '');
        });
    }

    const editorEl = document.getElementById('service-content-editor');
    if (editorEl && window.ClassicEditor) {
        window.ClassicEditor.create(editorEl, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
        }).then(editor => {
            const form = editorEl.closest('form');
            if (form) form.addEventListener('submit', () => editor.updateSourceElement());
        }).catch(() => {});
    }
});
</script>
@endsection
