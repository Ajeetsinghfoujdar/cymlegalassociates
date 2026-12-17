@extends('layouts.portal')

@section('title', 'Enquiries & Leads | CYM CRM')
@section('heading', 'Enquiries & Lead Pipeline')

@section('content')
@php
    $activeTab = $activeTab ?? 'enquiries';
    $priorityBadge = static function (string $priority): string {
        return match ($priority) {
            'urgent' => 'bg-red-100 text-red-800 border-red-200',
            'high' => 'bg-amber-100 text-amber-800 border-amber-200',
            'low' => 'bg-slate-100 text-slate-600 border-slate-200',
            default => 'bg-blue-50 text-blue-800 border-blue-200',
        };
    };
    $statusLabel = static fn (string $st): string => ucwords(str_replace('_', ' ', $st));
@endphp

<!-- Primary Module Tabs (Enquiries Inbox + Lead Pipeline) & Menu Info Icon -->
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2 text-sm">
        <a href="{{ route('admin.enquiries.index', ['tab' => 'enquiries']) }}"
           class="inline-flex items-center gap-2 rounded-lg px-4 py-2 font-semibold transition {{ $activeTab === 'enquiries' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <span>Enquiries Inbox</span>
            <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $activeTab === 'enquiries' ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $totalEnquiriesCount }}</span>
        </a>

        <a href="{{ route('admin.enquiries.index', ['tab' => 'leads']) }}"
           class="inline-flex items-center gap-2 rounded-lg px-4 py-2 font-semibold transition {{ $activeTab === 'leads' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <span>Lead Pipeline</span>
            <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $activeTab === 'leads' ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $totalLeadsCount ?? 0 }}</span>
        </a>

        <button type="button"
                onclick="document.getElementById('enquiriesInfoBox').classList.toggle('hidden')"
                class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-900 hover:bg-blue-100 transition"
                title="Click to see what data appears in Enquiries &amp; Leads">
            <svg class="w-4 h-4 text-blue-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Menu Info</span>
        </button>
    </div>

    @if(auth()->user()->hasPermission('reports.view'))
        <a href="{{ route('admin.export', 'enquiries') }}" class="btn-gold !py-2 !px-3.5 !text-xs inline-flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            <span>Export CSV</span>
        </a>
    @endif
</div>

<!-- Expandable Menu Info Guide -->
<div id="enquiriesInfoBox" class="hidden rounded-xl border border-blue-200 bg-blue-50/70 p-4 text-xs sm:text-sm text-slate-700 space-y-1.5">
    <div class="font-bold text-navy-900 flex items-center gap-1.5">
        <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>How Enquiries &amp; Leads Work</span>
    </div>
    <ul class="list-disc pl-5 space-y-1 text-xs text-slate-600 leading-relaxed">
        <li><strong>Where Data Comes From:</strong> Every submission from <em>Book a Consultation</em>, <em>Contact Us</em>, and <em>Service Sub-Category / Service Popups</em> arrives in <strong>Enquiries Inbox</strong> (`Not Open` badge until opened) and automatically creates a follow-up entry in <strong>Lead Pipeline</strong>.</li>
        <li><strong>Lead Pipeline Tab:</strong> Track pre-client follow-up stages (<em>New → Contacted → Qualified → Proposal Sent → Converted / Lost</em>).</li>
        <li><strong>Moving to Clients:</strong> Click <strong>Open</strong> to review full details, then click <strong>Convert to Case</strong> once confirmed—that creates their <strong>Client</strong> record, Legal Case, and Client Portal login automatically.</li>
    </ul>
</div>

