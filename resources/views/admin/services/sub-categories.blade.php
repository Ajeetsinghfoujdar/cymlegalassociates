@extends('layouts.portal')

@section('title', 'Service Sub Categories | CYM CMS')
@section('heading', 'Sub Categories (Grouped Under Parent Categories)')

@section('content')
@include('admin.services._tabs')

<div class="grid lg:grid-cols-12 gap-6 text-sm">
    <!-- Add or Edit Sub Category -->
    <div class="lg:col-span-5 min-w-0">
        <form method="POST"
              action="{{ $editing ? route('admin.services.sub-categories.update', $editing) : route('admin.services.sub-categories.store') }}"
              class="card-legal space-y-4">
            @csrf
            @if($editing) @method('PATCH') @endif

            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <h2 class="text-lg font-serif font-bold text-navy-900">
                    {{ $editing ? 'Edit Sub Category' : '+ Add Sub Category' }}
                </h2>
                @if($editing)
                    <a href="{{ route('admin.services.sub-categories') }}" class="text-xs font-semibold text-navy-900 underline">Cancel Edit</a>
                @endif
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Select Parent Category *</label>
                <select name="service_category_id" required class="input-legal">
                    <option value="">-- Select Parent Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('service_category_id', $editing?->service_category_id ?: request('category_id')) === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Sub Category Name *</label>
                <input type="text" name="name" value="{{ old('name', $editing?->name) }}" required placeholder="e.g. Company Registration" class="input-legal">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Sub Category Short Description (Shown on Detail Page)</label>
                <textarea name="description" rows="3" placeholder="Brief explanation shown inside this Sub Category card..." class="input-legal">{{ old('description', $editing?->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 items-end">
                <div>
                    <label class="text-xs font-semibold text-slate-600">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $editing?->sort_order ?? 1) }}" min="0" class="input-legal">
                </div>
                <div class="pb-2">
                    <input type="hidden" name="is_active" value="0">
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $editing?->is_active ?? true) ? 'checked' : '' }}>
                        <span>Active</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-gold w-full">
                {{ $editing ? 'Update Sub Category' : 'Add Sub Category' }}
            </button>
        </form>
    </div>

    <!-- Sub Categories List -->
    <div class="lg:col-span-7 min-w-0 space-y-4">
        <form method="GET" class="card-legal !p-3.5 flex flex-wrap items-center gap-2">
            <select name="category_id" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm flex-1">
                <option value="">All Parent Categories ({{ $subCategories->count() }})</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            @if(request()->filled('category_id'))
                <a href="{{ route('admin.services.sub-categories') }}" class="text-xs underline text-slate-600 px-2">Show All</a>
            @endif
        </form>

        <div class="card-legal !p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-3 pl-5 pr-3">Sub Category</th>
                            <th class="py-3 px-3">Parent Category</th>
                            <th class="py-3 px-3">Services</th>
                            <th class="py-3 pl-3 pr-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($subCategories as $sub)
                            <tr class="hover:bg-slate-50/80">
                                <td class="py-3 pl-5 pr-3">
                                    <div class="font-bold text-navy-900">{{ $sub->name }}</div>
                                    <div class="text-xs text-slate-500 line-clamp-1">{{ $sub->description }}</div>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap text-xs font-semibold text-navy-900">{{ $sub->category?->name }}</td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('admin.services.index', ['category_id' => $sub->service_category_id, 'sub_category_id' => $sub->id]) }}" class="underline font-semibold text-gold-700">{{ $sub->services_count }}</a>
                                </td>
                                <td class="py-3 pl-3 pr-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.services.sub-categories', ['edit' => $sub->id]) }}" title="Edit" aria-label="Edit"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                            <x-action-icon type="edit" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.services.sub-categories.destroy', $sub) }}" onsubmit="return confirm('Delete this sub-category and its services?')" class="inline">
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
                            <tr><td colspan="4" class="py-8 text-center text-slate-500">No sub categories found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
