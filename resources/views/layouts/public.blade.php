<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta_title', config('cyd.name') . ' | Chavda • Yagnik • Modi')</title>
    <meta name="description" content="@yield('meta_description', 'CYM Legal Associates (Chavda • Yagnik • Modi) - Complete legal services, international immigration support, advocate network, and transparent case tracking.')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    @if(config('cyd.seo.google_search_console'))
        <meta name="google-site-verification" content="{{ config('cyd.seo.google_search_console') }}">
    @endif
    <meta property="og:title" content="@yield('meta_title', config('cyd.name'))">
    <meta property="og:description" content="@yield('meta_description', config('cyd.tagline'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ \App\Models\SiteSetting::faviconUrl() }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-white text-zinc-800 font-sans text-[15px] leading-relaxed antialiased overflow-x-hidden">
@if(config('cyd.seo.google_tag_manager_id'))
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ config('cyd.seo.google_tag_manager_id') }}');</script>
@endif
@if(config('cyd.seo.google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('cyd.seo.google_analytics_id') }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ config('cyd.seo.google_analytics_id') }}');</script>
@endif

@php
    $firmPhone = \App\Models\SiteSetting::firmPhone();
    $firmWhatsapp = \App\Models\SiteSetting::firmWhatsapp();
    $firmEmail = \App\Models\SiteSetting::firmEmail();
    $firmAddress = \App\Models\SiteSetting::firmAddress();
    $firmAddress2 = \App\Models\SiteSetting::firmAddress2();
@endphp

<!-- Top Utility Bar -->
<div class="bg-navy-950 text-stone-200 text-[11px] sm:text-xs border-b border-navy-800">
    <div class="max-w-[1440px] mx-auto px-4 py-2 flex flex-wrap items-center justify-center sm:justify-between gap-x-4 gap-y-1.5 text-center sm:text-left">
        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-4 gap-y-1">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $firmPhone) }}" class="whitespace-nowrap hover:text-gold-400">{{ $firmPhone }}</a>
            <a href="mailto:{{ $firmEmail }}" class="break-all sm:break-normal hover:text-gold-400">{{ $firmEmail }}</a>
            <span class="hidden lg:inline text-gold-400">India • Portugal • Europe • UK • USA • Canada • Australia</span>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3">
            @auth
                <a href="{{ route(auth()->user()->primaryDashboardRoute()) }}"
                   title="Dashboard"
                   aria-label="Dashboard"
                   class="group relative inline-flex items-center gap-1.5 rounded-full border border-gold-500/40 bg-navy-900 px-2.5 py-1 text-gold-400 font-semibold hover:bg-gold-500 hover:text-navy-950 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z"/></svg>
                    <span class="hidden sm:inline">Dashboard</span>
                </a>
            @else
                <div class="inline-flex items-center gap-1.5 rounded-full border border-gold-500/40 bg-navy-900 px-3 py-1 text-stone-200">
                    <svg class="w-3.5 h-3.5 text-gold-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <a href="{{ route('signin') }}" class="font-semibold hover:text-gold-400 transition whitespace-nowrap">Sign In</a>
                    <span class="text-stone-500">/</span>
                    <a href="{{ route('signup') }}" class="font-semibold text-gold-400 hover:underline transition whitespace-nowrap">Sign Up</a>
                </div>
            @endauth
        </div>
    </div>
</div>

<!-- Main Navbar -->
@php
    $headerMenuItems = \App\Models\MenuItem::headerItems();
    if ($headerMenuItems->isEmpty()) {
        $headerMenuItems = collect([
            (object) ['label' => 'Home', 'url' => '/', 'open_in_new_tab' => false],
            (object) ['label' => 'About Us', 'url' => '/about', 'open_in_new_tab' => false],
            (object) ['label' => 'Legal Services', 'url' => '/legal-services', 'open_in_new_tab' => false],
            (object) ['label' => 'Immigration', 'url' => '/immigration-services', 'open_in_new_tab' => false],
            (object) ['label' => 'Sectors', 'url' => '/sectors', 'open_in_new_tab' => false],
            (object) ['label' => 'Lawyer Network', 'url' => '/lawyer-network', 'open_in_new_tab' => false],
            (object) ['label' => 'Seminars', 'url' => '/seminars-events', 'open_in_new_tab' => false],
            (object) ['label' => 'Blog & Updates', 'url' => '/blog-legal-updates', 'open_in_new_tab' => false],
            (object) ['label' => 'Careers', 'url' => '/careers', 'open_in_new_tab' => false],
        ]);
    }
    $navSectors = \Illuminate\Support\Facades\Schema::hasTable('sectors')
        ? \App\Models\Sector::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get()
        : collect();
@endphp
<header class="bg-white text-navy-950 shadow-sm sticky top-0 z-40 border-b-2 border-gold-500/40 relative">
    <div class="max-w-[1440px] mx-auto px-3 sm:px-5 xl:px-6 py-2 flex items-center justify-between gap-2.5 xl:gap-5">
        <a href="{{ route('home') }}" class="shrink-0 min-w-0 max-w-[78%] sm:max-w-[260px] xl:max-w-[260px]">
            <x-cym-logo theme="light" :compact="true" />
        </a>
        <nav class="hidden xl:flex flex-1 items-center justify-center gap-3.5 2xl:gap-5 text-[13px] 2xl:text-sm font-semibold text-navy-900 whitespace-nowrap">
            @foreach($headerMenuItems as $menuItem)
                @php
                    $href = method_exists($menuItem, 'resolvedUrl')
                        ? $menuItem->resolvedUrl()
                        : (str_starts_with($menuItem->url, 'http') ? $menuItem->url : url('/' . ltrim($menuItem->url, '/')));
                    $isSectorsMenu = strcasecmp(trim((string) $menuItem->label), 'Sectors') === 0
                        || str_ends_with(rtrim((string) $menuItem->url, '/'), '/sectors')
                        || trim((string) $menuItem->url, '/') === 'sectors';
                @endphp
                @if($isSectorsMenu && $navSectors->isNotEmpty())
                    <div class="group relative py-2 -my-2">
                        <a href="{{ $href }}"
                           @if($menuItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                           class="inline-flex items-center gap-1 hover:text-gold-600 transition whitespace-nowrap">
                            <span>{{ $menuItem->label }}</span>
                            <svg class="w-3.5 h-3.5 text-navy-700 group-hover:text-gold-600 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="hidden group-hover:block focus-within:block absolute left-1/2 -translate-x-1/2 top-full pt-2 z-50 w-[min(92vw,920px)]">
                            <div class="bg-[#2b2b2b] text-white shadow-2xl border-t-4 border-gold-500 rounded-b-lg px-7 py-6">
                                <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-7 gap-y-4">
                                    @foreach($navSectors as $navSector)
                                        <a href="{{ route('sectors.show', $navSector->slug) }}"
                                           class="block text-[11.5px] leading-snug font-medium uppercase tracking-wide text-stone-100 hover:text-gold-400 transition whitespace-normal">
                                            {{ $navSector->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ $href }}"
                       @if($menuItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                       class="hover:text-gold-600 transition whitespace-nowrap">{{ $menuItem->label }}</a>
                @endif
            @endforeach
        </nav>
        <div class="hidden xl:flex items-center shrink-0">
            <a href="{{ route('enquiry.create') }}" class="btn-gold !py-2.5 !px-4 !text-[13.5px] whitespace-nowrap">Book a Consultation</a>
        </div>
        <div class="flex xl:hidden items-center gap-2.5 shrink-0">
            <a href="{{ route('enquiry.create') }}" class="hidden sm:inline-flex btn-gold !py-2 !px-3.5 !text-xs whitespace-nowrap">Book Consultation</a>
            <button type="button" aria-label="Toggle Menu" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')" class="inline-flex items-center justify-center rounded-lg border border-stone-300 bg-stone-50 p-2.5 text-navy-950 hover:bg-stone-100 transition shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>
    <div id="mobile-nav" class="hidden xl:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-2 text-sm font-medium text-navy-900 max-h-[80vh] overflow-y-auto">
        @foreach($headerMenuItems as $menuItem)
            @php
                $href = method_exists($menuItem, 'resolvedUrl')
                    ? $menuItem->resolvedUrl()
                    : (str_starts_with($menuItem->url, 'http') ? $menuItem->url : url('/' . ltrim($menuItem->url, '/')));
                $isSectorsMobile = strcasecmp(trim((string) $menuItem->label), 'Sectors') === 0
                    || str_ends_with(rtrim((string) $menuItem->url, '/'), '/sectors')
                    || trim((string) $menuItem->url, '/') === 'sectors';
            @endphp
            @if($isSectorsMobile && $navSectors->isNotEmpty())
                <details class="border-b border-stone-100 py-1.5 group">
                    <summary class="flex items-center justify-between py-1 cursor-pointer list-none hover:text-gold-600">
                        <span>{{ $menuItem->label }}</span>
                        <svg class="w-4 h-4 text-stone-500 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="mt-2 mb-1 bg-[#2b2b2b] rounded-lg p-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <a href="{{ $href }}" class="sm:col-span-2 text-xs font-semibold uppercase tracking-wide text-gold-400 pb-1.5 border-b border-white/10">All {{ $menuItem->label }} &rarr;</a>
                        @foreach($navSectors as $navSector)
                            <a href="{{ route('sectors.show', $navSector->slug) }}" class="text-xs uppercase tracking-wide text-stone-200 hover:text-gold-400 py-0.5">{{ $navSector->name }}</a>
                        @endforeach
                    </div>
                </details>
            @else
                <a href="{{ $href }}"
                   @if($menuItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                   class="block py-2 border-b border-stone-100 last:border-0 hover:text-gold-600">{{ $menuItem->label }}</a>
            @endif
        @endforeach
        <a href="{{ route('advocate.register') }}" class="block py-2 text-gold-600 font-semibold">Join Our Lawyer Network</a>
        <a href="{{ route('enquiry.create') }}" class="btn-gold w-full mt-2">Book a Consultation</a>
    </div>
</header>

@if(session('status'))
    <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-900 px-4 py-3 text-sm text-center font-medium">
        {{ session('status') }}
    </div>
@endif
@if($errors->any())
    <div class="bg-rose-50 border-b border-rose-200 text-rose-900 px-4 py-3 text-sm">
        <div class="max-w-5xl mx-auto">
            <strong>Please review the following:</strong>
            <ul class="list-disc pl-5 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<main>
    @yield('content')
</main>

<!-- Professional Footer -->
<footer class="bg-navy-950 text-stone-300 mt-14 border-t-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
        <div class="space-y-3">
            <x-cym-logo theme="dark" :compact="false" class="max-w-[240px]" />
            <p class="text-stone-400 leading-relaxed pt-1 text-xs sm:text-sm">{{ config('cyd.tagline') }}</p>
            <div class="space-y-1.5 text-xs text-stone-300 leading-relaxed">
                <p><strong class="text-gold-400">Office 1:</strong> {{ $firmAddress }}</p>
                @if($firmAddress2 !== '')
                    <p><strong class="text-gold-400">Office 2:</strong> {{ $firmAddress2 }}</p>
                @endif
            </div>
            <p class="text-xs sm:text-sm">Tel: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $firmPhone) }}" class="hover:text-gold-400">{{ $firmPhone }}</a></p>
            <p class="text-xs sm:text-sm break-all sm:break-words">Email: <a href="mailto:{{ $firmEmail }}" class="hover:text-gold-400">{{ $firmEmail }}</a></p>
            @php $socialLinks = \App\Models\SiteSetting::socialLinks(); @endphp
            @if(!empty($socialLinks))
                <div class="pt-2 flex flex-wrap items-center gap-2">
                    @if(!empty($socialLinks['linkedin']))
                        <a href="{{ $socialLinks['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-navy-700 bg-navy-900 text-stone-200 hover:border-gold-500 hover:text-gold-400 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['facebook']))
                        <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-navy-700 bg-navy-900 text-stone-200 hover:border-gold-500 hover:text-gold-400 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10 10 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['instagram']))
                        <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-navy-700 bg-navy-900 text-stone-200 hover:border-gold-500 hover:text-gold-400 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2H16.2C19.4 2 22 4.6 22 7.8V16.2A5.8 5.8 0 0 1 16.2 22H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2M7.6 4A3.6 3.6 0 0 0 4 7.6V16.4C4 18.39 5.61 20 7.6 20H16.4A3.6 3.6 0 0 0 20 16.4V7.6C20 5.61 18.39 4 16.4 4H7.6M17.25 5.5A1.25 1.25 0 0 1 18.5 6.75A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75A1.25 1.25 0 0 1 17.25 5.5M12 7A5 5 0 0 1 17 12A5 5 0 0 1 12 17A5 5 0 0 1 7 12A5 5 0 0 1 12 7M12 9A3 3 0 0 0 9 12A3 3 0 0 0 12 15A3 3 0 0 0 15 12A3 3 0 0 0 12 9Z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['youtube']))
                        <a href="{{ $socialLinks['youtube'] }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-navy-700 bg-navy-900 text-stone-200 hover:border-gold-500 hover:text-gold-400 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M10,15L15.19,12L10,9V15M21.56,7.17C21.69,7.64 21.78,8.27 21.84,9.07C21.91,9.87 21.94,10.56 21.94,11.16L22,12C22,14.19 21.84,15.8 21.56,16.83C21.31,17.73 20.73,18.31 19.83,18.56C19.36,18.69 18.5,18.78 17.18,18.84C15.88,18.91 14.69,18.94 13.59,18.94L12,19C7.81,19 5.2,18.84 4.17,18.56C3.27,18.31 2.69,17.73 2.44,16.83C2.31,16.36 2.22,15.73 2.16,14.93C2.09,14.13 2.06,13.44 2.06,12.84L2,12C2,9.81 2.16,8.2 2.44,7.17C2.69,6.27 3.27,5.69 4.17,5.44C4.64,5.31 5.5,5.22 6.82,5.16C8.12,5.09 9.31,5.06 10.41,5.06L12,5C16.19,5 18.8,5.16 19.83,5.44C20.73,5.69 21.31,6.27 21.56,7.17Z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['x']))
                        <a href="{{ $socialLinks['x'] }}" target="_blank" rel="noopener noreferrer" aria-label="X" title="X"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-navy-700 bg-navy-900 text-stone-200 hover:border-gold-500 hover:text-gold-400 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['threads']))
                        <a href="{{ $socialLinks['threads'] }}" target="_blank" rel="noopener noreferrer" aria-label="Threads" title="Threads"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-navy-700 bg-navy-900 text-stone-200 hover:border-gold-500 hover:text-gold-400 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.017c.03-3.579.879-6.43 2.525-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098 1.677 1.29 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.589 12c.027 3.086.718 5.496 2.057 7.164 1.43 1.783 3.631 2.698 6.54 2.717 2.623-.02 4.358-.631 5.8-2.045 1.647-1.613 1.618-3.593 1.09-4.798-.31-.71-.873-1.3-1.634-1.75-.192 1.352-.622 2.446-1.284 3.272-.886 1.102-2.14 1.704-3.73 1.79-1.202.065-2.361-.218-3.259-.801-1.063-.689-1.685-1.74-1.752-2.964-.065-1.19.408-2.285 1.33-3.082.88-.76 2.119-1.207 3.583-1.291a13.853 13.853 0 013.02.142l-.126 1.974c-.914-.14-1.855-.167-2.773-.116-1.878.107-2.99.835-2.93 1.932.047.871.816 1.883 2.753 1.778 1.645-.09 2.681-1.019 2.912-3.226-.732-.243-1.564-.39-2.432-.413l.064-1.998c1.097.035 2.126.224 3.047.556.08-.65.075-1.32-.014-1.995l1.976-.273c.168 1.245.106 2.523-.177 3.719 1.097.694 1.894 1.651 2.313 2.838.798 2.263.52 5.017-1.787 7.277-1.81 1.774-4.01 2.559-7.136 2.58z"/></svg>
                        </a>
                    @endif
                    @if(!empty($socialLinks['telegram']))
                        <a href="{{ $socialLinks['telegram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Telegram" title="Telegram"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-navy-700 bg-navy-900 text-stone-200 hover:border-gold-500 hover:text-gold-400 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                        </a>
                    @endif
                </div>
            @endif
        </div>
        <div>
            <h4 class="text-white font-semibold pb-2 mb-3 border-b border-navy-800">{{ \App\Models\SiteSetting::footerColumnTitle(1) }}</h4>
            <ul class="space-y-1.5 text-sm">
                @forelse(\App\Models\MenuItem::itemsFor('footer_col_1') as $fItem)
                    <li><a href="{{ $fItem->resolvedUrl() }}" @if($fItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif class="hover:text-gold-400 transition">{{ $fItem->label }}</a></li>
                @empty
                    <li><a href="{{ route('website.page', 'family-law') }}" class="hover:text-gold-400">Family Law</a></li>
                    <li><a href="{{ route('website.page', 'criminal-law') }}" class="hover:text-gold-400">Criminal Law</a></li>
                    <li><a href="{{ route('website.page', 'civil-law') }}" class="hover:text-gold-400">Civil Law</a></li>
                    <li><a href="{{ route('website.page', 'property-revenue-matters') }}" class="hover:text-gold-400">Property &amp; Revenue Matters</a></li>
                    <li><a href="{{ route('website.page', 'fraud-financial-disputes') }}" class="hover:text-gold-400">Fraud &amp; Financial Disputes</a></li>
                    <li><a href="{{ route('website.page', 'nri-legal-services') }}" class="hover:text-gold-400">NRI Legal Services</a></li>
                    <li><a href="{{ route('website.page', 'legal-documentation') }}" class="hover:text-gold-400">Legal Documentation &amp; Notary</a></li>
                @endforelse
            </ul>
        </div>
        <div>
            <h4 class="text-white font-semibold pb-2 mb-3 border-b border-navy-800">{{ \App\Models\SiteSetting::footerColumnTitle(2) }}</h4>
            <ul class="space-y-1.5 text-sm">
                @forelse(\App\Models\MenuItem::itemsFor('footer_col_2') as $fItem)
                    <li><a href="{{ $fItem->resolvedUrl() }}" @if($fItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif class="hover:text-gold-400 transition">{{ $fItem->label }}</a></li>
                @empty
                    <li><a href="{{ route('website.page', 'immigration-services') }}" class="hover:text-gold-400">Immigration Services Overview</a></li>
                    <li><a href="{{ route('website.page', 'portugal-european-immigration') }}" class="hover:text-gold-400">Portugal &amp; European Immigration</a></li>
                    <li><a href="{{ route('website.page', 'uk-immigration-assistance') }}" class="hover:text-gold-400">UK Immigration Assistance</a></li>
                    <li><a href="{{ route('website.page', 'usa-immigration-assistance') }}" class="hover:text-gold-400">USA Immigration Assistance</a></li>
                    <li><a href="{{ route('website.page', 'canada-immigration-assistance') }}" class="hover:text-gold-400">Canada Immigration Assistance</a></li>
                    <li><a href="{{ route('website.page', 'australia-immigration-assistance') }}" class="hover:text-gold-400">Australia Immigration Assistance</a></li>
                @endforelse
            </ul>
        </div>
        <div>
            <h4 class="text-white font-semibold pb-2 mb-3 border-b border-navy-800">{{ \App\Models\SiteSetting::footerColumnTitle(3) }}</h4>
            <ul class="space-y-1.5 text-sm">
                @forelse(\App\Models\MenuItem::itemsFor('footer_col_3') as $fItem)
                    <li><a href="{{ $fItem->resolvedUrl() }}" @if($fItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif class="hover:text-gold-400 transition">{{ $fItem->label }}</a></li>
                @empty
                    <li><a href="{{ route('website.page', 'about-us') }}" class="hover:text-gold-400">About Us</a></li>
                    <li><a href="{{ route('website.page', 'founder-leadership') }}" class="hover:text-gold-400">Founders &amp; Leadership</a></li>
                    <li><a href="{{ route('sectors.index') }}" class="hover:text-gold-400">Industry Sectors</a></li>
                    <li><a href="{{ route('advocate.register') }}" class="hover:text-gold-400">Register as an Advocate</a></li>
                    <li><a href="{{ route('website.page', 'success-stories') }}" class="hover:text-gold-400">Success Stories / Case Studies</a></li>
                    <li><a href="{{ route('website.page', 'faq') }}" class="hover:text-gold-400">FAQ</a></li>
                    <li><a href="{{ route('website.page', 'privacy-policy') }}" class="hover:text-gold-400">Privacy Policy</a></li>
                    <li><a href="{{ route('website.page', 'terms-conditions') }}" class="hover:text-gold-400">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('website.page', 'disclaimer') }}" class="hover:text-gold-400">Disclaimer</a></li>
                    <li><a href="{{ route('careers') }}" class="hover:text-gold-400">Careers</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-gold-400">Contact Us</a></li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="border-t border-navy-800 py-4 px-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm text-stone-400">
            <div>&copy; {{ date('Y') }} CYM Legal Associates — Chavda • Yagnik • Modi ({{ config('cyd.domain') }}). All rights reserved.</div>
            <div class="flex flex-wrap items-center gap-4 text-xs">
                <a href="{{ route('website.page', 'privacy-policy') }}" class="hover:text-gold-400 transition">Privacy Policy</a>
                <a href="{{ route('website.page', 'terms-conditions') }}" class="hover:text-gold-400 transition">Terms &amp; Conditions</a>
                <a href="{{ route('website.page', 'disclaimer') }}" class="hover:text-gold-400 transition">Disclaimer</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<div class="fixed bottom-4 right-4 z-50">
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $firmWhatsapp) }}" target="_blank" rel="noopener"
       aria-label="Contact via WhatsApp"
       class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg hover:bg-emerald-500 transition">
        <span>WhatsApp</span>
    </a>
