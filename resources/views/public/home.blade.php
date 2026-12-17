@extends('layouts.public')

@section('meta_title', $page?->meta_title ?? 'CYM Legal Associates | Chavda • Yagnik • Modi')
@section('meta_description', $page?->meta_description ?? config('cyd.tagline'))

@section('content')
<!-- Section 1: Main Hero Slider (Backend Managed) -->
@if(isset($sliders) && $sliders->isNotEmpty())
<section id="cym-hero-slider" class="relative bg-navy-950 text-white border-b-4 border-gold-500 overflow-hidden">
    <div class="relative min-h-[380px] sm:min-h-[440px] lg:min-h-[500px]">
        @foreach($sliders as $idx => $slide)
            @php $slideImg = $slide->imageUrl(); @endphp
            <div data-slide="{{ $idx }}"
                 class="cym-slide {{ $idx === 0 ? 'flex' : 'hidden' }} relative min-h-[380px] sm:min-h-[440px] lg:min-h-[500px] items-center">
                @if($slideImg)
                    <img src="{{ $slideImg }}" alt="{{ $slide->title }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-navy-950/90 via-navy-950/75 to-navy-950/40"></div>
                @else
                    <div class="absolute inset-0 bg-gradient-to-br from-[#121722] via-[#1B2333] to-[#262118]"></div>
                @endif

                <div class="relative z-10 max-w-7xl mx-auto w-full px-12 sm:px-16 lg:px-20 py-14 sm:py-16">
                    <div class="max-w-3xl border-l-4 border-gold-400 pl-5 sm:pl-7 space-y-4 sm:space-y-5">
                        @if($slide->badge_text)
                            <span class="inline-block rounded-full border border-gold-400/50 bg-gold-500/15 px-3.5 py-1 text-[11px] sm:text-xs font-semibold tracking-wider uppercase text-gold-400">
                                {{ $slide->badge_text }}
                            </span>
                        @endif
                        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-serif font-bold leading-tight text-white">
                            {{ $slide->title }}
                        </h1>
                        @if($slide->subtitle)
                            <p class="text-stone-100 text-sm sm:text-lg max-w-2xl leading-relaxed">
                                {{ $slide->subtitle }}
                            </p>
                        @endif
                        <div class="flex flex-wrap gap-3 pt-2">
                            @if($slide->button_text && $slide->button_url)
                                <a href="{{ $slide->button_url }}" class="btn-gold">{{ $slide->button_text }} →</a>
                            @endif
                            <a href="{{ route('enquiry.create') }}" class="btn-outline-white">Book a Consultation</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if($sliders->count() > 1)
            <button type="button" onclick="cymSlideStep(-1)" aria-label="Previous slide"
                    class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-navy-950/75 border border-gold-400/50 text-white hover:bg-gold-500 hover:text-navy-950 flex items-center justify-center transition text-lg font-bold">
                ‹
            </button>
            <button type="button" onclick="cymSlideStep(1)" aria-label="Next slide"
                    class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-navy-950/75 border border-gold-400/50 text-white hover:bg-gold-500 hover:text-navy-950 flex items-center justify-center transition text-lg font-bold">
                ›
            </button>

            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
                @foreach($sliders as $idx => $slide)
                    <button type="button" onclick="cymGoToSlide({{ $idx }})" aria-label="Go to slide {{ $idx + 1 }}"
                            data-dot="{{ $idx }}"
                            class="cym-slide-dot h-2.5 rounded-full transition-all {{ $idx === 0 ? 'w-7 bg-gold-400' : 'w-2.5 bg-white/50 hover:bg-white/80' }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>
