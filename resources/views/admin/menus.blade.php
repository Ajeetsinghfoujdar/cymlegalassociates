@extends('layouts.portal')

@section('title', 'Appearance & Menus | CYM Content Manager')
@section('heading', 'Appearance — Menu & Footer Section Manager')

@section('content')
@php
    $locationTabs = [
        'header' => 'Header Menu',
        'footer_col_1' => 'Footer: ' . ($footerTitles['footer_col_1'] ?? 'Section 1'),
        'footer_col_2' => 'Footer: ' . ($footerTitles['footer_col_2'] ?? 'Section 2'),
        'footer_col_3' => 'Footer: ' . ($footerTitles['footer_col_3'] ?? 'Section 3'),
    ];
    $isFooterSection = str_starts_with($location, 'footer_col_');
@endphp

<!-- Separate Menu Section Tabs (Header & 3 Footer Sections) -->
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2 text-sm">
        @foreach($locationTabs as $locKey => $locLabel)
            <a href="{{ route('admin.menus.index', ['location' => $locKey]) }}"
               class="rounded-lg px-3.5 py-2 font-semibold transition {{ $location === $locKey ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
                {{ $locLabel }}
            </a>
        @endforeach
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn-navy !py-1.5 !px-3 !text-xs">Preview Live Website</a>
</div>