</div>

@php
    $disclaimerModal = \App\Models\SiteSetting::disclaimerConfig();
    $isAuthScreen = request()->routeIs('login', 'signin', 'client.login', 'lawyer.login', 'client.register', 'signup');
@endphp
@if($disclaimerModal['enabled'] && ! $isAuthScreen)
<div id="cym-disclaimer-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="cym-disclaimer-heading"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white text-zinc-800 w-full max-w-3xl rounded-xl shadow-2xl border-t-4 border-gold-500 p-6 sm:p-10 my-auto space-y-5">
        <h2 id="cym-disclaimer-heading" class="text-2xl sm:text-3xl font-serif font-bold text-[#9B2C2C] border-b border-stone-200 pb-3">
            {{ $disclaimerModal['title'] }}
        </h2>
        <div class="prose-legal text-sm sm:text-[15px] leading-relaxed text-zinc-700 max-h-[55vh] overflow-y-auto pr-1">
            {!! $disclaimerModal['content_html'] !!}
        </div>
        <div id="cym-disclaimer-declined-msg" class="hidden rounded-lg bg-rose-50 border border-rose-200 px-4 py-2.5 text-xs sm:text-sm text-rose-800">
            Access to this website requires confirming the Bar Council of India disclaimer. Please click "{{ $disclaimerModal['agree_text'] }}" to continue.
        </div>
        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
            <button type="button" id="cym-disclaimer-agree"
                    class="rounded border-2 border-[#9B2C2C] bg-white px-7 py-2.5 text-xs sm:text-sm font-bold tracking-wider uppercase text-[#9B2C2C] hover:bg-[#9B2C2C] hover:text-white transition">
                {{ $disclaimerModal['agree_text'] }}
            </button>
            <button type="button" id="cym-disclaimer-disagree"
                    class="rounded border-2 border-[#9B2C2C] bg-white px-7 py-2.5 text-xs sm:text-sm font-bold tracking-wider uppercase text-[#9B2C2C] hover:bg-stone-100 transition">
                {{ $disclaimerModal['disagree_text'] }}
            </button>
        </div>
    </div>
