@extends('layouts.portal')

@section('title', 'Content & SEO Manager | CYM Legal Associates')
@section('heading', 'Content & SEO Manager (WordPress-Style)')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-wrap items-center gap-2 text-sm">
        @php
            $tabs = [
                'all' => 'All Content',
                'core' => 'Pages',
                'service' => 'Services',
                'immigration' => 'Other Services',
                'posts' => 'Blog & News Posts',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.seo-cms.index', ['tab' => $key, 'q' => $search]) }}"
               class="rounded-lg px-3.5 py-2 font-medium transition {{ $tab === $key ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <a href="{{ route('admin.seo-cms.blogs.create') }}" class="btn-gold w-full sm:w-auto">+ Add New Post</a>
</div>

<form method="GET" action="{{ route('admin.seo-cms.index') }}" class="flex flex-wrap items-center gap-2">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <input type="text" name="q" value="{{ $search }}" placeholder="Search pages, services, or blog posts..."
           class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm w-full sm:w-80 focus:border-gold-500 focus:outline-none">
    <button type="submit" class="btn-navy !py-2 w-full sm:w-auto">Search</button>
    @if($search !== '')
        <a href="{{ route('admin.seo-cms.index', ['tab' => $tab]) }}" class="text-sm text-zinc-600 underline px-2">Reset</a>
    @endif
</form>

@if($blogs->isNotEmpty())
<div class="card-legal overflow-x-auto space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">Blog, Legal Updates &amp; News Posts</h2>
        <span class="text-xs text-zinc-500">{{ $blogs->count() }} post(s)</span>
    </div>
    <table class="w-full min-w-[640px] text-sm text-left">
        <thead class="border-b border-stone-200 text-zinc-500 text-xs uppercase">
            <tr>
                <th class="py-2.5 pr-4">Title</th>
                <th class="py-2.5 pr-4">Category</th>
                <th class="py-2.5 pr-4">Status</th>
                <th class="py-2.5 pr-4">Updated</th>
                <th class="py-2.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach($blogs as $blog)
                <tr class="hover:bg-stone-50">
                    <td class="py-3 pr-4">
                        <a href="{{ route('admin.seo-cms.blogs.edit', $blog) }}" class="font-semibold text-navy-900 hover:text-gold-600">
                            {{ $blog->title }}
                        </a>
                        <div class="text-xs text-zinc-500">/blog-legal-updates/{{ $blog->slug }}</div>
                    </td>
                    <td class="py-3 pr-4">{{ $blog->category }}</td>
                    <td class="py-3 pr-4">
                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $blog->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $blog->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td class="py-3 pr-4 text-xs text-zinc-500">{{ $blog->updated_at?->format('d M Y') }}</td>
                    <td class="py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <a href="{{ route('admin.seo-cms.blogs.edit', $blog) }}" title="Edit" aria-label="Edit"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                <x-action-icon type="edit" />
                            </a>
                            <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" title="View" aria-label="View"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition">
                                <x-action-icon type="view" />
                            </a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

@if($pages->isNotEmpty())
<div class="card-legal overflow-x-auto space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">Website, Service &amp; Other Services Pages</h2>
        <span class="text-xs text-zinc-500">{{ $pages->count() }} page(s)</span>
    </div>
    <table class="w-full min-w-[640px] text-sm text-left">
        <thead class="border-b border-stone-200 text-zinc-500 text-xs uppercase">
            <tr>
                <th class="py-2.5 pr-4">Page Title</th>
                <th class="py-2.5 pr-4">Section Type</th>
                <th class="py-2.5 pr-4">URL</th>
                <th class="py-2.5 pr-4">Status</th>
                <th class="py-2.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach($pages as $pg)
                <tr class="hover:bg-stone-50">
                    <td class="py-3 pr-4">
                        <a href="{{ route('admin.seo-cms.pages.edit', $pg) }}" class="font-semibold text-navy-900 hover:text-gold-600">
                            {{ $pg->title }}
                        </a>
                        <div class="text-xs text-zinc-500">{{ Str::limit($pg->meta_title, 65) }}</div>
                    </td>
                    <td class="py-3 pr-4">
                        <span class="rounded bg-stone-100 px-2 py-0.5 text-xs font-medium text-zinc-700">
                            {{ ucfirst(str_replace('_', ' ', $pg->page_type)) }}
                        </span>
                    </td>
                    <td class="py-3 pr-4 text-xs text-zinc-500">/{{ $pg->slug === 'home' ? '' : $pg->slug }}</td>
                    <td class="py-3 pr-4">
                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $pg->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-zinc-600' }}">
                            {{ $pg->is_published ? 'Published' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <a href="{{ route('admin.seo-cms.pages.edit', $pg) }}" title="Edit Content" aria-label="Edit Content"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gold-500 text-navy-950 hover:bg-gold-400 transition">
                                <x-action-icon type="edit" />
                            </a>
                            @if(in_array($pg->slug, ['home', 'lawyer-network', 'register-as-an-advocate', 'seminars-events', 'online-legal-consultation', 'contact-us'], true))
                                <a href="{{ url('/' . ($pg->slug === 'home' ? '' : $pg->slug)) }}" target="_blank" title="View" aria-label="View"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition">
                                    <x-action-icon type="view" />
                                </a>
                            @elseif($pg->slug !== 'weekly-campaigns')
                                <a href="{{ route('website.page', $pg->slug) }}" target="_blank" title="View" aria-label="View"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition">
                                    <x-action-icon type="view" />
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
