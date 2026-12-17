<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2 text-sm">
        <a href="{{ route('admin.services.index') }}"
           class="rounded-lg px-3.5 py-2 font-semibold transition {{ request()->routeIs('admin.services.index') ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            All Services
        </a>
        <a href="{{ route('admin.services.create') }}"
           class="rounded-lg px-3.5 py-2 font-semibold transition {{ request()->routeIs('admin.services.create', 'admin.services.edit') ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            {{ request()->routeIs('admin.services.edit') ? 'Edit Service' : '+ Add New Service' }}
        </a>
        <a href="{{ route('admin.services.categories') }}"
           class="rounded-lg px-3.5 py-2 font-semibold transition {{ request()->routeIs('admin.services.categories') ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Parent Categories
        </a>
        <a href="{{ route('admin.services.sub-categories') }}"
           class="rounded-lg px-3.5 py-2 font-semibold transition {{ request()->routeIs('admin.services.sub-categories') ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Sub Categories
        </a>
    </div>

    <a href="{{ route('admin.services.create') }}" class="btn-gold !py-2 !px-4 !text-xs">+ Add New Service</a>
</div>
