@extends('layouts.portal')

@section('title', ($testimonial->exists ? 'Edit Story / Testimonial' : 'Add Story / Testimonial') . ' | CYM Content Manager')
@section('heading', $testimonial->exists ? 'Edit Story / Testimonial: ' . $testimonial->client_name : 'Add New Story / Testimonial')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.testimonials.index') }}" class="text-sm font-semibold text-navy-900 underline">← Back to Stories &amp; Testimonials</a>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('website.page', 'success-stories') }}" target="_blank" class="btn-navy !py-1.5 !px-3 !text-xs">View Success Stories Page</a>
        <a href="{{ route('home') }}" target="_blank" class="btn-gold !py-1.5 !px-3 !text-xs">View Homepage</a>
    </div>
</div>

<form method="POST"
      action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
      class="grid lg:grid-cols-12 gap-6">
    @csrf
    @if($testimonial->exists) @method('PATCH') @endif

    <!-- Main Editor Column (WordPress Left Column) -->
    <div class="lg:col-span-8 min-w-0 space-y-6">
        <div class="card-legal space-y-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Client Name *</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required
                           placeholder="e.g. Rajeshbhai Shah" class="input-legal text-base font-serif font-bold">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">City / Country</label>
                    <input type="text" name="client_location" value="{{ old('client_location', $testimonial->client_location) }}"
                           placeholder="e.g. London, UK" class="input-legal">
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Service / Case Category *</label>
                <input type="text" name="service_category" value="{{ old('service_category', $testimonial->service_category) }}" required
                       placeholder="e.g. NRI Legal Assistance, Family Law, Portugal Immigration" class="input-legal">
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <label for="story-quote" class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Success Story / Testimonial Content *</label>
                    <span class="text-[11px] text-zinc-400">Rich Text Editor (CKEditor)</span>
                </div>
                <textarea id="story-quote" name="quote" rows="10" placeholder="Write the verified client story or testimonial..." class="input-legal leading-relaxed">{{ old('quote', $testimonial->quote) }}</textarea>
            </div>
        </div>
    </div>

    <!-- Publish & Settings Sidebar (WordPress Right Column) -->
    <div class="lg:col-span-4 min-w-0 space-y-6">
        <div class="card-legal space-y-4 text-sm">
            <h2 class="text-lg font-serif font-bold text-navy-900">Publish Settings</h2>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Display Section (Post Type)</label>
                <select name="is_case_study" class="input-legal">
                    <option value="1" {{ old('is_case_study', $testimonial->is_case_study) ? 'selected' : '' }}>Success Story / Case Study</option>
                    <option value="0" {{ ! old('is_case_study', $testimonial->is_case_study) ? 'selected' : '' }}>Client Testimonial</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Star Rating</label>
                <select name="rating" required class="input-legal">
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ (int) old('rating', $testimonial->rating ?? 5) === $r ? 'selected' : '' }}>{{ $r }} Star{{ $r > 1 ? 's' : '' }} ({{ str_repeat('★', $r) }})</option>
                    @endfor
                </select>
            </div>

            <div class="space-y-2 pt-1">
                <input type="hidden" name="client_consent_given" value="0">
                <label class="flex items-center gap-2 text-sm text-zinc-700">
                    <input type="checkbox" name="client_consent_given" value="1" {{ old('client_consent_given', $testimonial->client_consent_given ?? true) ? 'checked' : '' }}>
                    <span>Client Consent Given</span>
                </label>

                <input type="hidden" name="is_published" value="0">
                <label class="flex items-center gap-2 text-sm text-zinc-700">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $testimonial->is_published ?? true) ? 'checked' : '' }}>
                    <span>Published (Live on Website)</span>
                </label>
            </div>

            <button type="submit" class="btn-gold w-full">{{ $testimonial->exists ? 'Update Entry' : 'Publish Entry' }}</button>
        </div>
    </div>
</form>

@if($testimonial->exists)
    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Permanently delete this entry?')" class="pt-2">
        @csrf @method('DELETE')
        <button type="submit" class="text-sm font-semibold text-rose-700 underline">Move to Trash / Delete Entry</button>
    </form>
@endif

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const quoteEl = document.getElementById('story-quote');
    if (quoteEl && window.ClassicEditor) {
        window.ClassicEditor.create(quoteEl, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
        }).then((editor) => {
            const form = quoteEl.closest('form');
            if (form) {
                form.addEventListener('submit', () => editor.updateSourceElement());
            }
        }).catch(() => {});
    }
});
</script>
@endsection