@if($activeTab === 'enquiries')
<!-- Unified Summary Tabs & Filter Bar -->
<div class="card-legal !p-4 sm:!p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-3.5 border-b border-slate-100">
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.enquiries.index', ['tab' => 'enquiries']) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 transition {{ !request('open_state') ? 'bg-navy-900 text-white border-navy-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>All Enquiries</span>
                <span class="rounded-full px-1.5 py-0.5 text-[11px] {{ !request('open_state') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $totalEnquiriesCount }}</span>
            </a>

            <a href="{{ route('admin.enquiries.index', ['tab' => 'enquiries', 'open_state' => 'unopened']) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 transition {{ request('open_state') === 'unopened' ? 'bg-amber-600 text-white border-amber-600 shadow-sm' : 'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Not Open</span>
                <span id="enquiries-unopened-count" class="rounded-full px-1.5 py-0.5 text-[11px] font-bold {{ request('open_state') === 'unopened' ? 'bg-white/25 text-white' : 'bg-amber-200/80 text-amber-950' }}">{{ $unopenedCount }}</span>
            </a>

            <a href="{{ route('admin.enquiries.index', ['tab' => 'enquiries', 'open_state' => 'opened']) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 transition {{ request('open_state') === 'opened' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/></svg>
                <span>Opened</span>
            </a>
        </div>
    </div>

    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 text-sm">
        <input type="hidden" name="tab" value="enquiries">
        <div class="relative sm:col-span-2 lg:col-span-5">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search ID, client name, email, service..." class="w-full rounded-lg border border-slate-300 pl-9 pr-3 py-2 text-sm focus:border-navy-800 focus:outline-none">
        </div>
        <div class="lg:col-span-3">
            <select name="open_state" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-navy-800 focus:outline-none">
                <option value="">All (Open &amp; Not Open)</option>
                <option value="unopened" {{ request('open_state') === 'unopened' ? 'selected' : '' }}>Not Open ({{ $unopenedCount }})</option>
                <option value="opened" {{ request('open_state') === 'opened' ? 'selected' : '' }}>Opened</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-navy-800 focus:outline-none">
                <option value="">All Statuses</option>
                @foreach(['new','in_review','contacted','qualified','converted','closed'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $statusLabel($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit" class="btn-navy flex-1 !py-2 !px-3 !text-xs inline-flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                <span>Filter</span>
            </button>
            @if(request()->hasAny(['q', 'status', 'open_state', 'priority']))
                <a href="{{ route('admin.enquiries.index') }}" title="Reset Filters" class="rounded-lg border border-slate-300 px-2.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>
</div>

@php
    $preparedEnquiries = $enquiries->map(function ($enq) {
        return [
            'model' => $enq,
            'isUnopened' => $enq->isUnopened(),
            'details' => [
                'id' => $enq->id,
                'open_url' => route('admin.enquiries.open', $enq),
                'code' => $enq->enquiry_code,
                'full_name' => $enq->full_name,
                'email' => $enq->email,
                'whatsapp' => $enq->whatsapp_number,
                'alt_phone' => $enq->alternative_contact_number ?: '—',
                'location' => trim(collect([$enq->city, $enq->state, $enq->country])->filter()->implode(', ')),
                'address' => $enq->complete_address ?: '—',
                'service' => $enq->service_required,
                'category' => $enq->enquiry_category ?: '—',
                'description' => $enq->description ?: 'No additional notes provided.',
                'contact_method' => $enq->preferred_contact_method ?: '—',
                'language' => $enq->preferred_language ?: 'English',
                'status' => $enq->status,
                'priority' => strtoupper($enq->priority),
                'submitted_at' => $enq->created_at?->format('d M Y, h:i A') ?? '—',
                'doc_url' => $enq->document_path ? route('private.enquiry-document', $enq) : null,
                'is_unopened' => $enq->isUnopened(),
            ],
        ];
    });
@endphp

<!-- Desktop Professional Table -->
<div class="hidden lg:block card-legal !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50/90 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="py-3.5 pl-5 pr-3">Enquiry &amp; State</th>
                    <th class="py-3.5 px-3">Client Details</th>
                    <th class="py-3.5 px-3">Service &amp; Priority</th>
                    <th class="py-3.5 px-3">Status &amp; Assignment</th>
                    <th class="py-3.5 pl-3 pr-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($preparedEnquiries as $item)
                    @php($enq = $item['model'])
                    @php($isUnopened = $item['isUnopened'])
                    <tr data-enquiry-row="{{ $enq->id }}" class="align-top transition hover:bg-slate-50/80 {{ $isUnopened ? 'bg-amber-50/50' : 'bg-white' }}">
                        <td class="py-4 pl-5 pr-3 whitespace-nowrap">
                            <div class="font-bold text-navy-900 tracking-tight">{{ $enq->enquiry_code }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $enq->created_at?->format('d M Y, h:i A') }}</div>
                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                @if($isUnopened)
                                    <span data-unopened-badge class="inline-flex items-center gap-1 rounded-full bg-amber-100 border border-amber-200 text-amber-800 px-2 py-0.5 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                        Not Open
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 text-slate-600 px-2 py-0.5 text-[11px] font-medium">
                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        Opened
                                    </span>
                                @endif
                            </div>
                            @if($enq->document_path)
                                <div class="mt-2">
                                    <a href="{{ route('private.enquiry-document', $enq) }}" class="inline-flex items-center gap-1 text-xs font-medium text-gold-700 hover:underline">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        Attachment
                                    </a>
                                </div>
                            @endif
                        </td>

                        <td class="py-4 px-3">
                            <div class="font-semibold text-navy-900">{{ $enq->full_name }}</div>
                            <div class="mt-1 space-y-0.5 text-xs text-slate-600">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span class="truncate max-w-[210px]">{{ $enq->email }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span>{{ $enq->whatsapp_number }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-slate-500">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ $enq->city }}, {{ $enq->state }} ({{ $enq->country }})</span>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-3">
                            <div class="font-semibold text-navy-900">{{ $enq->service_required }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $enq->enquiry_category ?: 'General Enquiry' }}</div>
                            <div class="mt-2">
                                <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide {{ $priorityBadge($enq->priority) }}">
                                    {{ $enq->priority }}
                                </span>
                            </div>
                        </td>

                        <td class="py-4 px-3">
                            <form method="POST" action="{{ route('admin.enquiries.update', $enq) }}" class="space-y-1.5 min-w-[235px]">
                                @csrf @method('PATCH')
                                <div class="grid grid-cols-2 gap-1.5">
                                    <select name="status" aria-label="Status" class="w-full rounded-md border border-slate-300 bg-white px-2 py-1 text-xs font-medium text-slate-700 focus:border-navy-800 focus:outline-none">
                                        @foreach(['new','in_review','contacted','qualified','converted','closed'] as $st)
                                            <option value="{{ $st }}" {{ $enq->status === $st ? 'selected' : '' }}>{{ $statusLabel($st) }}</option>
                                        @endforeach
                                    </select>
                                    <select name="priority" aria-label="Priority" class="w-full rounded-md border border-slate-300 bg-white px-2 py-1 text-xs font-medium text-slate-700 focus:border-navy-800 focus:outline-none">
                                        @foreach(['low','normal','high','urgent'] as $pr)
                                            <option value="{{ $pr }}" {{ $enq->priority === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <select name="assigned_to" aria-label="Assigned Staff" class="flex-1 min-w-0 rounded-md border border-slate-300 bg-white px-2 py-1 text-xs text-slate-700 focus:border-navy-800 focus:outline-none">
                                        <option value="">Unassigned</option>
                                        @foreach($staffUsers as $stUser)
                                            <option value="{{ $stUser->id }}" {{ $enq->assigned_to === $stUser->id ? 'selected' : '' }}>{{ $stUser->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-navy !py-1 !px-2.5 !text-xs inline-flex items-center gap-1 whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Save</span>
                                    </button>
                                </div>
                            </form>
                        </td>

                        <td class="py-4 pl-3 pr-5 text-right whitespace-nowrap">
                            <div class="inline-flex flex-col items-end gap-1.5">
                                <button type="button"
                                        onclick='openEnquiryModal(@json($item["details"]))'
                                        class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Open</span>
                                </button>
                                @if(! $enq->client_id)
                                    <form method="POST" action="{{ route('admin.enquiries.convert', $enq) }}">
                                        @csrf
                                        <button type="submit" title="Convert to Client & Case" class="btn-gold !py-1.5 !px-3 !text-xs inline-flex items-center gap-1.5 whitespace-nowrap">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                            <span>Convert to Case</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Converted</span>
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">No enquiries matched your filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($enquiries->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100">{{ $enquiries->links() }}</div>
    @endif
</div>

<!-- Tablet & Mobile Responsive Card List -->
<div class="lg:hidden space-y-3">
    @forelse($preparedEnquiries as $item)
        @php($enq = $item['model'])
        @php($isUnopened = $item['isUnopened'])
        <div data-enquiry-row="{{ $enq->id }}" class="card-legal !p-4 space-y-3 {{ $isUnopened ? '!bg-amber-50/50 border-amber-200' : '' }}">
            <div class="flex flex-wrap items-start justify-between gap-2 pb-2.5 border-b border-slate-100">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-navy-900">{{ $enq->enquiry_code }}</span>
                        @if($isUnopened)
                            <span data-unopened-badge class="inline-flex items-center gap-1 rounded-full bg-amber-100 border border-amber-200 text-amber-800 px-2 py-0.5 text-[11px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                Not Open
                            </span>
                        @endif
                        <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-bold uppercase {{ $priorityBadge($enq->priority) }}">{{ $enq->priority }}</span>
                    </div>
                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $enq->created_at?->format('d M Y, h:i A') }}</div>
                </div>
                <button type="button"
                        onclick='openEnquiryModal(@json($item["details"]))'
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-navy-900 hover:bg-navy-900 hover:text-white transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Open</span>
                </button>
            </div>

            <div class="grid sm:grid-cols-2 gap-2.5 text-xs">
                <div class="space-y-1">
                    <div class="text-sm font-semibold text-navy-900">{{ $enq->full_name }}</div>
                    <div class="text-slate-600 break-all">{{ $enq->email }}</div>
                    <div class="text-slate-600">{{ $enq->whatsapp_number }}</div>
                    <div class="text-slate-500">{{ $enq->city }}, {{ $enq->state }} ({{ $enq->country }})</div>
                </div>
                <div class="space-y-1">
                    <div class="font-semibold text-navy-900">{{ $enq->service_required }}</div>
                    <div class="text-slate-600">{{ $enq->enquiry_category ?: 'General Enquiry' }}</div>
                    @if($enq->document_path)
                        <a href="{{ route('private.enquiry-document', $enq) }}" class="inline-flex items-center gap-1 font-medium text-gold-700 underline pt-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            Download Doc
                        </a>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('admin.enquiries.update', $enq) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2 border-t border-slate-100">
                @csrf @method('PATCH')
                <select name="status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                    @foreach(['new','in_review','contacted','qualified','converted','closed'] as $st)
                        <option value="{{ $st }}" {{ $enq->status === $st ? 'selected' : '' }}>{{ $statusLabel($st) }}</option>
                    @endforeach
                </select>
                <select name="priority" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                    @foreach(['low','normal','high','urgent'] as $pr)
                        <option value="{{ $pr }}" {{ $enq->priority === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
                    @endforeach
                </select>
                <select name="assigned_to" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                    <option value="">Unassigned</option>
                    @foreach($staffUsers as $stUser)
                        <option value="{{ $stUser->id }}" {{ $enq->assigned_to === $stUser->id ? 'selected' : '' }}>{{ $stUser->name }}</option>
                    @endforeach
                </select>
                <div class="sm:col-span-3 flex flex-wrap items-center justify-between gap-2 pt-1">
                    <button type="submit" class="btn-navy !py-1.5 !px-3.5 !text-xs inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>Save Changes</span>
                    </button>
                    @if(! $enq->client_id)
                        <button type="submit" form="convert-mobile-{{ $enq->id }}" class="btn-gold !py-1.5 !px-3.5 !text-xs inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            <span>Convert to Client &amp; Case</span>
                        </button>
                    @else
                        <span class="inline-flex items-center gap-1 text-emerald-700 font-semibold text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Converted
                        </span>
                    @endif
                </div>
            </form>
            @if(! $enq->client_id)
                <form id="convert-mobile-{{ $enq->id }}" method="POST" action="{{ route('admin.enquiries.convert', $enq) }}" class="hidden">@csrf</form>
            @endif
        </div>
    @empty
        <div class="card-legal text-center text-slate-500 py-8">No enquiries matched your filter.</div>
    @endforelse
    @if($enquiries->hasPages())
        <div class="card-legal !p-3">{{ $enquiries->links() }}</div>
    @endif
</div>
@else
<!-- Lead Pipeline Tab -->
<div class="card-legal !p-4">
    <form method="GET" action="{{ route('admin.enquiries.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 text-sm">
        <input type="hidden" name="tab" value="leads">
        <div class="lg:col-span-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search lead code, name, email, service interest..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="lg:col-span-4">
            <select name="stage" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Lead Stages</option>
                @foreach(['new','contacted','qualified','proposal_sent','converted','lost'] as $st)
                    <option value="{{ $st }}" {{ request('stage') === $st ? 'selected' : '' }}>{{ $statusLabel($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit" class="btn-navy flex-1 !py-2 !text-xs">Filter</button>
            @if(request()->hasAny(['q', 'stage']))
                <a href="{{ route('admin.enquiries.index', ['tab' => 'leads']) }}" class="rounded-lg border border-slate-300 px-2.5 py-2 text-xs font-semibold text-slate-600">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card-legal !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3 pl-5 pr-3">Lead Code</th>
                    <th class="py-3 px-3">Prospect Details</th>
                    <th class="py-3 px-3">Service Interest</th>
                    <th class="py-3 px-3">Source</th>
                    <th class="py-3 pl-3 pr-5 text-right">Follow-Up Stage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($leads ?? [] as $lead)
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3.5 pl-5 pr-3 whitespace-nowrap">
                            <div class="font-bold text-navy-900">{{ $lead->lead_code }}</div>
                            @if($lead->enquiry)
                                <div class="text-[11px] text-slate-500">From: {{ $lead->enquiry->enquiry_code }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="font-semibold text-navy-900">{{ $lead->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $lead->email }} • {{ $lead->whatsapp_number }}</div>
                        </td>
                        <td class="py-3.5 px-3 text-slate-700 font-medium">{{ $lead->service_interest }}</td>
                        <td class="py-3.5 px-3 text-xs text-slate-500">{{ $statusLabel($lead->source ?: 'website_enquiry') }}</td>
                        <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="inline-flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="stage" class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium">
                                    @foreach(['new','contacted','qualified','proposal_sent','converted','lost'] as $stage)
                                        <option value="{{ $stage }}" {{ $lead->stage === $stage ? 'selected' : '' }}>{{ $statusLabel($stage) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-navy !py-1 !px-3 !text-xs">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-slate-500">No leads found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($leads) && $leads->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100">{{ $leads->links() }}</div>
    @endif
</div>
@endif

<!-- Enquiry Detail Modal -->
<div id="enquiryDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="enqModalTitle">
    <div class="w-full max-w-2xl rounded-xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
        <div class="flex items-center justify-between bg-navy-900 px-5 py-3.5 text-white">
            <div>
                <div id="enqModalCode" class="text-xs font-semibold tracking-wider text-gold-400"></div>
                <h3 id="enqModalTitle" class="text-lg font-bold"></h3>
            </div>
            <button type="button" onclick="closeEnquiryModal()" class="rounded-lg p-1.5 text-slate-300 hover:bg-white/10 hover:text-white transition" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-5 space-y-4 text-sm text-slate-700 max-h-[75vh] overflow-y-auto">
            <div class="grid sm:grid-cols-2 gap-3 bg-slate-50 rounded-lg p-3.5 border border-slate-200">
                <div><span class="text-xs text-slate-500 block">Email</span><span id="enqModalEmail" class="font-semibold text-navy-900 break-all"></span></div>
                <div><span class="text-xs text-slate-500 block">WhatsApp / Alt Phone</span><span id="enqModalPhone" class="font-semibold text-navy-900"></span></div>
                <div><span class="text-xs text-slate-500 block">Location</span><span id="enqModalLocation" class="font-medium"></span></div>
                <div><span class="text-xs text-slate-500 block">Submitted</span><span id="enqModalDate" class="font-medium"></span></div>
                <div><span class="text-xs text-slate-500 block">Service &amp; Category</span><span id="enqModalService" class="font-semibold text-navy-900"></span></div>
                <div><span class="text-xs text-slate-500 block">Preferred Contact &amp; Language</span><span id="enqModalPrefs" class="font-medium"></span></div>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Issue / Enquiry Description</div>
                <div id="enqModalDescription" class="rounded-lg border border-slate-200 bg-white p-3.5 whitespace-pre-line leading-relaxed text-slate-800"></div>
            </div>
            <div>
                <span class="text-xs text-slate-500">Address: </span><span id="enqModalAddress" class="text-slate-700"></span>
            </div>
            <div id="enqModalDocWrap" class="hidden">
                <a id="enqModalDocLink" href="#" class="btn-gold !py-1.5 !px-3.5 !text-xs inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Download Uploaded Document</span>
                </a>
            </div>
        </div>
        <div class="flex justify-end gap-2 bg-slate-50 px-5 py-3 border-t border-slate-200">
            <button type="button" onclick="closeEnquiryModal()" class="btn-navy !py-1.5 !px-4 !text-xs">Close</button>
        </div>
    </div>
</div>

<script>
function openEnquiryModal(data) {
    document.getElementById('enqModalCode').textContent = data.code + ' • ' + data.priority + ' • ' + data.status.toUpperCase();
    document.getElementById('enqModalTitle').textContent = data.full_name;
    document.getElementById('enqModalEmail').textContent = data.email;
    document.getElementById('enqModalPhone').textContent = data.whatsapp + (data.alt_phone !== '—' ? ' / ' + data.alt_phone : '');
    document.getElementById('enqModalLocation').textContent = data.location;
    document.getElementById('enqModalDate').textContent = data.submitted_at;
    document.getElementById('enqModalService').textContent = data.service + ' (' + data.category + ')';
    document.getElementById('enqModalPrefs').textContent = data.contact_method + ' • ' + data.language;
    document.getElementById('enqModalDescription').textContent = data.description;
    document.getElementById('enqModalAddress').textContent = data.address;

    const docWrap = document.getElementById('enqModalDocWrap');
    const docLink = document.getElementById('enqModalDocLink');
    if (data.doc_url) {
        docLink.href = data.doc_url;
        docWrap.classList.remove('hidden');
    } else {
        docWrap.classList.add('hidden');
    }

    const modal = document.getElementById('enquiryDetailModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    if (data.is_unopened && data.open_url) {
        data.is_unopened = false;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        fetch(data.open_url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(res => res.ok ? res.json() : null).then(payload => {
            if (!payload || !payload.ok) return;
            document.querySelectorAll('[data-enquiry-row="' + data.id + '"]').forEach(row => {
                row.classList.remove('bg-amber-50/50', '!bg-amber-50/50', 'border-amber-200');
                const badge = row.querySelector('[data-unopened-badge]');
                if (badge) badge.remove();
            });
            const headerCount = document.getElementById('enquiries-unopened-count');
            if (headerCount) headerCount.textContent = payload.unopened_count;
            const sideBadge = document.getElementById('sidebar-unopened-enquiries-badge');
            if (sideBadge) {
                sideBadge.textContent = payload.unopened_count;
                if (Number(payload.unopened_count) <= 0) {
                    sideBadge.classList.add('hidden');
                }
            }
        }).catch(() => {});
    }
}

function closeEnquiryModal() {
    const modal = document.getElementById('enquiryDetailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endsection
