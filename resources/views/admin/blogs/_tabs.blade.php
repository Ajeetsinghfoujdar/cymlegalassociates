<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2 text-sm">
        <a href="{{ route('admin.blogs.index') }}"
           class="rounded-lg px-3.5 py-2 font-semibold transition {{ request()->routeIs('admin.blogs.index') ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            All Posts
        </a>
        <a href="{{ route('admin.blogs.create') }}"
           class="rounded-lg px-3.5 py-2 font-semibold transition {{ request()->routeIs('admin.blogs.create', 'admin.blogs.edit', 'admin.seo-cms.blogs.*') ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            {{ isset($blog) && $blog->exists ? 'Edit Post' : '+ Add New Post' }}
        </a>
        <a href="{{ route('admin.blogs.categories') }}"
           class="rounded-lg px-3.5 py-2 font-semibold transition {{ request()->routeIs('admin.blogs.categories') ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Categories
        </a>
    </div>

    <a href="{{ route('admin.blogs.create') }}" class="btn-gold !py-2 !px-4 !text-xs">+ Add New Post</a>
</div>
