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

            @if($page->slug === 'home')
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">About Section Heading (Homepage)</label>
                    <input type="text" name="home_about_heading" value="{{ old('home_about_heading', \App\Models\SiteSetting::homeAboutHeading()) }}" class="input-legal font-serif font-bold">
                </div>
            @endif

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

        @if($page->slug === 'home' && ! empty($homeInternational))
            <div class="card-legal space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-lg font-serif font-bold text-navy-900">International Support (Homepage Section)</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Edit the International Support heading, subtitle, and jurisdiction cards.</p>
                    </div>
                    <button type="button" onclick="addIntlCountryRow()" class="btn-navy !py-1.5 !px-3 !text-xs">+ Add Country</button>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Section Heading</label>
                        <input type="text" name="intl_heading" value="{{ old('intl_heading', $homeInternational['heading'] ?? '') }}" class="input-legal font-semibold">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Section Subtitle</label>
                        <input type="text" name="intl_subheading" value="{{ old('intl_subheading', $homeInternational['subheading'] ?? '') }}" class="input-legal">
                    </div>
                </div>
                <div id="intl-country-rows" class="space-y-3">
                    @foreach($homeInternational['countries'] ?? [] as $idx => $country)
                        <div class="intl-country-row rounded-lg border border-stone-200 p-3 bg-stone-50/60 grid sm:grid-cols-12 gap-2.5 items-end">
                            <div class="sm:col-span-4">
                                <label class="text-[11px] font-semibold text-zinc-600">Country / Region Name *</label>
                                <input type="text" name="intl_names[]" value="{{ $country['name'] ?? '' }}" required placeholder="e.g. India" class="input-legal !mt-1">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="text-[11px] font-semibold text-zinc-600">Flag Code</label>
                                <select name="intl_codes[]" class="input-legal !mt-1">
                                    @foreach(['in' => 'India (IN)', 'pt' => 'Portugal (PT)', 'eu' => 'Europe (EU)', 'gb' => 'UK (GB)', 'us' => 'USA (US)', 'ca' => 'Canada (CA)', 'au' => 'Australia (AU)', 'ae' => 'UAE (AE)', 'sg' => 'Singapore (SG)', 'de' => 'Germany (DE)'] as $cKey => $cLabel)
                                        <option value="{{ $cKey }}" {{ ($country['code'] ?? '') === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-4">
                                <label class="text-[11px] font-semibold text-zinc-600">Target Page Slug / URL</label>
                                <input type="text" name="intl_slugs[]" value="{{ $country['slug'] ?? '' }}" placeholder="e.g. uk-immigration-assistance" class="input-legal !mt-1">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" onclick="this.closest('.intl-country-row').remove()" class="rounded border border-rose-200 bg-rose-50 px-2.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">✕</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($page->slug === 'home' && ! empty($homeContact))
            <div class="card-legal space-y-4">
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Contact &amp; Online Enquiry (Homepage Section)</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Edit the homepage Contact &amp; Online Enquiry banner, buttons, and firm contact details.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-zinc-600">Section Heading</label>
                        <input type="text" name="contact_heading" value="{{ old('contact_heading', $homeContact['heading'] ?? '') }}" class="input-legal font-semibold">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-zinc-600">Section Description</label>
                        <textarea name="contact_description" rows="2" class="input-legal">{{ old('contact_description', $homeContact['description'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Primary Button Text</label>
                        <input type="text" name="contact_primary_text" value="{{ old('contact_primary_text', $homeContact['primary_btn_text'] ?? '') }}" class="input-legal">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Primary Button URL</label>
                        <input type="text" name="contact_primary_url" value="{{ old('contact_primary_url', $homeContact['primary_btn_url'] ?? '') }}" class="input-legal">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Secondary Button Text</label>
                        <input type="text" name="contact_secondary_text" value="{{ old('contact_secondary_text', $homeContact['secondary_btn_text'] ?? '') }}" class="input-legal">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Secondary Button URL</label>
                        <input type="text" name="contact_secondary_url" value="{{ old('contact_secondary_url', $homeContact['secondary_btn_url'] ?? '') }}" class="input-legal">
                    </div>
                </div>
                <div class="grid sm:grid-cols-3 gap-3 pt-2 border-t border-stone-100">
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Firm Phone</label>
                        <input type="text" name="contact_firm_phone" value="{{ old('contact_firm_phone', \App\Models\SiteSetting::firmPhone()) }}" class="input-legal">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Firm Email</label>
                        <input type="email" name="contact_firm_email" value="{{ old('contact_firm_email', \App\Models\SiteSetting::firmEmail()) }}" class="input-legal">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-zinc-600">Firm WhatsApp</label>
                        <input type="text" name="contact_firm_whatsapp" value="{{ old('contact_firm_whatsapp', \App\Models\SiteSetting::firmWhatsapp()) }}" class="input-legal">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="text-xs font-semibold text-zinc-600">Office Address 1</label>
                        <input type="text" name="contact_firm_address" value="{{ old('contact_firm_address', \App\Models\SiteSetting::firmAddress()) }}" class="input-legal">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="text-xs font-semibold text-zinc-600">Office Address 2 (Optional)</label>
                        <input type="text" name="contact_firm_address_2" value="{{ old('contact_firm_address_2', \App\Models\SiteSetting::firmAddress2()) }}" class="input-legal">
                    </div>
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

        @if($page->slug === 'about' && ! empty($aboutSections))
            <div class="card-legal space-y-5">
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">About Us Page Sections (Who We Are, Management, Editorial &amp; Client Focus)</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Manage every section, heading, paragraph, photo, and service pillar displayed on <strong>/about-us</strong>.</p>
                </div>

                <!-- Who We Are -->
                <div class="rounded-xl border border-stone-200 p-4 space-y-3 bg-stone-50/60">
                    <div class="text-xs font-bold uppercase tracking-wider text-gold-600">1. Who We Are Section</div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-[11px] font-semibold text-zinc-600">Section Eyebrow</label>
                            <input type="text" name="about_who_eyebrow" value="{{ old('about_who_eyebrow', $aboutSections['who_eyebrow'] ?? '') }}" class="input-legal">
                        </div>
                        <div>
                            <label class="text-[11px] font-semibold text-zinc-600">Section Heading</label>
                            <input type="text" name="about_who_heading" value="{{ old('about_who_heading', $aboutSections['who_heading'] ?? '') }}" class="input-legal font-semibold">
                        </div>
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-zinc-600">Additional Firm Philosophy Paragraph</label>
                        <textarea name="about_who_secondary_text" rows="3" class="input-legal">{{ old('about_who_secondary_text', $aboutSections['who_secondary_text'] ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Management Structure -->
                <div class="rounded-xl border border-stone-200 p-4 space-y-3 bg-stone-50/60">
                    <div class="text-xs font-bold uppercase tracking-wider text-gold-600">2. Management Structure</div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-[11px] font-semibold text-zinc-600">Eyebrow Label</label>
                            <input type="text" name="about_management_eyebrow" value="{{ old('about_management_eyebrow', $aboutSections['management_eyebrow'] ?? '') }}" class="input-legal">
                        </div>
                        <div>
                            <label class="text-[11px] font-semibold text-zinc-600">Heading *</label>
                            <input type="text" name="about_management_heading" value="{{ old('about_management_heading', $aboutSections['management_heading'] ?? '') }}" required class="input-legal font-semibold">
                        </div>
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-zinc-600">Management Structure Description *</label>
                        <textarea name="about_management_body" rows="3" required class="input-legal">{{ old('about_management_body', $aboutSections['management_body'] ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Alternating Editorial Feature Blocks -->
                @foreach([
                    ['key' => 'unique', 'num' => '3', 'label' => 'Why We Are Unique (Image Left, Text Right)', 'imgField' => 'about_unique_image', 'imgKey' => 'unique_image_path'],
                    ['key' => 'commitment', 'num' => '4', 'label' => 'Our Commitment (Text Left, Image Right)', 'imgField' => 'about_commitment_image', 'imgKey' => 'commitment_image_path'],
                    ['key' => 'vision', 'num' => '5', 'label' => 'We Walk The Talk (Image Left, Text Right)', 'imgField' => 'about_vision_image', 'imgKey' => 'vision_image_path'],
                ] as $block)
                    @php
                        $bk = $block['key'];
                        $curImg = \App\Models\SiteSetting::mediaUrl($aboutSections[$block['imgKey']] ?? null);
                    @endphp
                    <div class="rounded-xl border border-stone-200 p-4 space-y-3 bg-stone-50/60">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-gold-600">{{ $block['num'] }}. {{ $block['label'] }}</span>
                            @if($curImg)
                                <img src="{{ $curImg }}" alt="{{ $aboutSections[$bk . '_heading'] ?? '' }}" class="h-12 w-20 object-cover rounded border border-stone-300">
                            @endif
                        </div>
                        <div>
                            <label class="text-[11px] font-semibold text-zinc-600">Section Heading *</label>
                            <input type="text" name="about_{{ $bk }}_heading" value="{{ old('about_' . $bk . '_heading', $aboutSections[$bk . '_heading'] ?? '') }}" required class="input-legal font-semibold">
                        </div>
                        <div>
                            <label class="text-[11px] font-semibold text-zinc-600">Section Content *</label>
                            <textarea name="about_{{ $bk }}_body" rows="3" required class="input-legal">{{ old('about_' . $bk . '_body', $aboutSections[$bk . '_body'] ?? '') }}</textarea>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3 items-center">
                            <div>
                                <label class="text-[11px] font-semibold text-zinc-600">Section Photo (Optional JPG/PNG/WebP)</label>
                                <input type="file" name="{{ $block['imgField'] }}" accept="image/*" class="input-legal">
                            </div>
                            @if($curImg)
                                <label class="inline-flex items-center gap-2 text-xs text-rose-700 pt-4">
                                    <input type="checkbox" name="remove_{{ $block['imgField'] }}" value="1">
                                    <span>Remove uploaded photo</span>
                                </label>
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Client Focus & 4 Pillars -->
                <div class="rounded-xl border border-stone-200 p-4 space-y-3 bg-stone-50/60">
                    <div class="text-xs font-bold uppercase tracking-wider text-gold-600">6. Client Focus &amp; 4 Icon Pillars</div>
                    <div>
                        <label class="text-[11px] font-semibold text-zinc-600">Heading *</label>
                        <input type="text" name="about_client_focus_heading" value="{{ old('about_client_focus_heading', $aboutSections['client_focus_heading'] ?? '') }}" required class="input-legal font-semibold">
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-zinc-600">Description Paragraph *</label>
                        <textarea name="about_client_focus_body" rows="3" required class="input-legal">{{ old('about_client_focus_body', $aboutSections['client_focus_body'] ?? '') }}</textarea>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3 pt-2">
                        @foreach(($aboutSections['pillars'] ?? []) as $pIdx => $pillar)
                            <div class="rounded-lg border border-stone-200 bg-white p-3 space-y-2">
                                <div class="text-[11px] font-bold uppercase text-navy-900">Pillar {{ $pIdx + 1 }}</div>
                                <input type="text" name="about_pillar_titles[]" value="{{ old('about_pillar_titles.' . $pIdx, $pillar['title'] ?? '') }}" placeholder="Pillar Title" class="input-legal !py-1.5 font-semibold">
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="about_pillar_urls[]" value="{{ old('about_pillar_urls.' . $pIdx, $pillar['url'] ?? '') }}" placeholder="/legal-services" class="input-legal !py-1.5 text-xs">
                                    <select name="about_pillar_icons[]" class="input-legal !py-1.5 text-xs">
                                        @foreach(['disputes' => 'Litigation / Disputes', 'corporate' => 'Corporate / Advisory', 'finance' => 'Global / Finance', 'sectors' => 'Industry Sectors'] as $iVal => $iLbl)
                                            <option value="{{ $iVal }}" @selected(($pillar['icon'] ?? '') === $iVal)>{{ $iLbl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pan-India / Network Bottom Band -->
                <div class="rounded-xl border border-stone-200 p-4 space-y-3 bg-stone-50/60">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-gold-600">7. Bottom Institutional / Partner Network Band</span>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-navy-900">
                            <input type="hidden" name="about_partner_desk_enabled" value="0">
                            <input type="checkbox" name="about_partner_desk_enabled" value="1" @checked($aboutSections['partner_desk_enabled'] ?? true)>
                            <span>Show on About Us page</span>
                        </label>
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-zinc-600">Band Heading</label>
                        <input type="text" name="about_partner_desk_heading" value="{{ old('about_partner_desk_heading', $aboutSections['partner_desk_heading'] ?? '') }}" class="input-legal font-semibold">
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-zinc-600">Band Paragraph</label>
                        <textarea name="about_partner_desk_body" rows="3" class="input-legal">{{ old('about_partner_desk_body', $aboutSections['partner_desk_body'] ?? '') }}</textarea>
                    </div>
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

function addIntlCountryRow() {
    const wrap = document.getElementById('intl-country-rows');
    if (!wrap) return;
    const div = document.createElement('div');
    div.className = 'intl-country-row rounded-lg border border-stone-200 p-3 bg-stone-50/60 grid sm:grid-cols-12 gap-2.5 items-end';
    div.innerHTML = `
        <div class="sm:col-span-4">
            <label class="text-[11px] font-semibold text-zinc-600">Country / Region Name *</label>
            <input type="text" name="intl_names[]" required placeholder="e.g. UAE" class="input-legal !mt-1">
        </div>
        <div class="sm:col-span-3">
            <label class="text-[11px] font-semibold text-zinc-600">Flag Code</label>
            <select name="intl_codes[]" class="input-legal !mt-1">
                <option value="in">India (IN)</option>
                <option value="pt">Portugal (PT)</option>
                <option value="eu">Europe (EU)</option>
                <option value="gb">UK (GB)</option>
                <option value="us">USA (US)</option>
                <option value="ca">Canada (CA)</option>
                <option value="au">Australia (AU)</option>
                <option value="ae">UAE (AE)</option>
                <option value="sg">Singapore (SG)</option>
                <option value="de">Germany (DE)</option>
            </select>
        </div>
        <div class="sm:col-span-4">
            <label class="text-[11px] font-semibold text-zinc-600">Target Page Slug / URL</label>
            <input type="text" name="intl_slugs[]" placeholder="e.g. immigration-services" class="input-legal !mt-1">
        </div>
        <div class="sm:col-span-1 text-right">
            <button type="button" onclick="this.closest('.intl-country-row').remove()" class="rounded border border-rose-200 bg-rose-50 px-2.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">✕</button>
        </div>`;
    wrap.appendChild(div);
}
</script>
@endsection