</div>
<script>
(function () {
    const STORAGE_KEY = 'cym_bci_disclaimer_accepted';
    const modal = document.getElementById('cym-disclaimer-modal');
    if (!modal) return;
    try {
        if (localStorage.getItem(STORAGE_KEY) !== '1') {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    } catch (e) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    document.getElementById('cym-disclaimer-agree')?.addEventListener('click', function () {
        try { localStorage.setItem(STORAGE_KEY, '1'); } catch (e) {}
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    document.getElementById('cym-disclaimer-disagree')?.addEventListener('click', function () {
        document.getElementById('cym-disclaimer-declined-msg')?.classList.remove('hidden');
    });
})();
</script>
@endif
<script>
(function () {
    if (!('IntersectionObserver' in window)) return;

    const sections = document.querySelectorAll('main > section');
    const staggerCards = document.querySelectorAll('main .card-legal, main section a.rounded-xl');

    sections.forEach((sec, idx) => {
        if (idx === 0) {
            sec.classList.add('cym-hero-animate');
            return;
        }
        sec.classList.add('cym-reveal');
    });

    staggerCards.forEach((card) => {
        const parentGrid = card.parentElement;
        const siblings = parentGrid ? Array.from(parentGrid.children) : [];
        const siblingIndex = Math.max(0, siblings.indexOf(card));
        card.style.transitionDelay = ((siblingIndex % 4) * 90) + 'ms';
        card.classList.add('cym-reveal');
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

    document.querySelectorAll('.cym-reveal').forEach((el) => observer.observe(el));
})();
</script>
</body>
</html>
