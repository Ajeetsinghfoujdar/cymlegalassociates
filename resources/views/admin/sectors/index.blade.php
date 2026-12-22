@extends('layouts.portal')

@section('title', 'Sectors CMS | CYM CRM')
@section('heading', 'Industry Sectors & Sector Services')

@section('content')
<div class="card-legal !p-4 sm:!p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-slate-600">
            Manage all industry sectors shown in the public website <strong>Sectors</strong> dropdown menu &amp; sector pages.
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('sectors.index') }}" target="_blank" class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 hover:bg-stone-50">View Public Sectors</a>
            <a href="{{ route('admin.sectors.create') }}" class="btn-gold !py-2 !px-4 !text-xs">+ Add New Sector</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 text-sm">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search sector name or slug..." class="rounded-lg border border-slate-300 px-3 py-1.5 flex-1 min-w-[220px]">
        <button type="submit" class="btn-navy !py-1.5 !px-3.5 !text-xs">Search</button>
        @if(request()->filled('q'))
            <a href="{{ route('admin.sectors.index') }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600">Reset</a>
        @endif
    </form>
</div>

<div class="card-legal !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3 pl-5 pr-3">Order</th>
                    <th class="py-3 px-3">Sector Name</th>
                    <th class="py-3 px-3">Public URL</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 pl-3 pr-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sectors as $sector)
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3 pl-5 pr-3 font-semibold text-slate-500">{{ $sector->sort_order }}</td>
                        <td class="py-3 px-3">
                            <div class="font-bold text-navy-900">{{ $sector->name }}</div>
                            @if($sector->short_description)
                                <div class="text-xs text-slate-500">{{ Str::limit($sector->short_description, 90) }}</div>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-xs text-slate-600">/sectors/{{ $sector->slug }}</td>
                        <td class="py-3 px-3">
                            @if($sector->is_active)
                                <span class="rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 px-2.5 py-0.5 text-[11px] font-semibold">Active</span>
                            @else
                                <span class="rounded-full bg-slate-100 text-slate-600 px-2.5 py-0.5 text-[11px] font-semibold">Hidden</span>
                            @endif
                        </td>
                        <td class="py-3 pl-3 pr-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.sectors.edit', $sector) }}" title="Edit" aria-label="Edit"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                    <x-action-icon type="edit" />
                                </a>
                                <a href="{{ route('sectors.show', $sector->slug) }}" target="_blank" title="View" aria-label="View"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition">
                                    <x-action-icon type="view" />
                                </a>
                                <form method="POST" action="{{ route('admin.sectors.destroy', $sector) }}" class="inline" onsubmit="return confirm('Delete sector {{ addslashes($sector->name) }}?')">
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
                        <td colspan="5" class="py-10 text-center text-slate-500">No sectors found. Click <strong>+ Add New Sector</strong> to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sectors->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100">{{ $sectors->links() }}</div>
    @endif
</div>
@endsection
