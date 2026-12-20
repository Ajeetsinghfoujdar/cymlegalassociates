<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal | CYM Legal Associates')</title>
    <link rel="icon" type="image/svg+xml" href="{{ \App\Models\SiteSetting::faviconUrl() }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FA] text-zinc-800 font-sans text-[15px] leading-relaxed antialiased overflow-x-hidden">
<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Sidebar -->
    <aside class="w-full lg:w-64 xl:w-72 bg-navy-950 text-stone-200 flex-shrink-0 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto">
        <div class="p-3.5 sm:p-5 border-b border-navy-800 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="flex items-center min-w-0 max-w-[78%] sm:max-w-[260px] lg:max-w-full">
                <x-cym-logo theme="dark" :compact="true" />
            </a>
            <button type="button" aria-label="Toggle navigation menu" onclick="document.getElementById('portal-sidebar-nav').classList.toggle('hidden')" class="lg:hidden inline-flex items-center justify-center rounded-lg border border-navy-700 p-2 text-white hover:bg-navy-800 transition shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
        <nav id="portal-sidebar-nav" class="hidden lg:block p-4 space-y-1 text-sm font-medium border-b lg:border-b-0 border-navy-800">
            @if(auth()->user()->isAdminStaff())
                <a href="{{ route('admin.dashboard') }}" title="Overall CRM counts, court dates, and recent enquiries" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-gold-400' : '' }}">
                    <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z"/></svg>
                    <span>Dashboard Overview</span>
                </a>
                @if(auth()->user()->hasPermission('enquiries.manage') || auth()->user()->hasPermission('leads.manage'))
                    @php($unopenedEnquiriesCount = \App\Models\Enquiry::unopenedCount())
                    <a href="{{ route('admin.enquiries.index') }}"
                       title="Incoming consultation/contact enquiries & pre-client lead follow-up stages"
                       class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.enquiries.*', 'admin.leads.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Enquiries &amp; Leads</span>
                        <span title="Enquiries come from Consultation, Contact &amp; Service forms. Leads track follow-up until converted to Client." class="text-stone-400 hover:text-gold-400 text-[11px] leading-none">ⓘ</span>
                        <span id="sidebar-unopened-enquiries-badge" title="Not Opened Enquiries" class="ml-auto inline-flex items-center justify-center rounded-full bg-gold-500 text-navy-950 px-2 py-0.5 text-[11px] font-bold leading-none {{ $unopenedEnquiriesCount > 0 ? '' : 'hidden' }}">{{ $unopenedEnquiriesCount }}</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('clients.manage'))
                    @php($pendingClientsCount = \App\Models\Client::pendingApprovalCount())
                    <a href="{{ route('admin.clients.index', $pendingClientsCount > 0 ? ['scope' => 'pending'] : []) }}"
                       title="Converted &amp; onboarded clients with active legal cases and portal access"
                       class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.clients.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Clients</span>
                        <span title="Shows converted clients and pending client sign-ups awaiting approval" class="text-stone-400 hover:text-gold-400 text-[11px] leading-none">ⓘ</span>
                        <span id="sidebar-pending-clients-badge" title="Pending Client Approvals" class="ml-auto inline-flex items-center justify-center rounded-full bg-gold-500 text-navy-950 px-2 py-0.5 text-[11px] font-bold leading-none {{ $pendingClientsCount > 0 ? '' : 'hidden' }}">{{ $pendingClientsCount }}</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('cases.manage'))
                    <a href="{{ route('admin.cases.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.cases.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Case Management</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('lawyers.manage'))
                    @php($pendingLawyersCount = \App\Models\Advocate::where('status', 'pending')->count())
                    <a href="{{ route('admin.lawyers.index', $pendingLawyersCount > 0 ? ['status' => 'pending'] : []) }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.lawyers.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                        <span>Lawyer Management</span>
                        @if($pendingLawyersCount > 0)
                            <span title="Pending Lawyer Verifications" class="ml-auto inline-flex items-center justify-center rounded-full bg-gold-500 text-navy-950 px-2 py-0.5 text-[11px] font-bold leading-none">{{ $pendingLawyersCount }}</span>
                        @endif
                    </a>
                @endif
                @if(auth()->user()->hasPermission('appointments.manage'))
                    <a href="{{ route('admin.appointments.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.appointments.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Appointments</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('tasks.manage'))
                    <a href="{{ route('admin.tasks.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.tasks.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span>Tasks</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('seminars.manage'))
                    <a href="{{ route('admin.seminars.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.seminars.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                        <span>Seminars &amp; Events</span>
                    </a>
                @endif
                @php($newCareersCount = \App\Models\CareerApplication::where('status', 'new')->count())
                <a href="{{ route('admin.careers.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.careers.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                    <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2M4 10h16v9a2 2 0 01-2 2H6a2 2 0 01-2-2v-9z"/></svg>
                    <span>Careers</span>
                    @if($newCareersCount > 0)
                        <span class="ml-auto inline-flex items-center justify-center rounded-full bg-gold-500 text-navy-950 px-2 py-0.5 text-[11px] font-bold leading-none">{{ $newCareersCount }}</span>
                    @endif
                </a>
                @if(auth()->user()->hasPermission('reports.view'))
                    <a href="{{ route('admin.reports') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.reports') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Reports &amp; Analytics</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('seo.manage') || auth()->user()->hasPermission('cms.manage'))
                    <div class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-stone-400">Content Management</div>
                    <a href="{{ route('admin.seo-cms.index', ['tab' => 'core']) }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.seo-cms.*') && request('tab', 'core') === 'core' ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Pages</span>
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.services.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Services</span>
                    </a>
                    <a href="{{ route('admin.sectors.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.sectors.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Sectors</span>
                    </a>
                    <a href="{{ route('admin.seo-cms.index', ['tab' => 'immigration']) }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.seo-cms.*') && request('tab') === 'immigration' ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Immigration Pages</span>
                    </a>
                    <a href="{{ route('admin.blogs.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.blogs.*', 'admin.seo-cms.blogs.*') || (request()->routeIs('admin.seo-cms.*') && request('tab') === 'posts') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span>Blog &amp; News Posts</span>
                    </a>
                    <a href="{{ route('admin.sliders.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.sliders.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Home Sliders</span>
                    </a>
                    <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.testimonials.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        <span>Stories &amp; Testimonials</span>
                    </a>

                    <div class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-stone-400">Appearance</div>
                    <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.menus.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                        <span>Menus</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('users.manage') || auth()->user()->hasPermission('roles.manage'))
                    <a href="{{ route('admin.users-roles.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.users-roles.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        <span>Users &amp; Permissions</span>
                    </a>
                @endif
                @if(auth()->user()->hasPermission('audit.view'))
                    <a href="{{ route('admin.security-logs.index') }}" class="flex items-center gap-2.5 rounded px-3 py-2 hover:bg-navy-800 {{ request()->routeIs('admin.security-logs.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                        <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Security, Audit &amp; Logs</span>
                    </a>
                @endif
            @endif

            @if(auth()->user()->hasAnyRole(['registered_lawyer', 'advocate', 'senior_advocate', 'super_admin']))
                <div class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-stone-400">Lawyer Portal</div>
                <a href="{{ route('lawyer.dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 hover:bg-navy-800 {{ request()->routeIs('lawyer.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                    <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Advocate Workspace</span>
                </a>
            @endif

            @if(auth()->user()->hasAnyRole(['client', 'super_admin']))
                <div class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-stone-400">Client Portal</div>
                <a href="{{ route('client.dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 hover:bg-navy-800 {{ request()->routeIs('client.*') ? 'bg-navy-800 text-gold-400' : '' }}">
                    <svg class="w-4 h-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    <span>My Cases &amp; Updates</span>
                </a>
            @endif
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-stone-200 px-4 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl sm:text-2xl font-serif font-bold text-navy-900">@yield('heading', 'Dashboard')</h1>
            <div class="flex flex-wrap items-center gap-2.5 text-sm text-zinc-600">
                @if(auth()->user()->isAdminStaff())
                    @php($headerUnopenedEnquiries = auth()->user()->hasPermission('enquiries.manage') ? \App\Models\Enquiry::unopenedCount() : 0)
                    @php($headerPendingClients = auth()->user()->hasPermission('clients.manage') ? \App\Models\Client::pendingApprovalCount() : 0)
                    @php($headerPendingLawyers = auth()->user()->hasPermission('lawyers.manage') ? \App\Models\Advocate::where('status', 'pending')->count() : 0)
                    @if($headerPendingClients > 0)
                        <a href="{{ route('admin.clients.index', ['scope' => 'pending']) }}"
                           class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-900 hover:bg-amber-100 transition">
                            <span>Client Approvals:</span>
                            <span class="rounded-full bg-amber-200 px-1.5 py-0.5 text-[11px] font-bold">{{ $headerPendingClients }}</span>
                        </a>
                    @endif
                    @if($headerUnopenedEnquiries > 0)
                        <a href="{{ route('admin.enquiries.index', ['open_state' => 'unopened']) }}"
                           class="inline-flex items-center gap-1.5 rounded-full border border-gold-500/50 bg-[#FAF8F3] px-3 py-1 text-xs font-semibold text-navy-900 hover:bg-stone-100 transition">
                            <span>Not Open Enquiries:</span>
                            <span class="rounded-full bg-gold-500 text-navy-950 px-1.5 py-0.5 text-[11px] font-bold">{{ $headerUnopenedEnquiries }}</span>
                        </a>
                    @endif
                    @if($headerPendingLawyers > 0)
                        <a href="{{ route('admin.lawyers.index', ['status' => 'pending']) }}"
                           class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-slate-50 px-3 py-1 text-xs font-semibold text-navy-900 hover:bg-slate-100 transition">
                            <span>Pending Advocates:</span>
                            <span class="rounded-full bg-navy-900 text-gold-400 px-1.5 py-0.5 text-[11px] font-bold">{{ $headerPendingLawyers }}</span>
                        </a>
                    @endif
                    <a href="{{ route('admin.profile.edit') }}" class="rounded-lg border border-stone-300 bg-stone-50 px-3.5 py-1.5 text-xs font-semibold text-navy-900 hover:bg-stone-100 transition">
                        Profile
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg bg-navy-900 px-3.5 py-1.5 text-xs font-semibold text-gold-400 hover:bg-navy-800 transition">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <div class="p-4 sm:p-8 space-y-6 flex-1 min-w-0">
            @if(session('status'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-900">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