<script>
(function () {
    const slides = document.querySelectorAll('#cym-hero-slider .cym-slide');
    const dots = document.querySelectorAll('#cym-hero-slider .cym-slide-dot');
    if (slides.length <= 1) return;
    let current = 0;
    let timer = null;

    window.cymGoToSlide = function (index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((el, i) => {
            if (i === current) {
                el.classList.remove('hidden');
                el.classList.add('flex');
            } else {
                el.classList.remove('flex');
                el.classList.add('hidden');
            }
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('w-7', i === current);
            dot.classList.toggle('bg-gold-400', i === current);
            dot.classList.toggle('w-2.5', i !== current);
            dot.classList.toggle('bg-white/50', i !== current);
        });
    };

    window.cymSlideStep = function (delta) {
        window.cymGoToSlide(current + delta);
    };

    const startAuto = () => { timer = setInterval(() => window.cymSlideStep(1), 6000); };
    const stopAuto = () => { if (timer) clearInterval(timer); };
    const root = document.getElementById('cym-hero-slider');
    root.addEventListener('mouseenter', stopAuto);
    root.addEventListener('mouseleave', startAuto);
    startAuto();
})();
</script>
@else
<section class="bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 text-white py-20 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-12 gap-10 items-center">
        <div class="md:col-span-8 space-y-6">
            <span class="inline-block rounded-full border border-gold-500/40 bg-gold-500/10 px-3.5 py-1 text-xs font-semibold tracking-wider uppercase text-gold-400">
                CYM Legal Associates • Chavda • Yagnik • Modi
            </span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold leading-tight">
                {{ $page?->h1_heading ?: 'Your Trusted Partner for Legal Solutions & Global Immigration Support' }}
            </h1>
            <p class="text-stone-200 text-base sm:text-lg max-w-2xl leading-relaxed">
                {{ $page?->subtitle ?: 'Connecting People, Legal Professionals and International Opportunities Through Trusted Legal Assistance.' }}
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('enquiry.create') }}" class="btn-gold">Get Legal Assistance</a>
                <a href="{{ route('enquiry.create', ['service' => 'Legal Consultation']) }}" class="btn-outline-white">Book a Consultation</a>
                <a href="{{ route('advocate.register') }}" class="btn-outline-white border-gold-400 text-gold-400">Join Our Lawyer Network</a>
            </div>
        </div>
        <div class="md:col-span-4 bg-navy-800/80 border border-gold-500/40 rounded-xl p-6 space-y-5 text-center">
            <x-cym-logo theme="dark" class="w-full" />
            <div class="border-t border-navy-700 pt-4 text-left space-y-2 text-sm text-stone-200">
                <div>• Unique Enquiry &amp; Case ID Tracking</div>
                <div>• Chronological Daily Case Progress Updates</div>
                <div>• Verified Advocates Across Indian States</div>
                <div>• Private &amp; Encrypted Client Document Vault</div>
                <div>• International Immigration Documentation</div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Section 2: About Us -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-10 items-center">
        <div class="space-y-4">
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-900">{{ \App\Models\SiteSetting::homeAboutHeading() }}</h2>
            @if(!empty($page?->body_content))
                <div class="prose-legal text-sm sm:text-base">
                    {!! $page->safeBodyHtml() !!}
                </div>
            @else
                <p class="text-zinc-700 leading-relaxed">
                    CYM Legal Associates (Chavda • Yagnik • Modi) connects individuals, families, NRIs, and businesses with verified Indian advocates and international immigration documentation specialists. Our mission is to make legal assistance accessible, organized, transparent, and technology-driven.
                </p>
                <p class="text-zinc-600 text-sm leading-relaxed">
                    Through our unified CRM, Client Portal, and Lawyer Portal, every enquiry, court date, and document is handled with strict confidentiality and clear accountability.
                </p>
            @endif
            <a href="{{ route('website.page', 'about') }}" class="btn-navy">Explore Our Mission &amp; Vision</a>
        </div>
        <div id="cym-about-counters" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach(\App\Models\SiteSetting::homeStats() as $idx => $stat)
                <div class="card-legal border-t-4 {{ $idx === 1 || $idx === 2 ? 'border-t-gold-500' : 'border-t-navy-900' }}">
                    <div class="cym-counter text-2xl sm:text-3xl font-serif font-bold text-navy-900" data-target="{{ $stat['value'] }}">
                        {{ $stat['value'] }}
                    </div>
                    <div class="text-sm text-zinc-600 mt-1">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<script>
(function () {
    const container = document.getElementById('cym-about-counters');
    if (!container) return;
    const counters = container.querySelectorAll('.cym-counter');
    let animated = false;

    function animateCounter(el) {
        const raw = (el.dataset.target || el.textContent || '').trim();
        const match = raw.match(/^([^0-9]*)(\d+(?:\.\d+)?)(.*)$/);
        if (!match) return;
        const prefix = match[1] || '';
        const target = parseFloat(match[2]);
        const suffix = match[3] || '';
        const isFloat = match[2].includes('.');
        const duration = 1100;
        const start = performance.now();

        function step(now) {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;
            el.textContent = prefix + (isFloat ? current.toFixed(1) : Math.round(current)) + suffix;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = raw;
            }
        }
        el.textContent = prefix + '0' + suffix;
        requestAnimationFrame(step);
    }

    function runCounters() {
        if (animated) return;
        animated = true;
        counters.forEach(animateCounter);
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            if (entries.some(e => e.isIntersecting)) {
                runCounters();
                observer.disconnect();
            }
        }, { threshold: 0.25 });
        observer.observe(container);
    } else {
        runCounters();
    }
})();
</script>

