@extends('layouts.portal')

@section('title', 'Blog Categories | CYM CMS')
@section('heading', 'Blog & News Categories (WordPress-Style)')

@section('content')
@include('admin.blogs._tabs')

<div class="grid lg:grid-cols-12 gap-6 text-sm">
    <!-- Add / Edit Category -->
    <div class="lg:col-span-5 min-w-0">
        <form method="POST"
              action="{{ $editing ? route('admin.blogs.categories.update', $editing) : route('admin.blogs.categories.store') }}"
              class="card-legal space-y-4">
            @csrf
            @if($editing) @method('PATCH') @endif

            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <h2 class="text-lg font-serif font-bold text-navy-900">
                    {{ $editing ? 'Edit Category' : '+ Add New Category' }}
                </h2>
                @if($editing)
                    <a href="{{ route('admin.blogs.categories') }}" class="text-xs font-semibold text-navy-900 underline">Cancel Edit</a>
                @endif
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600">Category Name *</label>
                <input type="text" name="name" value="{{ old('name', $editing?->name) }}" required placeholder="e.g. NRI Legal Guides" class="input-legal">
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
                <label class="text-xs font-semibold text-slate-600">Description</label>
                <textarea name="description" rows="3" placeholder="Optional category description..." class="input-legal">{{ old('description', $editing?->description) }}</textarea>
            </div>

            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $editing?->is_active ?? true) ? 'checked' : '' }}>
                <span>Active</span>
            </label>

            <button type="submit" class="btn-gold w-full">
                {{ $editing ? 'Update Category' : 'Add Category' }}
            </button>
        </form>
    </div>

    <!-- Categories List -->
    <div class="lg:col-span-7 min-w-0">
        <div class="card-legal !p-0 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100">
                <h2 class="text-lg font-serif font-bold text-navy-900">Existing Blog Categories ({{ $categories->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-3 pl-5 pr-3">Name</th>
                            <th class="py-3 px-3">Slug</th>
                            <th class="py-3 px-3">Posts</th>
                            <th class="py-3 pl-3 pr-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($categories as $cat)
                            <tr class="hover:bg-slate-50/80">
                                <td class="py-3 pl-5 pr-3">
                                    <div class="font-bold text-navy-900">{{ $cat->name }}</div>
                                    @if($cat->description)
                                        <div class="text-xs text-slate-500 line-clamp-1">{{ $cat->description }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-xs text-slate-500">{{ $cat->slug }}</td>
                                <td class="py-3 px-3">
                                    <a href="{{ route('admin.blogs.index', ['category' => $cat->name]) }}" class="underline font-semibold text-gold-700">
                                        {{ $postCounts[$cat->name] ?? 0 }}
                                    </a>
                                </td>
                                <td class="py-3 pl-3 pr-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.blogs.categories', ['edit' => $cat->id]) }}" title="Edit" aria-label="Edit"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                            <x-action-icon type="edit" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.blogs.categories.destroy', $cat) }}" onsubmit="return confirm('Delete this category?')" class="inline">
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
@endsection