<div id="menu-reorder-toast" class="hidden rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm text-emerald-900">
    Menu order saved.
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    <!-- Left Column: Add Pages & Custom Links to Selected Menu Section -->
    <div class="lg:col-span-4 min-w-0 space-y-6">
        <form method="POST" action="{{ route('admin.menus.pages') }}" class="card-legal space-y-3 text-sm">
            @csrf
            <input type="hidden" name="location" value="{{ $location }}">
            <h2 class="text-lg font-serif font-bold text-navy-900">Add Pages to This Section</h2>
            <p class="text-xs text-zinc-500">Select pages to add to <strong>{{ $locationTabs[$location] }}</strong>:</p>
            <div class="max-h-64 overflow-y-auto space-y-1.5 border border-stone-200 rounded-lg p-3 bg-stone-50/50">
                @foreach($pages as $pg)
                    <label class="flex items-center gap-2 py-0.5 cursor-pointer">
                        <input type="checkbox" name="page_ids[]" value="{{ $pg->id }}">
                        <span class="text-zinc-800">{{ $pg->title }}</span>
                        <span class="text-[11px] text-zinc-400 ml-auto">/{{ $pg->slug === 'home' ? '' : $pg->slug }}</span>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="btn-navy w-full !py-2">Add Selected Pages</button>
        </form>

        <form method="POST" action="{{ route('admin.menus.custom') }}" class="menu-auto-slug-form card-legal space-y-3 text-sm">
            @csrf
            <input type="hidden" name="location" value="{{ $location }}">
            <h2 class="text-lg font-serif font-bold text-navy-900">Custom Links</h2>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Link Text *</label>
                <input type="text" name="label" required placeholder="e.g. Contact Us" class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">URL / Slug (Auto-filled from Link Text, or editable)</label>
                <input type="text" name="url" placeholder="/contact-us or leave blank to auto-generate" class="input-legal">
            </div>
            <label class="flex items-center gap-2 text-xs text-zinc-700">
                <input type="checkbox" name="open_in_new_tab" value="1">
                <span>Open link in a new tab</span>
            </label>
            <button type="submit" class="btn-gold w-full !py-2">+ Add Custom Link</button>
        </form>
    </div>

    <!-- Right Column: Footer Section Title Editor (when editing Footer) + Drag & Drop Menu Structure -->
    <div class="lg:col-span-8 min-w-0 space-y-6">
        @if($isFooterSection)
            <form method="POST" action="{{ route('admin.menus.footer-title') }}" class="card-legal flex flex-wrap items-end gap-3 text-sm">
                @csrf
                <input type="hidden" name="location" value="{{ $location }}">
                <div class="flex-1 min-w-[220px]">
                    <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Footer Column Heading Title *</label>
                    <input type="text" name="section_title" value="{{ $footerTitles[$location] ?? '' }}" required class="input-legal font-semibold">
                </div>
                <button type="submit" class="btn-gold !py-2.5">Update Footer Title</button>
            </form>
        @endif

        <div class="card-legal space-y-4 text-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 pb-3">
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">{{ $locationTabs[$location] }} ({{ $menuItems->count() }} items)</h2>
                    <p class="text-xs text-zinc-500">Drag any item by its <strong>⋮⋮</strong> handle (or use ↑ / ↓) to reorder.</p>
                </div>
                <form id="reorder-menu-form" method="POST" action="{{ route('admin.menus.reorder') }}">
                    @csrf
                    <input type="hidden" name="location" value="{{ $location }}">
                    <div id="reorder-hidden-inputs"></div>
                    <button type="submit" class="btn-gold !py-2 !px-4 !text-xs">Save Menu Order</button>
                </form>
            </div>

            <div id="sortable-menu-list" class="space-y-3">
                @forelse($menuItems as $item)
                    <div class="menu-drag-item rounded-xl border border-stone-200 bg-stone-50/70 p-3.5 transition shadow-sm"
                         draggable="true"
                         data-id="{{ $item->id }}">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-stone-200/80">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="drag-handle cursor-grab active:cursor-grabbing select-none rounded bg-white border border-stone-300 px-2 py-1 text-xs font-bold text-zinc-500 hover:text-navy-900" title="Drag to reorder">⋮⋮</span>
                                <span class="font-bold text-navy-900 truncate">{{ $item->label }}</span>
                                <span class="text-xs text-zinc-500 truncate">{{ $item->url }}</span>
                                @if(! $item->is_active)
                                    <span class="rounded bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Hidden</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="moveMenuItem(this, -1)" class="rounded border border-stone-300 bg-white px-2 py-1 text-xs font-semibold hover:bg-stone-100" title="Move Up">↑</button>
                                <button type="button" onclick="moveMenuItem(this, 1)" class="rounded border border-stone-300 bg-white px-2 py-1 text-xs font-semibold hover:bg-stone-100" title="Move Down">↓</button>
                                <form method="POST" action="{{ route('admin.menus.destroy', $item) }}" onsubmit="return confirm('Remove this menu item?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Remove" aria-label="Remove"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition">
                                        <x-action-icon type="delete" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.menus.update', $item) }}" class="menu-auto-slug-form pt-3 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                            @csrf @method('PATCH')
                            <div class="sm:col-span-4">
                                <label class="text-[11px] font-semibold text-zinc-600">Navigation Label</label>
                                <input type="text" name="label" value="{{ $item->label }}" required class="input-legal !mt-1 !py-1.5">
                            </div>
                            <div class="sm:col-span-4">
                                <label class="text-[11px] font-semibold text-zinc-600">URL / Slug (Auto or Editable)</label>
                                <input type="text" name="url" value="{{ $item->url }}" placeholder="Leave blank for auto slug" class="input-legal !mt-1 !py-1.5">
                            </div>
                            <div class="sm:col-span-2 flex flex-col gap-1 text-xs text-zinc-700 pb-1">
                                <input type="hidden" name="is_active" value="0">
                                <label class="flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }}> Visible</label>
                                <label class="flex items-center gap-1.5"><input type="checkbox" name="open_in_new_tab" value="1" {{ $item->open_in_new_tab ? 'checked' : '' }}> New Tab</label>
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="btn-navy w-full !py-1.5 !px-3 !text-xs">Update</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="text-zinc-500">No items in this section yet. Add pages or custom links from the left column.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const list = document.getElementById('sortable-menu-list');
    const hiddenWrap = document.getElementById('reorder-hidden-inputs');
    const toast = document.getElementById('menu-reorder-toast');
    let dragged = null;

    function syncOrderInputs(autoSave = false) {
        const ids = Array.from(list.querySelectorAll('.menu-drag-item')).map(el => el.dataset.id);
        hiddenWrap.innerHTML = ids.map(id => `<input type="hidden" name="ordered_ids[]" value="${id}">`).join('');

        if (autoSave && ids.length > 0) {
            fetch('{{ route('admin.menus.reorder') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ location: '{{ $location }}', ordered_ids: ids })
            }).then(res => {
                if (res.ok && toast) {
                    toast.classList.remove('hidden');
                    clearTimeout(window.__menuToastTimer);
                    window.__menuToastTimer = setTimeout(() => toast.classList.add('hidden'), 2500);
                }
            }).catch(() => {});
        }
    }

    list.addEventListener('dragstart', (e) => {
        const item = e.target.closest('.menu-drag-item');
        if (!item) return;
        dragged = item;
        item.classList.add('opacity-50', 'border-gold-500');
        e.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragend', () => {
        if (dragged) {
            dragged.classList.remove('opacity-50', 'border-gold-500');
            dragged = null;
        }
        syncOrderInputs(true);
    });

    list.addEventListener('dragover', (e) => {
        e.preventDefault();
        const afterEl = getDragAfterElement(list, e.clientY);
        if (!dragged) return;
        if (afterEl == null) {
            list.appendChild(dragged);
        } else {
            list.insertBefore(dragged, afterEl);
        }
    });

    function getDragAfterElement(container, y) {
        const els = [...container.querySelectorAll('.menu-drag-item:not(.opacity-50)')];
        return els.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > closest.offset) {
                return { offset, element: child };
            }
            return closest;
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    window.moveMenuItem = function (btn, delta) {
        const item = btn.closest('.menu-drag-item');
        if (!item) return;
        if (delta < 0 && item.previousElementSibling) {
            list.insertBefore(item, item.previousElementSibling);
        } else if (delta > 0 && item.nextElementSibling) {
            list.insertBefore(item.nextElementSibling, item);
        }
        syncOrderInputs(true);
    };

    syncOrderInputs(false);

    function labelToSlugUrl(label) {
        const slug = String(label || '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
        if (!slug || slug === 'home') return '/';
        return '/' + slug;
    }

    document.querySelectorAll('.menu-auto-slug-form').forEach(form => {
        const labelInput = form.querySelector('input[name="label"]');
        const urlInput = form.querySelector('input[name="url"]');
        if (!labelInput || !urlInput) return;

        urlInput.addEventListener('input', () => {
            urlInput.dataset.manualEdit = urlInput.value.trim() === '' ? '0' : '1';
        });

        urlInput.addEventListener('blur', () => {
            if (urlInput.value.trim() === '') {
                urlInput.dataset.manualEdit = '0';
                urlInput.value = labelToSlugUrl(labelInput.value);
            }
        });

        labelInput.addEventListener('input', () => {
            if (urlInput.dataset.manualEdit !== '1') {
                urlInput.value = labelToSlugUrl(labelInput.value);
            }
        });

        form.addEventListener('submit', () => {
            if (urlInput.value.trim() === '') {
                urlInput.value = labelToSlugUrl(labelInput.value);
            }
        });
    });
})();
</script>
@endsection
