@extends('layouts.portal')

@section('title', 'Services Catalog | CYM CMS')
@section('heading', 'Services Management (Categories • Sub Categories • Services)')

@section('content')
@include('admin.services._tabs')

<!-- Quick Taxonomy Overview -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <a href="{{ route('admin.services.categories') }}" class="card-legal !p-4 hover:border-gold-500 transition flex items-center justify-between">
        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Parent Categories</div>
            <div class="text-2xl font-bold text-navy-900 mt-0.5">{{ $categories->count() }}</div>
        </div>
        <span class="rounded-lg bg-navy-900 text-gold-400 px-2.5 py-1 text-xs font-semibold">Manage →</span>
    </a>
    <a href="{{ route('admin.services.sub-categories') }}" class="card-legal !p-4 hover:border-gold-500 transition flex items-center justify-between">
        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sub Categories</div>
            <div class="text-2xl font-bold text-navy-900 mt-0.5">{{ $subCategories->count() }}</div>
        </div>
        <span class="rounded-lg bg-navy-900 text-gold-400 px-2.5 py-1 text-xs font-semibold">Manage →</span>
    </a>
    <div class="card-legal !p-4 flex items-center justify-between">
        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Services</div>
            <div class="text-2xl font-bold text-emerald-700 mt-0.5">{{ $services->total() }}</div>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn-gold !py-1.5 !px-3 !text-xs">+ New Service</a>
    </div>
</div>

<!-- Filter Bar -->
<div class="card-legal !p-4">
    <form method="GET" action="{{ route('admin.services.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 text-sm">
        <div class="lg:col-span-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search service title or summary..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="lg:col-span-3">
            <select name="category_id" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Parent Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->services_count }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3">
            <select name="sub_category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Sub Categories</option>
                @foreach($subCategories as $sub)
                    <option value="{{ $sub->id }}" {{ (string) request('sub_category_id') === (string) $sub->id ? 'selected' : '' }}>
                        {{ $sub->name }} ({{ $sub->category?->name }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit" class="btn-navy flex-1 !py-2 !text-xs">Filter</button>
            @if(request()->hasAny(['q', 'category_id', 'sub_category_id']))
                <a href="{{ route('admin.services.index') }}" class="rounded-lg border border-slate-300 px-2.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- WordPress-Style Services Table -->
<div class="card-legal !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="py-3 pl-5 pr-3">Service Post</th>
                    <th class="py-3 px-3">Parent Category</th>
                    <th class="py-3 px-3">Sub Category</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 pl-3 pr-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($services as $service)
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3.5 pl-5 pr-3">
                            <a href="{{ route('admin.services.edit', $service) }}" class="font-bold text-navy-900 hover:text-gold-600">
                                {{ $service->title }}
                            </a>
                            <div class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $service->short_description }}</div>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md bg-navy-900/5 border border-navy-900/15 px-2.5 py-0.5 text-xs font-semibold text-navy-900">
                                {{ $service->category?->name }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap text-slate-700 font-medium">
                            {{ $service->subCategory?->name }}
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @if($service->is_active)
                                <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold">Published</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-800 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold">Draft</span>
                            @endif
                        </td>
                        <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                @if($service->category)
                                    <a href="{{ route('services.category.show', $service->category->slug) }}" target="_blank" title="View" aria-label="View"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition">
                                        <x-action-icon type="view" />
                                    </a>
                                @endif
                                <a href="{{ route('admin.services.edit', $service) }}" title="Edit" aria-label="Edit"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                    <x-action-icon type="edit" />
                                </a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Delete" aria-label="Delete"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition">
                                        <x-action-icon type="delete" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">No services found. Click "+ Add New Service" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100">{{ $services->links() }}</div>
    @endif
</div>
@endsection
