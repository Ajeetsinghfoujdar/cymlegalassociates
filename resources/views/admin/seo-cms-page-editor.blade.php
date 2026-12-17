@extends('layouts.portal')

@section('title', 'Edit Page: ' . $page->title . ' | CYM Content Manager')
@section('heading', 'Edit Page: ' . $page->title)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.seo-cms.index') }}" class="text-sm font-semibold text-navy-900 underline">← Back to All Pages &amp; Posts</a>
    @if(in_array($page->slug, ['home', 'lawyer-network', 'register-as-an-advocate', 'seminars-events', 'online-legal-consultation', 'contact-us'], true))
        <a href="{{ url('/' . ($page->slug === 'home' ? '' : $page->slug)) }}" target="_blank" class="btn-navy !py-1.5 !px-3 !text-xs">View Live Page</a>
    @else
        <a href="{{ route('website.page', $page->slug) }}" target="_blank" class="btn-navy !py-1.5 !px-3 !text-xs">View Live Page</a>
    @endif
</div>

<form method="POST" action="{{ route('admin.seo-cms.pages.update', $page) }}" enctype="multipart/form-data" class="grid lg:grid-cols-12 gap-6">
    @csrf @method('PATCH')

    <!-- Main Page Content Editor (WordPress Left Column) -->
    <div class="lg:col-span-8 min-w-0 space-y-6">
        <div class="card-legal space-y-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Menu / Page Title</label>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" class="input-legal font-semibold">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Main H1 Heading</label>
                    <input type="text" name="h1_heading" value="{{ old('h1_heading', $page->h1_heading) }}" class="input-legal font-serif font-bold">
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Hero Subtitle / Intro Line</label>
                <textarea name="subtitle" rows="2" class="input-legal">{{ old('subtitle', $page->subtitle) }}</textarea>
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <label for="page-body" class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Full Page Body Content</label>
                    <span class="text-[11px] text-zinc-400">Rich Text Editor (CKEditor)</span>
                </div>
                <textarea id="page-body" name="body_content" rows="12" class="input-legal leading-relaxed">{{ old('body_content', $page->body_content) }}</textarea>
            </div>
        </div>

        @if($page->slug === 'home' && ! empty($homeStats))
            <div class="card-legal space-y-4">
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Homepage Highlight Counters (Animated Count-Up)</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Numbers count up automatically on load/scroll (e.g. <code>37+</code>, <code>7 Jurisdictions</code>, <code>100%</code>, <code>24/7 Portal</code>).</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($homeStats as $idx => $stat)
                        <div class="rounded-lg border border-stone-200 p-3 space-y-2 bg-stone-50/60">
                            <div class="text-xs font-bold uppercase text-gold-600">Counter Card {{ $idx + 1 }}</div>
                            <div>
                                <label class="text-[11px] font-semibold text-zinc-600">Number / Metric *</label>
                                <input type="text" name="home_stat_values[]" value="{{ old('home_stat_values.' . $idx, $stat['value']) }}" required class="input-legal font-bold">
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-zinc-600">Description *</label>
                                <input type="text" name="home_stat_labels[]" value="{{ old('home_stat_labels.' . $idx, $stat['label']) }}" required class="input-legal">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($page->slug === 'home' && ! empty($homeUnique))
            <div class="card-legal space-y-4">
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">What Makes Us Unique (Homepage Section)</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Highlight the core reasons clients choose CYM Legal Associates.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Section Heading</label>
                        <input type="text" name="unique_heading" value="{{ old('unique_heading', $homeUnique['heading'] ?? '') }}" class="input-legal font-semibold">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Section Subtitle</label>
                        <input type="text" name="unique_subheading" value="{{ old('unique_subheading', $homeUnique['subheading'] ?? '') }}" class="input-legal">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($homeUnique['points'] ?? [] as $idx => $pt)
                        <div class="rounded-lg border border-stone-200 p-3 space-y-2 bg-stone-50/60">
                            <div class="text-xs font-bold uppercase text-gold-600">Pillar {{ $idx + 1 }}</div>
                            <div>
                                <label class="text-[11px] font-semibold text-zinc-600">Title *</label>
                                <input type="text" name="unique_titles[]" value="{{ old('unique_titles.' . $idx, $pt['title'] ?? '') }}" required class="input-legal font-semibold">
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-zinc-600">Description *</label>
                                <textarea name="unique_descriptions[]" rows="2" required class="input-legal">{{ old('unique_descriptions.' . $idx, $pt['description'] ?? '') }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(in_array($page->slug, ['about', 'founder-leadership'], true) && ! empty($foundingPartners))
            <div class="card-legal space-y-4">
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Our Founding Partners (3 Partners on About Page)</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Update partner photos, names, experience, and professional profile shown on About Us.</p>
                </div>
                <div class="space-y-4">
                    @foreach($foundingPartners as $idx => $partner)
                        <div class="rounded-xl border border-stone-200 p-4 space-y-3 bg-stone-50/60">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase text-gold-600">Partner {{ $idx + 1 }}</span>
                                @php $pPhoto = \App\Models\SiteSetting::mediaUrl($partner['photo_path'] ?? null); @endphp
                                @if($pPhoto)
                                    <img src="{{ $pPhoto }}" alt="{{ $partner['name'] }}" class="w-12 h-12 rounded-full object-cover border-2 border-gold-500">
                                @endif
                            </div>
                            <div class="grid sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="text-[11px] font-semibold text-zinc-600">Advocate Full Name *</label>
                                    <input type="text" name="partner_names[]" value="{{ old('partner_names.' . $idx, $partner['name']) }}" required class="input-legal font-semibold">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-zinc-600">Designation *</label>
                                    <input type="text" name="partner_designations[]" value="{{ old('partner_designations.' . $idx, $partner['designation']) }}" required class="input-legal">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-zinc-600">Experience *</label>
                                    <input type="text" name="partner_experiences[]" value="{{ old('partner_experiences.' . $idx, $partner['experience']) }}" required class="input-legal">
                                </div>
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-zinc-600">Partner Profile / Description *</label>
                                <textarea name="partner_descriptions[]" rows="2" required class="input-legal">{{ old('partner_descriptions.' . $idx, $partner['description']) }}</textarea>
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-zinc-600">Partner Photograph (Optional JPG/PNG)</label>
                                <input type="file" name="partner_photos[{{ $idx }}]" accept="image/*" class="input-legal">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="card-legal space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-serif font-bold text-navy-900">Frequently Asked Questions (FAQs)</h2>
                <button type="button" onclick="addFaqRow()" class="btn-navy !py-1.5 !px-3 !text-xs">+ Add FAQ</button>
            </div>
            <div id="faq-rows" class="space-y-4">
                @foreach($page->faqs ?? [] as $faq)
                    <div class="rounded-lg border border-stone-200 p-3 space-y-2 bg-stone-50/60">
                        <input type="text" name="faq_questions[]" value="{{ $faq['question'] ?? '' }}" placeholder="Question" class="input-legal font-semibold">
                        <textarea name="faq_answers[]" rows="2" placeholder="Answer" class="input-legal">{{ $faq['answer'] ?? '' }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Publish & SEO Sidebar (WordPress Right Column) -->
    <div class="lg:col-span-4 min-w-0 space-y-6">
        <div class="card-legal space-y-4">
            <h2 class="text-lg font-serif font-bold text-navy-900">Publish Page</h2>
            <div class="text-xs text-zinc-600 space-y-1">
                <div><strong>Page URL:</strong> /{{ $page->slug === 'home' ? '' : $page->slug }}</div>
                <div><strong>Section Type:</strong> {{ ucfirst(str_replace('_', ' ', $page->page_type)) }}</div>
            </div>
            <input type="hidden" name="is_published" value="0">
            <label class="flex items-center gap-2 text-sm text-zinc-700">
                <input type="checkbox" name="is_published" value="1" {{ $page->is_published ? 'checked' : '' }}>
                <span>Published (Live on Website)</span>
            </label>
            <button type="submit" class="btn-gold w-full">Update Page Content</button>
        </div>

        <div class="card-legal space-y-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">SEO Settings</h2>
            <div>
                <label class="text-xs font-semibold text-zinc-600">SEO Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">SEO Meta Description</label>
                <textarea name="meta_description" rows="3" class="input-legal">{{ old('meta_description', $page->meta_description) }}</textarea>
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Canonical URL</label>
                <input type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}" class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Image Alt Text</label>
                <input type="text" name="image_alt_text" value="{{ old('image_alt_text', $page->image_alt_text) }}" class="input-legal">
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const bodyEl = document.getElementById('page-body');
    if (bodyEl && window.ClassicEditor) {
        window.ClassicEditor.create(bodyEl, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', '|', 'undo', 'redo']
        }).then((editor) => {
            const form = bodyEl.closest('form');
            if (form) {
                form.addEventListener('submit', () => editor.updateSourceElement());
            }
        }).catch((error) => {
            console.error('CKEditor failed to initialize:', error);
        });
    }
});

function addFaqRow() {
    const wrap = document.getElementById('faq-rows');
    const div = document.createElement('div');
    div.className = 'rounded-lg border border-stone-200 p-3 space-y-2 bg-stone-50/60';
    div.innerHTML = `<input type="text" name="faq_questions[]" placeholder="Question" class="input-legal font-semibold">
        <textarea name="faq_answers[]" rows="2" placeholder="Answer" class="input-legal"></textarea>`;
    wrap.appendChild(div);
}
</script>
@endsection
