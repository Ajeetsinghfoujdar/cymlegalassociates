@extends('layouts.public')

@section('meta_title', $page->meta_title ?? $page->title ?? 'About Us | CYM Legal Associates')
@section('meta_description', $page->meta_description ?? $page->subtitle ?? '')
@section('canonical_url', $page->canonical_url ?? url()->current())

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => $page->schema_type ?? 'AboutPage',
    'name' => $page->title,
    'description' => $page->meta_description ?? $page->subtitle,
    'url' => url()->current(),
    'provider' => [
        '@type' => 'LegalService',
        'name' => 'CYM Legal Associates',
        'url' => url('/'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
@php
    $about = \App\Models\SiteSetting::aboutSections();
    $stats = \App\Models\SiteSetting::homeStats();
    $intl = \App\Models\SiteSetting::homeInternationalSupport();
    $advocatePhotos = \App\Models\Advocate::where('status', 'approved')
        ->whereNotNull('profile_photo_path')
        ->get(['full_name', 'profile_photo_path']);
    $serviceCategories = $serviceCategories ?? collect();
    $sectors = $sectors ?? collect();

    $uniqueImg = \App\Models\SiteSetting::mediaUrl($about['unique_image_path'] ?? null);
    $commitmentImg = \App\Models\SiteSetting::mediaUrl($about['commitment_image_path'] ?? null);
    $visionImg = \App\Models\SiteSetting::mediaUrl($about['vision_image_path'] ?? null);
@endphp

<!-- Editorial Hero Banner -->
<section class="bg-navy-950 text-white py-12 sm:py-16 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-5">
        <nav class="text-xs text-stone-300 flex flex-wrap items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-gold-400 transition">Home</a>
            <span>/</span>
            <span class="text-gold-400 font-semibold">About Us</span>
        </nav>
        <div class="max-w-4xl space-y-3">
            <div class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">CYM Legal Associates • Chavda • Yagnik • Modi</div>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold tracking-tight leading-tight">{{ $page->h1_heading ?: $page->title }}</h1>
            <p class="text-stone-200 text-base sm:text-lg leading-relaxed max-w-3xl">
                {{ $page->subtitle ?: 'A collegial, partner-led legal and cross-border advisory practice delivering disciplined advocacy, structured documentation, and transparent representation across India and international jurisdictions.' }}
            </p>
        </div>
        <!-- Sub-navigation jump strip (similar to editorial firm profile bar) -->
        <div class="pt-3 flex flex-wrap gap-2 text-xs font-semibold uppercase tracking-wide">
            <a href="#who-we-are" class="rounded-full bg-white/10 hover:bg-gold-500 hover:text-navy-950 px-4 py-1.5 transition">Who We Are</a>
            <a href="#leadership" class="rounded-full bg-white/10 hover:bg-gold-500 hover:text-navy-950 px-4 py-1.5 transition">Leadership</a>
            <a href="#management-structure" class="rounded-full bg-white/10 hover:bg-gold-500 hover:text-navy-950 px-4 py-1.5 transition">Management Structure</a>
            <a href="#why-unique" class="rounded-full bg-white/10 hover:bg-gold-500 hover:text-navy-950 px-4 py-1.5 transition">Why We Are Unique</a>
            <a href="#our-commitment" class="rounded-full bg-white/10 hover:bg-gold-500 hover:text-navy-950 px-4 py-1.5 transition">Our Commitment</a>
            <a href="#client-focus" class="rounded-full bg-white/10 hover:bg-gold-500 hover:text-navy-950 px-4 py-1.5 transition">Client Focus</a>
        </div>
    </div>
</section>

<!-- 1. Who We Are + Dynamic Highlights -->
<section id="who-we-are" class="py-12 sm:py-16 bg-white scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        <div class="lg:col-span-7 space-y-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">{{ $about['who_eyebrow'] }}</span>
                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-navy-950 mt-1.5 leading-snug">
                    {{ $about['who_heading'] }}
                </h2>
            </div>
            <div class="prose-legal text-[15px] sm:text-base text-zinc-700 leading-relaxed space-y-4">
                {!! $page->safeBodyHtml() !!}
            </div>
            @if(!empty($about['who_secondary_text']))
                <p class="text-[15px] sm:text-base text-zinc-700 leading-relaxed">
                    {{ $about['who_secondary_text'] }}
                </p>
            @endif
            <div class="pt-2 flex flex-wrap gap-3">
                <a href="{{ route('enquiry.create') }}" class="btn-gold">Consult Our Legal Team</a>
                <a href="{{ route('website.page', 'our-expertise') }}" class="btn-navy">Explore Practice Areas</a>
            </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="rounded-xl border border-stone-200 border-t-4 border-t-navy-900 bg-[#FAF8F3] p-5 space-y-1.5">
                <div class="text-3xl font-serif font-bold text-navy-950">{{ $stats[0]['value'] ?? (\App\Models\SiteSetting::dynamicServiceCount() . '+') }}</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gold-700">Services &amp; Sectors</div>
                <p class="text-xs text-zinc-600">Practice areas, documentation workflows, and industry verticals.</p>
            </div>
            <div class="rounded-xl border border-stone-200 border-t-4 border-t-gold-500 bg-[#FAF8F3] p-5 space-y-1.5">
                <div class="text-3xl font-serif font-bold text-navy-950">{{ $stats[1]['value'] ?? (count($intl['countries'] ?? []) . ' Jurisdictions') }}</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gold-700">Global Footprint</div>
                <p class="text-xs text-zinc-600">India &amp; international NRI / immigration coordination.</p>
            </div>
            <div class="rounded-xl border border-stone-200 border-t-4 border-t-gold-500 bg-[#FAF8F3] p-5 space-y-1.5">
                <div class="text-3xl font-serif font-bold text-navy-950">{{ \App\Models\SiteSetting::firmAddress2() !== '' ? '2 Offices' : 'Ahmedabad' }}</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gold-700">Institutional Presence</div>
                <p class="text-xs text-zinc-600">Centralized coordination across Ahmedabad &amp; partner chambers.</p>
            </div>
            <div class="rounded-xl border border-stone-200 border-t-4 border-t-navy-900 bg-[#FAF8F3] p-5 space-y-1.5">
                <div class="text-3xl font-serif font-bold text-navy-950">100%</div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gold-700">Structured Accountability</div>
                <p class="text-xs text-zinc-600">Case ID tracking, daily chronological logs &amp; private vaults.</p>
            </div>
        </div>
    </div>
</section>

<!-- 2. Our Leadership — Circular Portraits Row (JSA Law Style) -->
<section id="leadership" class="py-12 sm:py-16 bg-white border-t border-stone-200 scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-stone-200 pb-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">Founding Leadership</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-950 mt-1">Meet Our Founding Partners</h2>
                <p class="text-sm text-zinc-600 mt-1">Chavda • Yagnik • Modi — Partner-led stewardship uniting litigation advocacy, strategic advisory, and institutional governance.</p>
            </div>
            <a href="{{ route('enquiry.create') }}" class="btn-navy !text-xs">Consult Our Partners</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach(\App\Models\SiteSetting::foundingPartners() as $partner)
                @php
                    $rawPhotoPath = $partner['photo_path'] ?? null;
                    if (! $rawPhotoPath) {
                        $wordsAll = preg_split('/\s+/', trim(str_ireplace('Advocate', '', $partner['name']))) ?: [];
                        $lastName = end($wordsAll) ?: '';
                        $firstName = $wordsAll[0] ?? '';
                        $matchedAdv = $advocatePhotos->first(function ($a) use ($lastName, $firstName) {
                            $advName = strtolower((string) $a->full_name);
                            return ($lastName !== '' && str_contains($advName, strtolower($lastName)))
                                || ($firstName !== '' && str_contains($advName, strtolower($firstName)));
                        });
                        $rawPhotoPath = $matchedAdv?->profile_photo_path;
                    }
                    $photoUrl = \App\Models\SiteSetting::mediaUrl($rawPhotoPath);
                    $words = preg_split('/\s+/', trim(str_ireplace('Advocate', '', $partner['name'])));
                    $initials = strtoupper(substr($words[0] ?? 'C', 0, 1) . substr($words[1] ?? 'M', 0, 1));
                @endphp
                <article class="group text-center bg-[#FAF8F3] rounded-2xl border border-stone-200 border-t-4 border-t-gold-500 p-6 sm:p-7 hover:-translate-y-1 hover:shadow-lg transition-all duration-200 flex flex-col items-center">
                    <div class="w-36 h-36 sm:w-40 sm:h-40 rounded-full border-[3px] border-gold-500 p-1 bg-white shadow-md overflow-hidden flex items-center justify-center shrink-0 mb-5">
                        @if($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $partner['name'] }}" class="w-full h-full rounded-full object-cover object-top">
                        @else
                            <div class="w-full h-full rounded-full bg-gradient-to-br from-navy-950 to-navy-800 text-gold-400 flex items-center justify-center font-serif font-bold text-3xl">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>
                    <h3 class="font-serif font-bold text-navy-950 text-xl group-hover:text-gold-700 transition">{{ $partner['name'] }}</h3>
                    <div class="text-xs font-bold uppercase tracking-widest text-gold-600 mt-1">{{ $partner['designation'] }}</div>
                    @if(!empty($partner['experience']))
                        <div class="mt-3 inline-block rounded-full bg-white border border-stone-200 px-3.5 py-1 text-xs font-semibold text-navy-900">
                            {{ $partner['experience'] }}
                        </div>
                    @endif
                    <p class="text-sm text-zinc-600 leading-relaxed mt-4 pt-4 border-t border-stone-200/80">
                        {{ $partner['description'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. Management Structure (Full-Width Grey/Cream Band like JSA Law) -->
<section id="management-structure" class="py-12 sm:py-14 bg-[#F5F4F0] border-y border-stone-200 scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-4">
        @if(!empty($about['management_eyebrow']))
            <div class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">{{ $about['management_eyebrow'] }}</div>
        @endif
        <h2 class="text-3xl sm:text-4xl font-serif font-bold text-navy-950">{{ $about['management_heading'] }}</h2>
        <p class="text-[15px] sm:text-lg text-zinc-700 leading-relaxed max-w-6xl">
            {{ $about['management_body'] }}
        </p>
    </div>
</section>

<!-- 4. Why we are unique (Image Left, Text Right — Screenshot 2 Layout) -->
<section id="why-unique" class="py-12 sm:py-16 bg-white scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-6">
            @if($uniqueImg)
                <img src="{{ $uniqueImg }}" alt="{{ $about['unique_heading'] }}" class="w-full h-72 sm:h-80 object-cover rounded-xl shadow-md border border-stone-200">
            @else
                <div class="w-full h-72 sm:h-80 rounded-xl bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 border-b-4 border-gold-500 p-8 flex flex-col justify-between text-white shadow-md relative overflow-hidden">
                    <div class="absolute right-0 bottom-0 opacity-10">
                        <svg class="w-56 h-56 text-gold-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zm0 11.5L4.5 9.75v4.5L12 18l7.5-3.75v-4.5L12 13.5z"/></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">CYM Distinction</span>
                    <div class="space-y-2 relative z-10">
                        <div class="text-2xl sm:text-3xl font-serif font-bold">Institutional Depth.<br>Personal Partner Care.</div>
                        <p class="text-xs sm:text-sm text-stone-300 max-w-md">Partner-led representation paired with modern Case ID visibility across all offices.</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="lg:col-span-6 space-y-4">
            <h2 class="text-3xl sm:text-4xl font-serif font-bold text-navy-950">{{ $about['unique_heading'] }}</h2>
            <p class="text-[15px] sm:text-base text-zinc-700 leading-relaxed whitespace-pre-line">
                {{ $about['unique_body'] }}
            </p>
        </div>
    </div>
</section>

<!-- 5. Our Commitment (Text Left, Image Right — Screenshots 1 & 3 Layout) -->
<section id="our-commitment" class="py-12 sm:py-16 bg-[#FAF8F3] border-y border-stone-200 scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-6 space-y-4 order-2 lg:order-1">
            <h2 class="text-3xl sm:text-4xl font-serif font-bold text-navy-950">{{ $about['commitment_heading'] }}</h2>
            <p class="text-[15px] sm:text-base text-zinc-700 leading-relaxed whitespace-pre-line">
                {{ $about['commitment_body'] }}
            </p>
        </div>
        <div class="lg:col-span-6 order-1 lg:order-2">
            @if($commitmentImg)
                <img src="{{ $commitmentImg }}" alt="{{ $about['commitment_heading'] }}" class="w-full h-72 sm:h-80 object-cover rounded-xl shadow-md border border-stone-200">
            @else
                <div class="w-full h-72 sm:h-80 rounded-xl bg-gradient-to-tr from-[#23272F] via-navy-900 to-navy-950 border-t-4 border-gold-500 p-8 flex flex-col justify-between text-white shadow-md relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 opacity-10">
                        <svg class="w-56 h-56 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-7-9h14M5 12l2-5 2 5m6 0l2-5 2 5M3 21h18"/></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Ethics &amp; Pro Bono</span>
                    <div class="space-y-2 relative z-10">
                        <div class="text-2xl sm:text-3xl font-serif font-bold">Principled Counsel &amp;<br>Community Service</div>
                        <p class="text-xs sm:text-sm text-stone-300 max-w-md">Serving individuals, families, and society with fairness, integrity, and clarity.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- 6. We walk the talk (Image Left, Text Right — Screenshot 4 Layout) -->
<section id="we-walk-the-talk" class="py-12 sm:py-16 bg-white scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-6">
            @if($visionImg)
                <img src="{{ $visionImg }}" alt="{{ $about['vision_heading'] }}" class="w-full h-72 sm:h-80 object-cover rounded-xl shadow-md border border-stone-200">
            @else
                <div class="w-full h-72 sm:h-80 rounded-xl bg-gradient-to-br from-navy-900 via-slate-800 to-navy-950 border-b-4 border-gold-500 p-8 flex flex-col justify-between text-white shadow-md relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10">
                        <svg class="w-56 h-56 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Vision &amp; Core Values</span>
                    <div class="space-y-2 relative z-10">
                        <div class="text-2xl sm:text-3xl font-serif font-bold">Integrity. Teamwork.<br>Continuous Learning.</div>
                        <p class="text-xs sm:text-sm text-stone-300 max-w-md">Exceeding client expectations through rigorous preparation and transparent accountability.</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="lg:col-span-6 space-y-4">
            <h2 class="text-3xl sm:text-4xl font-serif font-bold text-navy-950">{{ $about['vision_heading'] }}</h2>
            <p class="text-[15px] sm:text-base text-zinc-700 leading-relaxed whitespace-pre-line">
                {{ $about['vision_body'] }}
            </p>
        </div>
    </div>
</section>

<!-- 7. Client Focus + 4 Horizontal Icon Pillars (Screenshots 5 & 6 Layout) -->
<section id="client-focus" class="py-12 sm:py-16 bg-white border-t border-stone-200 scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        <div class="space-y-4">
            <h2 class="text-3xl sm:text-4xl font-serif font-bold text-navy-950">{{ $about['client_focus_heading'] }}</h2>
            <p class="text-[15px] sm:text-lg text-zinc-700 leading-relaxed max-w-6xl whitespace-pre-line">
                {{ $about['client_focus_body'] }}
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 pt-4">
            @foreach(($about['pillars'] ?? []) as $pillar)
                @php
                    $pUrl = str_starts_with((string) ($pillar['url'] ?? ''), 'http')
                        ? $pillar['url']
                        : url('/' . ltrim((string) ($pillar['url'] ?? 'legal-services'), '/'));
                    $iconType = $pillar['icon'] ?? 'corporate';
                @endphp
                <a href="{{ $pUrl }}" class="group flex flex-col items-center text-center p-5 rounded-xl border border-stone-200/80 bg-[#FAF8F3] hover:bg-white hover:border-gold-500 hover:shadow-md transition-all duration-200">
                    <div class="w-16 h-16 rounded-2xl bg-navy-950/5 text-navy-900 group-hover:bg-gold-500 group-hover:text-navy-950 flex items-center justify-center mb-3 transition">
                        @if($iconType === 'finance')
                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/></svg>
                        @elseif($iconType === 'disputes')
                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-7-9h14M5 12l2-5 2 5m6 0l2-5 2 5M3 21h18"/></svg>
                        @elseif($iconType === 'sectors')
                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V9l6-3v15m8 0V11l-4-2m-6 4h2m-2 4h2m4-4h2m-2 4h2"/></svg>
                        @else
                            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M9 7h2m2 0h2m-6 4h2m2 0h2m-6 4h2m2 0h2"/></svg>
                        @endif
                    </div>
                    <h3 class="font-serif font-bold text-navy-950 text-lg group-hover:text-gold-700 transition">{{ $pillar['title'] }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 8. Institutional / Pan-India & Global Network Band (Screenshot 6 Bottom Band) -->
@if($about['partner_desk_enabled'] ?? true)
<section class="py-12 sm:py-14 bg-[#F5F4F0] border-t border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-4">
        <h2 class="text-3xl sm:text-4xl font-serif font-bold text-navy-950">{{ $about['partner_desk_heading'] }}</h2>
        <p class="text-[15px] sm:text-lg text-zinc-700 leading-relaxed max-w-6xl whitespace-pre-line">
            {{ $about['partner_desk_body'] }}
        </p>
    </div>
</section>
@endif

<!-- 9. Offices & International Jurisdictions Footer Desk -->
<section id="offices-jurisdictions" class="py-12 sm:py-16 bg-white border-t border-stone-200 scroll-mt-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 space-y-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">Practice Areas, Sectors &amp; Global Presence</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-950 mt-1">Practice Areas &amp; Industry Sectors</h2>
            </div>

            @if($serviceCategories->isNotEmpty())
                <div class="flex flex-wrap gap-2">
                    @foreach($serviceCategories as $cat)
                        <a href="{{ route('services.category.show', $cat->slug) }}" class="rounded-lg border border-stone-200 bg-[#FAF8F3] px-3 py-1.5 text-xs font-semibold text-navy-900 hover:border-gold-500 hover:text-gold-700 transition">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if($sectors->isNotEmpty())
                <div class="flex flex-wrap gap-1.5">
                    @foreach($sectors->take(12) as $sec)
                        <a href="{{ route('sectors.show', $sec->slug) }}" class="rounded-md bg-stone-100 hover:bg-navy-900 hover:text-white px-2.5 py-1 text-xs font-medium text-zinc-700 transition">
                            {{ $sec->name }}
                        </a>
                    @endforeach
                    <a href="{{ route('sectors.index') }}" class="rounded-md bg-gold-500/15 text-gold-800 hover:bg-gold-500 hover:text-navy-950 px-2.5 py-1 text-xs font-semibold transition">
                        View All {{ $sectors->count() }} Sectors &rarr;
                    </a>
                </div>
            @endif

            <div class="rounded-2xl border border-stone-200 bg-[#FAF8F3] p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-lg font-serif font-bold text-navy-950">International Support &amp; Jurisdictions</h3>
                    <span class="text-xs font-semibold text-gold-700">{{ count($intl['countries'] ?? []) }} Active Regions</span>
                </div>
                <div class="flex flex-wrap gap-3">
                    @foreach(($intl['countries'] ?? []) as $countryItem)
                        @php
                            $cName = is_array($countryItem) ? ($countryItem['name'] ?? '') : (string) $countryItem;
                            $cCode = is_array($countryItem) && !empty($countryItem['code']) ? strtolower($countryItem['code']) : \App\Models\SiteSetting::resolveCountryCode($cName);
                        @endphp
                        @if($cName !== '')
                            <span title="{{ $cName }}"
                                  aria-label="{{ $cName }}"
                                  data-country-flag="{{ $cCode }}"
                                  class="inline-flex items-center gap-2 rounded-full bg-white border border-stone-200 px-3 py-1.5 shadow-sm hover:border-gold-500 transition cursor-default">
                                <span class="inline-flex w-6 h-4 rounded-sm overflow-hidden border border-stone-200">
                                    <x-country-flag :code="$cCode" :label="$cName" />
                                </span>
                                <span class="text-xs font-semibold text-navy-900">{{ $cName }}</span>
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="lg:col-span-5">
            <div class="rounded-2xl bg-navy-950 text-white p-6 sm:p-8 border-t-4 border-t-gold-500 space-y-5 shadow-lg">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Connect With CYM</span>
                    <h3 class="text-2xl font-serif font-bold mt-1">Our Offices &amp; Consultation Desk</h3>
                </div>
                <div class="space-y-3 text-sm text-stone-200 border-t border-white/10 pt-4">
                    <div>
                        <div class="text-xs uppercase tracking-wider text-gold-400 font-semibold">Office 1</div>
                        <p class="text-xs sm:text-sm text-stone-200 mt-0.5">{{ \App\Models\SiteSetting::firmAddress() }}</p>
                    </div>
                    @if(\App\Models\SiteSetting::firmAddress2() !== '')
                        <div>
                            <div class="text-xs uppercase tracking-wider text-gold-400 font-semibold">Office 2</div>
                            <p class="text-xs sm:text-sm text-stone-200 mt-0.5">{{ \App\Models\SiteSetting::firmAddress2() }}</p>
                        </div>
                    @endif
                    <div class="pt-2 space-y-1">
                        <div><span class="text-gold-400 font-semibold">Phone:</span> {{ \App\Models\SiteSetting::firmPhone() }}</div>
                        <div><span class="text-gold-400 font-semibold">Email:</span> {{ \App\Models\SiteSetting::firmEmail() }}</div>
                    </div>
                </div>
                <div class="pt-2 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <a href="{{ route('enquiry.create', ['service' => 'General Legal Consultation']) }}" class="btn-gold text-center">Book a Consultation</a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::firmWhatsapp()) }}" target="_blank" rel="noopener noreferrer" class="btn-outline-white text-center">WhatsApp Assistance</a>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection
