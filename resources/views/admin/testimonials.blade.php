@extends('layouts.portal')

@section('title', 'Success Stories & Testimonials | CYM Content Manager')
@section('heading', 'Success Stories & Testimonials (Posts)')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-wrap items-center gap-2 text-sm">
        <a href="{{ route('admin.testimonials.index', ['type' => 'all', 'q' => $search]) }}"
           class="rounded-lg px-3.5 py-2 font-medium transition {{ $filter === 'all' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            All Entries
        </a>
        <a href="{{ route('admin.testimonials.index', ['type' => 'stories', 'q' => $search]) }}"
           class="rounded-lg px-3.5 py-2 font-medium transition {{ $filter === 'stories' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Success Stories
        </a>
        <a href="{{ route('admin.testimonials.index', ['type' => 'testimonials', 'q' => $search]) }}"
           class="rounded-lg px-3.5 py-2 font-medium transition {{ $filter === 'testimonials' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Testimonials
        </a>
    </div>

    <a href="{{ route('admin.testimonials.create', ['type' => $filter === 'testimonials' ? 'testimonials' : 'stories']) }}" class="btn-gold w-full sm:w-auto">+ Add New Story / Testimonial</a>
</div>

<form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex flex-wrap items-center gap-2">
    <input type="hidden" name="type" value="{{ $filter }}">
    <input type="text" name="q" value="{{ $search }}" placeholder="Search client, location, or category..."
           class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm w-full sm:w-80 focus:border-gold-500 focus:outline-none">
    <button type="submit" class="btn-navy !py-2 w-full sm:w-auto">Search</button>
    @if($search !== '')
        <a href="{{ route('admin.testimonials.index', ['type' => $filter]) }}" class="text-sm text-zinc-600 underline px-2">Reset</a>
    @endif
</form>

<div class="card-legal overflow-x-auto space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">All Stories &amp; Testimonials</h2>
        <span class="text-xs text-zinc-500">{{ $testimonials->count() }} item(s)</span>
    </div>

    <table class="w-full min-w-[680px] text-sm text-left">
        <thead class="border-b border-stone-200 text-zinc-500 text-xs uppercase">
            <tr>
                <th class="py-2.5 pr-4">Client &amp; Summary</th>
                <th class="py-2.5 pr-4">Type</th>
                <th class="py-2.5 pr-4">Service Category</th>
                <th class="py-2.5 pr-4">Rating</th>
                <th class="py-2.5 pr-4">Status</th>
                <th class="py-2.5 pr-4">Updated</th>
                <th class="py-2.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse($testimonials as $item)
                <tr class="hover:bg-stone-50">
                    <td class="py-3 pr-4">
                        <a href="{{ route('admin.testimonials.edit', $item) }}" class="font-semibold text-navy-900 hover:text-gold-600">
                            {{ $item->client_name }}
                        </a>
                        @if($item->client_location)
                            <span class="text-xs text-zinc-500">({{ $item->client_location }})</span>
                        @endif
                        <div class="text-xs text-zinc-500 mt-0.5">{{ Str::limit(strip_tags($item->quote), 80) }}</div>
                    </td>
                    <td class="py-3 pr-4">
                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_case_study ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-stone-100 text-zinc-700' }}">
                            {{ $item->is_case_study ? 'Success Story' : 'Testimonial' }}
                        </span>
                    </td>
                    <td class="py-3 pr-4 text-zinc-700">{{ $item->service_category }}</td>
                    <td class="py-3 pr-4 text-gold-500 whitespace-nowrap">{{ str_repeat('★', $item->rating) }}</td>
                    <td class="py-3 pr-4">
                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_published && $item->client_consent_given ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                            {{ $item->is_published && $item->client_consent_given ? 'Published' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="py-3 pr-4 text-xs text-zinc-500 whitespace-nowrap">{{ $item->updated_at?->format('d M Y') }}</td>
                    <td class="py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <a href="{{ route('admin.testimonials.edit', $item) }}" title="Edit" aria-label="Edit"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                                <x-action-icon type="edit" />
                            </a>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('Delete this entry?')" class="inline">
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
                    <td colspan="7" class="py-6 text-center text-zinc-500">No stories or testimonials found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
