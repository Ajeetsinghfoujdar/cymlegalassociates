@extends('layouts.portal')

@section('title', 'Home Sliders | CYM Content Manager')
@section('heading', 'Homepage Hero Slider Manager')

@section('content')
<form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data" class="card-legal space-y-4 text-sm">
    @csrf
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">Add New Slider Banner</h2>
        <a href="{{ route('home') }}" target="_blank" class="btn-navy !py-1.5 !px-3 !text-xs">View Homepage Slider</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
            <label class="text-xs font-semibold text-zinc-600">Headline Title *</label>
            <input type="text" name="title" required placeholder="e.g. Global Immigration &amp; Legal Advisory" class="input-legal font-semibold">
        </div>
        <div>
            <label class="text-xs font-semibold text-zinc-600">Eyebrow / Badge Text</label>
            <input type="text" name="badge_text" placeholder="e.g. CYM LEGAL ASSOCIATES • GLOBAL PRACTICE" class="input-legal">
        </div>
        <div>
            <label class="text-xs font-semibold text-zinc-600">Sort Order</label>
            <input type="number" name="sort_order" value="{{ ($sliders->max('sort_order') ?? 0) + 1 }}" min="0" class="input-legal">
        </div>
    </div>

    <div>
        <label class="text-xs font-semibold text-zinc-600">Subtitle / Highlights</label>
        <textarea name="subtitle" rows="2" placeholder="Concise summary line shown below the slide title..." class="input-legal"></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
            <label class="text-xs font-semibold text-zinc-600">Button Text</label>
            <input type="text" name="button_text" placeholder="e.g. View More / Book a Consultation" class="input-legal">
        </div>
        <div>
            <label class="text-xs font-semibold text-zinc-600">Button Link URL</label>
            <input type="text" name="button_url" placeholder="e.g. /online-legal-consultation" class="input-legal">
        </div>
        <div>
            <label class="text-xs font-semibold text-zinc-600">Banner Background Image (Optional, Landscape JPG/PNG/WEBP)</label>
            <input type="file" name="image" accept="image/*" class="input-legal">
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm text-zinc-700">
            <input type="checkbox" name="is_active" value="1" checked>
            <span>Active (Show in Homepage Slider)</span>
        </label>
        <button type="submit" class="btn-gold w-full sm:w-auto">+ Add Slider Banner</button>
    </div>
</form>

<div class="space-y-4">
    <h2 class="text-lg font-serif font-bold text-navy-900">Existing Homepage Slides ({{ $sliders->count() }})</h2>
    @forelse($sliders as $slide)
        <div class="card-legal space-y-4 text-sm">
            <form method="POST" action="{{ route('admin.sliders.update', $slide) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PATCH')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    <!-- Preview Thumbnail -->
                    <div class="lg:col-span-4 space-y-2">
                        @if($slide->imageUrl())
                            <img src="{{ $slide->imageUrl() }}" alt="{{ $slide->title }}" class="w-full h-36 object-cover rounded-lg border border-stone-200">
                            <label class="flex items-center gap-2 text-xs text-rose-700">
                                <input type="checkbox" name="remove_image" value="1">
                                <span>Remove image (use dark onyx gradient)</span>
                            </label>
                        @else
                            <div class="w-full h-36 rounded-lg bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 border border-gold-500/40 p-4 flex flex-col justify-center text-white">
                                <div class="text-[10px] uppercase tracking-wider text-gold-400">{{ $slide->badge_text ?: 'CYM LEGAL ASSOCIATES' }}</div>
                                <div class="font-serif font-bold text-base mt-1 line-clamp-2">{{ $slide->title }}</div>
                            </div>
                        @endif
                        <div>
                            <label class="text-xs font-semibold text-zinc-600">Replace Banner Image</label>
                            <input type="file" name="image" accept="image/*" class="input-legal">
                        </div>
                    </div>

                    <!-- Slide Fields -->
                    <div class="lg:col-span-8 space-y-3 min-w-0">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label class="text-xs font-semibold text-zinc-600">Headline Title *</label>
                                <input type="text" name="title" value="{{ $slide->title }}" required class="input-legal font-semibold">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-zinc-600">Sort Order</label>
                                <input type="number" name="sort_order" value="{{ $slide->sort_order }}" min="0" class="input-legal">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-semibold text-zinc-600">Eyebrow / Badge Text</label>
                                <input type="text" name="badge_text" value="{{ $slide->badge_text }}" class="input-legal">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-zinc-600">Button Text</label>
                                <input type="text" name="button_text" value="{{ $slide->button_text }}" class="input-legal">
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-zinc-600">Button Link URL</label>
                            <input type="text" name="button_url" value="{{ $slide->button_url }}" class="input-legal">
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-zinc-600">Subtitle</label>
                            <textarea name="subtitle" rows="2" class="input-legal">{{ $slide->subtitle }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <input type="hidden" name="is_active" value="0">
                            <label class="flex items-center gap-2 text-sm text-zinc-700">
                                <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                                <span>Active on Homepage</span>
                            </label>
                            <button type="submit" class="btn-navy !py-2">Save Slide Changes</button>
                        </div>
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.sliders.destroy', $slide) }}" onsubmit="return confirm('Delete this slider banner?')" class="border-t border-stone-100 pt-2 text-right">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-semibold text-rose-700 underline">Delete Slide</button>
            </form>
        </div>
    @empty
        <div class="card-legal text-sm text-zinc-600">No slides created yet. Add your first slider banner above.</div>
    @endforelse
</div>
@endsection
