@extends('layouts.portal')

@section('title', ($blog->exists ? 'Edit Post' : 'Add New Post') . ' | CYM Blog Manager')
@section('heading', $blog->exists ? 'Edit Post: ' . $blog->title : 'Add New Post')

@section('content')
@include('admin.blogs._tabs')

@php
    $categoryList = isset($categories) && $categories->isNotEmpty()
        ? $categories->pluck('name')->all()
        : \App\Models\BlogCategory::where('is_active', true)->orderBy('sort_order')->pluck('name')->all();
    if (empty($categoryList)) {
        $categoryList = ['Legal Updates', 'News & Announcements', 'Case Studies'];
    }
    if ($blog->category && !in_array($blog->category, $categoryList, true)) {
        $categoryList[] = $blog->category;
    }
@endphp

<form method="POST"
      action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}"
      enctype="multipart/form-data"
      class="grid lg:grid-cols-12 gap-6">
    @csrf
    @if($blog->exists) @method('PATCH') @endif

    <!-- Main Editor Column (WordPress Left Column) -->
    <div class="lg:col-span-8 min-w-0 space-y-6">
        <div class="card-legal space-y-4">
            <div>
                <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Post Title *</label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" required
                       placeholder="Enter post title..." class="input-legal text-lg font-serif font-bold">
            </div>

            <div>
                <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Permalink / URL Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $blog->slug) }}"
                       placeholder="auto-generated from title" class="input-legal text-sm">
            </div>

            <div>
                <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Short Excerpt / Summary</label>
                <textarea name="excerpt" rows="2" placeholder="Brief summary shown on blog cards..." class="input-legal">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <label for="post-content" class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Post Content *</label>
                    <span class="text-[11px] text-zinc-400">Rich Text Editor (CKEditor)</span>
                </div>
                <textarea id="post-content" name="content" rows="14" placeholder="Write the full article or legal update..." class="input-legal leading-relaxed">{{ old('content', $blog->content) }}</textarea>
            </div>
        </div>
    </div>

    <!-- Publish & Settings Column (WordPress Right Sidebar) -->
    <div class="lg:col-span-4 min-w-0 space-y-6">
        <div class="card-legal space-y-4">
            <h2 class="text-lg font-serif font-bold text-navy-900">Publish</h2>
            <input type="hidden" name="is_published" value="0">
            <label class="flex items-center gap-2 text-sm text-zinc-700">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published ?? true) ? 'checked' : '' }}>
                <span>Published (Visible on Website)</span>
            </label>
            <button type="submit" class="btn-gold w-full">{{ $blog->exists ? 'Update Post' : 'Publish Post' }}</button>
            @if($blog->exists)
                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="btn-navy w-full text-center !py-2 !text-xs">View Live Post →</a>
            @endif
        </div>

        <div class="card-legal space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-serif font-bold text-navy-900">Category</h2>
                <a href="{{ route('admin.blogs.categories') }}" class="text-xs font-semibold text-navy-900 underline">+ Manage Categories</a>
            </div>
            <select name="category" required class="input-legal">
                @foreach($categoryList as $catName)
                    <option value="{{ $catName }}" {{ old('category', $blog->category) === $catName ? 'selected' : '' }}>{{ $catName }}</option>
                @endforeach
            </select>
        </div>

        <div class="card-legal space-y-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">Featured Image</h2>
            @php $featuredUrl = \App\Models\SiteSetting::mediaUrl($blog->featured_image_path); @endphp
            @if($featuredUrl)
                <img src="{{ $featuredUrl }}" alt="{{ $blog->image_alt_text }}" class="w-full h-36 object-cover rounded-lg border border-stone-200">
            @endif
            <input type="file" name="featured_image" accept="image/*" class="input-legal">
            <div>
                <label class="text-xs font-semibold text-zinc-600">Image Alt Text</label>
                <input type="text" name="image_alt_text" value="{{ old('image_alt_text', $blog->image_alt_text) }}" class="input-legal">
            </div>
        </div>

        <div class="card-legal space-y-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">SEO Settings</h2>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}" class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Meta Description</label>
                <textarea name="meta_description" rows="3" class="input-legal">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>
        </div>
    </div>
</form>

@if($blog->exists)
    <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Permanently delete this post?')" class="pt-2">
        @csrf @method('DELETE')
        <button type="submit" class="text-sm font-semibold text-rose-700 underline">Move to Trash / Delete Post</button>
    </form>
@endif

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const contentEl = document.getElementById('post-content');
    if (contentEl && window.ClassicEditor) {
        window.ClassicEditor.create(contentEl, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', '|', 'undo', 'redo']
        }).then((editor) => {
            const form = contentEl.closest('form');
            if (form) {
                form.addEventListener('submit', () => editor.updateSourceElement());
            }
        }).catch(() => {});
    }
});
</script>
@endsection
