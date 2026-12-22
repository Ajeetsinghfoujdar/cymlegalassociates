@extends('layouts.portal')

@section('title', 'Blog & News Manager | CYM CMS')
@section('heading', 'Blog & Legal Updates (WordPress-Style Posts)')

@section('content')
@include('admin.blogs._tabs')

<!-- Status Quick Links + Filter Bar -->
<div class="card-legal !p-4 space-y-3.5">
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold pb-3 border-b border-slate-100">
        <a href="{{ route('admin.blogs.index') }}" class="rounded-full px-3 py-1 {{ !request('status') ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
            All ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.blogs.index', ['status' => 'published']) }}" class="rounded-full px-3 py-1 {{ request('status') === 'published' ? 'bg-emerald-700 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
            Published ({{ $counts['published'] }})
        </a>
        <a href="{{ route('admin.blogs.index', ['status' => 'draft']) }}" class="rounded-full px-3 py-1 {{ request('status') === 'draft' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
            Drafts ({{ $counts['draft'] }})
        </a>
    </div>

    <form method="GET" action="{{ route('admin.blogs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 text-sm">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <div class="lg:col-span-5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search posts by title or summary..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="lg:col-span-5">
            <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->name }}" {{ request('category') === $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit" class="btn-navy flex-1 !py-2 !text-xs">Filter</button>
            @if(request()->hasAny(['q', 'category', 'status']))
                <a href="{{ route('admin.blogs.index') }}" class="rounded-lg border border-slate-300 px-2.5 py-2 text-xs font-semibold text-slate-600">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- WordPress Posts Table -->
<div class="card-legal !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3 pl-5 pr-3">Post Title</th>
                    <th class="py-3 px-3">Category</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3">Date</th>
                    <th class="py-3 pl-3 pr-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($posts as $post)
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3.5 pl-5 pr-3">
                            <div class="flex items-center gap-3">
                                @php $thumb = \App\Models\SiteSetting::mediaUrl($post->featured_image_path); @endphp
                                @if($thumb)
                                    <img src="{{ $thumb }}" alt="{{ $post->image_alt_text ?: $post->title }}" class="w-11 h-11 rounded object-cover border border-stone-200 shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('admin.blogs.edit', $post) }}" class="font-bold text-navy-900 hover:text-gold-600 block">
                                        {{ $post->title }}
                                    </a>
                                    <div class="text-xs text-slate-500 line-clamp-1">/blog-legal-updates/{{ $post->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md bg-navy-900/5 border border-navy-900/15 px-2.5 py-0.5 text-xs font-semibold text-navy-900">
                                {{ $post->category }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @if($post->is_published)
                                <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold">Published</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-800 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold">Draft</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap text-xs text-slate-500">
                            {{ $post->published_at?->format('d M Y') ?? $post->created_at?->format('d M Y') }}
                        </td>
                        <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" title="View" aria-label="View"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition">
                                    <x-action-icon type="view" />
                                </a>
                                <a href="{{ route('admin.blogs.edit', $post) }}" title="Edit" aria-label="Edit"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                    <x-action-icon type="edit" />
                                </a>
                                <form method="POST" action="{{ route('admin.blogs.destroy', $post) }}" onsubmit="return confirm('Delete this blog post?')" class="inline">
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
                    <tr><td colspan="5" class="py-10 text-center text-slate-500">No blog posts yet. Click "+ Add New Post" to create one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($posts->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
