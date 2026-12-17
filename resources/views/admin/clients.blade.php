@extends('layouts.portal')

@section('title', 'Client Management | CYM CRM')
@section('heading', 'Clients (Converted & Active Case Clients)')

@section('content')
<!-- Top Controls + Info Icon Guide -->
<div class="card-legal !p-4 sm:!p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.clients.index', ['scope' => 'converted']) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 transition {{ ($scope ?? 'converted') !== 'all' ? 'bg-navy-900 text-white border-navy-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <span>Converted Clients</span>
                <span class="rounded-full px-1.5 py-0.5 text-[11px] {{ ($scope ?? 'converted') !== 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $convertedCount ?? $clients->total() }}</span>
            </a>
            <a href="{{ route('admin.clients.index', ['scope' => 'all']) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 transition {{ ($scope ?? 'converted') === 'all' ? 'bg-navy-900 text-white border-navy-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <span>All Records</span>
                <span class="rounded-full px-1.5 py-0.5 text-[11px] {{ ($scope ?? 'converted') === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $totalClientsCount ?? $clients->total() }}</span>
            </a>

            <button type="button"
                    onclick="document.getElementById('clientsInfoBox').classList.toggle('hidden')"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-900 hover:bg-blue-100 transition"
                    title="Click to see what data appears in Clients">
                <svg class="w-4 h-4 text-blue-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Menu Info</span>
            </button>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="document.getElementById('addDirectClientPanel').classList.toggle('hidden')" class="btn-navy !py-1.5 !px-3 !text-xs">
                + Add Direct Client
            </button>
            @if(auth()->user()->hasPermission('reports.view'))
                <a href="{{ route('admin.export', 'clients') }}" class="btn-gold !py-1.5 !px-3 !text-xs inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Export CSV</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Expandable Menu Info Guide -->
    <div id="clientsInfoBox" class="hidden rounded-xl border border-blue-200 bg-blue-50/70 p-4 text-xs sm:text-sm text-slate-700 space-y-1.5">
        <div class="font-bold text-navy-900 flex items-center gap-1.5">
            <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>How Clients Works</span>
        </div>
        <ul class="list-disc pl-5 space-y-1 text-xs text-slate-600 leading-relaxed">
            <li><strong>Converted Clients Only (Default):</strong> Only people whose Enquiry has been confirmed and converted (via <em>Enquiries &amp; Leads → Convert to Case</em>) or who have an active Legal Case appear here.</li>
            <li><strong>Where pre-clients live:</strong> Visitors who submit <em>Book a Consultation</em>, <em>Contact Us</em>, or <em>Service Popups</em> appear inside <strong>Enquiries &amp; Leads</strong> first—they move here automatically once converted.</li>
            <li><strong>Client Portal &amp; Privacy:</strong> Converted clients get Client Portal access to track daily case updates, hearings, and authorized documents.</li>
        </ul>
    </div>

    <!-- Search Bar -->
    <form method="GET" class="flex flex-wrap gap-2 text-sm">
        <input type="hidden" name="scope" value="{{ $scope ?? 'converted' }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search client code, name, email..." class="rounded-lg border border-slate-300 px-3 py-1.5 flex-1 min-w-[220px]">
        <button type="submit" class="btn-navy !py-1.5 !px-3.5 !text-xs">Search</button>
        @if(request()->filled('q'))
            <a href="{{ route('admin.clients.index', ['scope' => $scope ?? 'converted']) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600">Reset</a>
        @endif
    </form>
</div>

<!-- Collapsible Direct Client Form -->
<div id="addDirectClientPanel" class="hidden">
    <form method="POST" action="{{ route('admin.clients.store') }}" class="card-legal grid sm:grid-cols-4 gap-3 text-sm">
        @csrf
        <div class="sm:col-span-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Create Direct Walk-In / Retained Client</div>
        <input type="text" name="full_name" placeholder="Full Name *" required class="input-legal">
        <input type="email" name="email" placeholder="Email *" required class="input-legal">
        <input type="text" name="whatsapp_number" placeholder="WhatsApp Number *" required class="input-legal">
        <input type="text" name="country" value="India" required class="input-legal">
        <input type="text" name="state" placeholder="State" class="input-legal">
        <input type="text" name="city" placeholder="City" class="input-legal">
        <input type="text" name="category" value="General" required class="input-legal">
        <input type="hidden" name="preferred_language" value="en">
        <label class="flex items-center gap-2"><input type="checkbox" name="marketing_consent" value="1"> Marketing Consent</label>
        <button type="submit" class="btn-gold w-fit">Add Client</button>
    </form>
</div>

<!-- Clients Table -->
<div class="card-legal !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3 pl-5 pr-3">Client Code &amp; Source</th>
                    <th class="py-3 px-3">Name &amp; Contact</th>
                    <th class="py-3 px-3">Location</th>
                    <th class="py-3 px-3">Cases</th>
                    <th class="py-3 px-3">Consent</th>
                    <th class="py-3 pl-3 pr-5 text-right">Data Retention</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($clients as $client)
                    @php($convertedEnquiry = $client->enquiries->first(fn($e) => $e->status === 'converted' || $e->converted_at !== null))
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3.5 pl-5 pr-3 whitespace-nowrap">
                            <div class="font-bold text-navy-900">{{ $client->client_code }}</div>
                            @if($convertedEnquiry)
                                <span class="mt-1 inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 px-2 py-0.5 text-[11px] font-semibold">
                                    Converted: {{ $convertedEnquiry->enquiry_code }}
                                </span>
                            @elseif($client->cases_count > 0)
                                <span class="mt-1 inline-flex items-center rounded-full bg-blue-50 border border-blue-200 text-blue-800 px-2 py-0.5 text-[11px] font-semibold">
                                    Active Case Client
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="font-semibold text-navy-900">{{ $client->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $client->email }} • {{ $client->whatsapp_number }}</div>
                        </td>
                        <td class="py-3.5 px-3 text-xs text-slate-600">{{ $client->city }}@if($client->country), {{ $client->country }}@endif</td>
                        <td class="py-3.5 px-3 font-semibold text-navy-900">{{ $client->cases_count }}</td>
                        <td class="py-3.5 px-3 text-xs text-slate-600">Mkt: {{ $client->marketing_consent ? 'Yes' : 'No' }} / WA: {{ $client->whatsapp_consent ? 'Yes' : 'No' }}</td>
                        <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                            @if(auth()->user()->hasPermission('consent.manage'))
                                <form method="POST" action="{{ route('admin.clients.anonymize', $client) }}" onsubmit="return confirm('Anonymize client PII per GDPR/DPDP?')">
                                    @csrf
                                    <button type="submit" class="text-rose-700 underline text-xs font-semibold">Anonymize PII</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500">
                            No converted clients yet. Convert an enquiry in <strong>Enquiries &amp; Leads</strong> to onboard a client here.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clients->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100">{{ $clients->links() }}</div>
    @endif
</div>
@endsection