<!-- Section 3: Our Expertise -->
<section class="py-16 bg-[#FAF8F3] border-y border-stone-200">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-gold-600">Practice Areas</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-950 mt-1">Our Expertise</h2>
                <p class="text-sm text-zinc-600 mt-1">Comprehensive domestic litigation, documentation, NRI coordination, and immigration support.</p>
            </div>
            <a href="{{ route('website.page', 'our-expertise') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-stone-300 bg-white px-4 py-2 text-xs sm:text-sm font-semibold text-navy-900 hover:border-gold-500 hover:text-gold-600 transition">
                View All Expertise →
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($expertiseServices as $idx => $service)
                @php
                    $isCatModel = $service instanceof \App\Models\ServiceCategory;
                    $cardTitle = $isCatModel ? $service->name : $service->title;
                    $cardDesc = $isCatModel ? $service->short_description : $service->subtitle;
                    $cardIcon = $isCatModel ? ($service->icon_key ?: $service->slug) : $service->slug;
                    $cardUrl = $isCatModel ? route('services.category.show', $service->slug) : route('website.page', $service->slug);
                @endphp
                <a href="{{ $cardUrl }}"
                   class="card-legal border-t-2 border-t-gold-500/80 hover:-translate-y-1 hover:border-gold-500 hover:shadow-lg transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div class="w-12 h-12 rounded-xl bg-navy-900 text-gold-400 border border-gold-500/30 flex items-center justify-center shadow-sm group-hover:bg-gold-500 group-hover:text-navy-950 transition-colors">
                                <x-service-icon :slug="$cardIcon" />
                            </div>
                            <span class="text-xs font-bold tracking-wider text-gold-600/75">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3 class="font-bold text-navy-950 text-base group-hover:text-gold-600 transition-colors">{{ $cardTitle }}</h3>
                        <p class="text-sm text-zinc-600 mt-2 leading-relaxed">{{ Str::limit($cardDesc, 100) }}</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-stone-100 flex items-center justify-between text-xs font-semibold text-navy-900 group-hover:text-gold-600">
                        <span>Explore Service</span>
                        <span class="transform group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 3B: What Makes Us Unique -->
@php $uniqueSection = \App\Models\SiteSetting::homeUniqueSection(); @endphp
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="max-w-3xl mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-600">Why Choose CYM</span>
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-950 mt-1">{{ $uniqueSection['heading'] }}</h2>
            <p class="text-sm sm:text-base text-zinc-600 mt-2">{{ $uniqueSection['subheading'] }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($uniqueSection['points'] as $idx => $point)
                <div class="card-legal border-l-4 border-l-gold-500 bg-[#FAF8F3]/60 space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-navy-900 text-gold-400 flex items-center justify-center text-xs font-bold">
                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 class="font-bold text-navy-950 text-base">{{ $point['title'] ?? '' }}</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed">{{ $point['description'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 4: Meet Our Team -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-900">Meet Our Team</h2>
                <p class="text-sm text-zinc-600 mt-1">Verified advocates and legal leadership committed to ethical representation.</p>
            </div>
            <a href="{{ route('lawyer.network') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Search Lawyer Directory →</a>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($team as $member)
                <div class="card-legal space-y-3">
                    <div class="flex items-center gap-4">
                        @php $memberPhoto = \App\Models\SiteSetting::mediaUrl($member->profile_photo_path); @endphp
                        @if($memberPhoto)
                            <img src="{{ $memberPhoto }}" alt="{{ $member->full_name }}" class="w-16 h-16 rounded-full object-cover border-2 border-gold-500">
                        @else
                            <div class="w-16 h-16 rounded-full bg-navy-900 text-gold-400 flex items-center justify-center font-serif font-bold text-xl border-2 border-gold-500">
                                {{ strtoupper(substr($member->full_name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <h3 class="font-bold text-navy-900">{{ $member->full_name }}</h3>
                            <p class="text-sm font-semibold text-gold-600">{{ $member->designation }}</p>
                            <p class="text-xs text-zinc-500">{{ $member->city }}@if($member->state || $member->country), {{ $member->state ?: $member->country }}@endif</p>
                        </div>
                    </div>
                    <div class="text-sm text-zinc-700 space-y-1 border-t border-stone-100 pt-3">
                        @if($member->educational_qualification)
                            <div><strong>Qualifications:</strong> {{ $member->educational_qualification }}</div>
                        @elseif($member->specialisation)
                            <div><strong>Specialisation:</strong> {{ $member->specialisation }}</div>
                        @endif
                        <div><strong>Bar Council:</strong> {{ $member->bar_council_enrollment_number }} ({{ $member->state_bar_council }})</div>
                        <div><strong>Practice Areas:</strong> {{ $member->primary_practice_area }}</div>
                        <div><strong>Experience:</strong> {{ $member->years_of_experience }} Years</div>
                        <div><strong>Languages:</strong> {{ $member->languages_known }}</div>
                        @if($member->professional_profile)
                            <p class="text-zinc-600 pt-1">{{ $member->professional_profile }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 5: International Support -->
@php $intlSection = \App\Models\SiteSetting::homeInternationalSupport(); @endphp
<section class="py-16 bg-navy-900 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-gold-400 mb-3">{{ $intlSection['heading'] }}</h2>
        <p class="text-sm text-stone-300 mb-8 max-w-2xl">{{ $intlSection['subheading'] }}</p>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4 text-center">
            @foreach($intlSection['countries'] as $item)
                @php
                    $rawSlug = ltrim((string) ($item['slug'] ?? 'immigration-services'), '/');
                    $countryHref = (str_starts_with($rawSlug, 'http://') || str_starts_with($rawSlug, 'https://')) ? $rawSlug : url('/' . $rawSlug);
                    $flagCode = strtolower((string) ($item['code'] ?? ''));
                @endphp
                <a href="{{ $countryHref }}" class="rounded-xl bg-navy-800 border border-gold-500/30 p-4 flex flex-col items-center justify-center gap-2.5 hover:border-gold-400 transition group">
                    @if($item['code'] === 'in')
                        <svg class="w-11 h-7 rounded shadow-sm ring-1 ring-white/20" viewBox="0 0 36 24" aria-hidden="true">
                            <rect width="36" height="8" fill="#FF9933"/>
                            <rect y="8" width="36" height="8" fill="#FFFFFF"/>
                            <rect y="16" width="36" height="8" fill="#138808"/>
                            <circle cx="18" cy="12" r="2.8" fill="none" stroke="#000080" stroke-width="0.9"/>
                            <circle cx="18" cy="12" r="0.7" fill="#000080"/>
                        </svg>
                    @elseif($item['code'] === 'pt')
                        <svg class="w-11 h-7 rounded shadow-sm ring-1 ring-white/20" viewBox="0 0 36 24" aria-hidden="true">
                            <rect width="14" height="24" fill="#006600"/>
                            <rect x="14" width="22" height="24" fill="#FF0000"/>
                            <circle cx="14" cy="12" r="4.2" fill="#FFCC00" stroke="#003399" stroke-width="0.8"/>
                        </svg>
                    @elseif($item['code'] === 'eu')
                        <svg class="w-11 h-7 rounded shadow-sm ring-1 ring-white/20" viewBox="0 0 36 24" aria-hidden="true">
                            <rect width="36" height="24" fill="#003399"/>
                            <circle cx="18" cy="6" r="0.9" fill="#FFCC00"/>
                            <circle cx="21" cy="6.8" r="0.9" fill="#FFCC00"/>
                            <circle cx="23.2" cy="9" r="0.9" fill="#FFCC00"/>
                            <circle cx="24" cy="12" r="0.9" fill="#FFCC00"/>
                            <circle cx="23.2" cy="15" r="0.9" fill="#FFCC00"/>
                            <circle cx="21" cy="17.2" r="0.9" fill="#FFCC00"/>
                            <circle cx="18" cy="18" r="0.9" fill="#FFCC00"/>
                            <circle cx="15" cy="17.2" r="0.9" fill="#FFCC00"/>
                            <circle cx="12.8" cy="15" r="0.9" fill="#FFCC00"/>
                            <circle cx="12" cy="12" r="0.9" fill="#FFCC00"/>
                            <circle cx="12.8" cy="9" r="0.9" fill="#FFCC00"/>
                            <circle cx="15" cy="6.8" r="0.9" fill="#FFCC00"/>
                        </svg>
                    @elseif($item['code'] === 'gb')
                        <svg class="w-11 h-7 rounded shadow-sm ring-1 ring-white/20" viewBox="0 0 36 24" aria-hidden="true">
                            <rect width="36" height="24" fill="#012169"/>
                            <path d="M0,0 L36,24 M36,0 L0,24" stroke="#FFFFFF" stroke-width="4"/>
                            <path d="M0,0 L36,24 M36,0 L0,24" stroke="#C8102E" stroke-width="2"/>
                            <path d="M18,0 V24 M0,12 H36" stroke="#FFFFFF" stroke-width="6.5"/>
                            <path d="M18,0 V24 M0,12 H36" stroke="#C8102E" stroke-width="3.8"/>
                        </svg>
                    @elseif($item['code'] === 'us')
                        <svg class="w-11 h-7 rounded shadow-sm ring-1 ring-white/20" viewBox="0 0 36 24" aria-hidden="true">
                            <rect width="36" height="24" fill="#FFFFFF"/>
                            <rect y="0" width="36" height="2" fill="#B22234"/>
                            <rect y="4" width="36" height="2" fill="#B22234"/>
                            <rect y="8" width="36" height="2" fill="#B22234"/>
                            <rect y="12" width="36" height="2" fill="#B22234"/>
                            <rect y="16" width="36" height="2" fill="#B22234"/>
                            <rect y="20" width="36" height="2" fill="#B22234"/>
                            <rect width="16" height="13" fill="#3C3B6E"/>
                            <circle cx="4" cy="3.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="8" cy="3.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="12" cy="3.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="6" cy="6.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="10" cy="6.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="4" cy="9.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="8" cy="9.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="12" cy="9.5" r="0.8" fill="#FFFFFF"/>
                        </svg>
                    @elseif($item['code'] === 'ca')
                        <svg class="w-11 h-7 rounded shadow-sm ring-1 ring-white/20" viewBox="0 0 36 24" aria-hidden="true">
                            <rect width="9" height="24" fill="#FF0000"/>
                            <rect x="9" width="18" height="24" fill="#FFFFFF"/>
                            <rect x="27" width="9" height="24" fill="#FF0000"/>
                            <path d="M18,5 L19.5,9.5 L23,8.5 L21,12 L23.5,14 L19,14.5 L18.5,18.5 H17.5 L17,14.5 L12.5,14 L15,12 L13,8.5 L16.5,9.5 Z" fill="#FF0000"/>
                        </svg>
                    @elseif($flagCode === 'au')
                        <svg class="w-11 h-7 rounded shadow-sm ring-1 ring-white/20" viewBox="0 0 36 24" aria-hidden="true">
                            <rect width="36" height="24" fill="#00008B"/>
                            <rect width="16" height="11" fill="#012169"/>
                            <path d="M0,0 L16,11 M16,0 L0,11" stroke="#FFFFFF" stroke-width="2"/>
                            <path d="M8,0 V11 M0,5.5 H16" stroke="#FFFFFF" stroke-width="3.2"/>
                            <path d="M8,0 V11 M0,5.5 H16" stroke="#C8102E" stroke-width="1.8"/>
                            <circle cx="8" cy="17" r="1.6" fill="#FFFFFF"/>
                            <circle cx="27" cy="6" r="1" fill="#FFFFFF"/>
                            <circle cx="31" cy="10" r="1" fill="#FFFFFF"/>
                            <circle cx="24" cy="12" r="1" fill="#FFFFFF"/>
                            <circle cx="28" cy="16" r="1" fill="#FFFFFF"/>
                        </svg>
                    @else
                        <div class="w-11 h-7 rounded bg-navy-950 border border-gold-500/40 flex items-center justify-center text-[11px] font-bold uppercase text-gold-400">
                            {{ strtoupper($flagCode ?: substr($item['name'] ?? 'GL', 0, 2)) }}
                        </div>
                    @endif
                    <div class="text-sm font-bold text-gold-400 group-hover:text-white transition">{{ $item['name'] }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 6: Success Stories -->
<section class="py-16 bg-[#FAF9F6]">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-900 mb-6">Success Stories</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($successStories as $story)
                <div class="card-legal border-l-4 border-l-gold-500">
                    <div class="text-xs font-semibold text-gold-600 uppercase">{{ $story->service_category }}</div>
                    <div class="prose-legal text-sm text-zinc-700 mt-2">{!! $story->safeQuoteHtml() !!}</div>
                    <div class="text-sm font-semibold text-navy-900 mt-3">{{ $story->client_name }}@if($story->client_location) — {{ $story->client_location }}@endif</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 7: Upcoming Seminars -->
<section class="py-16 bg-white border-y border-stone-200">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-900">Upcoming Seminars</h2>
            <a href="{{ route('seminars.index') }}" class="text-sm font-semibold text-navy-900 underline">All Seminars →</a>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @forelse($seminars as $seminar)
                <div class="card-legal flex flex-col justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-gold-600">{{ $seminar->seminar_date->format('d M Y') }} • {{ $seminar->seminar_time }} • {{ $seminar->mode }}</div>
                        <h3 class="font-bold text-navy-900 mt-1">{{ $seminar->title }}</h3>
                        <div class="text-sm text-zinc-600 mt-1">Speaker: {{ $seminar->speaker_name }}</div>
                    </div>
                    <a href="{{ route('seminars.show', $seminar) }}" class="btn-navy !text-xs w-fit">Register Now</a>
                </div>
            @empty
                <div class="col-span-full card-legal text-sm text-zinc-600">New legal awareness seminars will be announced shortly.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section 9: Client Testimonials -->
<section class="py-16 bg-[#FAF9F6]">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-900 mb-6">Client Testimonials</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($testimonials as $item)
                <div class="card-legal">
                    <div class="text-gold-500 text-sm mb-2">{{ str_repeat('★', $item->rating) }}</div>
                    <div class="prose-legal text-sm text-zinc-700">{!! $item->safeQuoteHtml() !!}</div>
                    <div class="mt-4 text-sm font-semibold text-navy-900">{{ $item->client_name }}</div>
                    <div class="text-xs text-zinc-500">{{ $item->client_location }} • {{ $item->service_category }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section 10: Contact & Enquiry -->
@php $homeContactSection = \App\Models\SiteSetting::homeContactSection(); @endphp
<section class="py-16 bg-navy-950 text-white">
    <div class="max-w-5xl mx-auto px-4 text-center space-y-5">
        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-gold-400">{{ $homeContactSection['heading'] }}</h2>
        <p class="text-sm text-stone-300 max-w-2xl mx-auto">
            {{ $homeContactSection['description'] }}
        </p>
        <div class="flex flex-wrap justify-center gap-4 text-sm">
            <span>Tel: {{ \App\Models\SiteSetting::firmPhone() }}</span>
            <span>Email: {{ \App\Models\SiteSetting::firmEmail() }}</span>
            <span>WhatsApp: {{ \App\Models\SiteSetting::firmWhatsapp() }}</span>
        </div>
        @php $homeAddr2 = \App\Models\SiteSetting::firmAddress2(); @endphp
        <div class="grid {{ $homeAddr2 !== '' ? 'sm:grid-cols-2' : 'max-w-xl mx-auto' }} gap-4 text-left text-xs text-stone-300 pt-2">
            <div class="rounded-lg border border-navy-800 bg-navy-900/70 p-4">
                <div class="text-gold-400 font-semibold uppercase tracking-wider mb-1">Office Address 1</div>
                <p class="leading-relaxed">{{ \App\Models\SiteSetting::firmAddress() }}</p>
            </div>
            @if($homeAddr2 !== '')
                <div class="rounded-lg border border-navy-800 bg-navy-900/70 p-4">
                    <div class="text-gold-400 font-semibold uppercase tracking-wider mb-1">Office Address 2</div>
                    <p class="leading-relaxed">{{ $homeAddr2 }}</p>
                </div>
            @endif
        </div>
        <div class="pt-2 flex flex-wrap justify-center gap-3">
            @php
                $primaryHref = str_starts_with($homeContactSection['primary_btn_url'], 'http') ? $homeContactSection['primary_btn_url'] : url('/' . ltrim($homeContactSection['primary_btn_url'], '/'));
                $secondaryHref = str_starts_with($homeContactSection['secondary_btn_url'], 'http') ? $homeContactSection['secondary_btn_url'] : url('/' . ltrim($homeContactSection['secondary_btn_url'], '/'));
            @endphp
            <a href="{{ $primaryHref }}" class="btn-gold">{{ $homeContactSection['primary_btn_text'] }}</a>
            <a href="{{ $secondaryHref }}" class="btn-outline-white">{{ $homeContactSection['secondary_btn_text'] }}</a>
        </div>
    </div>
</section>
@endsection
