@extends('layouts.portal')

@section('title', 'Client Management | CYM CRM')
@section('heading', 'Clients (Converted & Active Case Clients)')

@section('content')
<!-- Pending Sign-Up Notification Banner -->
@if(($pendingApprovalCount ?? 0) > 0 && ($scope ?? 'converted') !== 'pending')
    <div class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 text-sm text-amber-950">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-200 text-amber-900 font-bold text-xs">{{ $pendingApprovalCount }}</span>
            <div>
                <span class="font-bold">New Client Sign-Up Notification:</span>
                <span>{{ $pendingApprovalCount }} client registration(s) waiting for admin approval before login is allowed.</span>
            </div>
        </div>
        <a href="{{ route('admin.clients.index', ['scope' => 'pending']) }}" class="btn-navy !py-1.5 !px-3 !text-xs">Review Pending Approvals →</a>
    </div>
@endif

<!-- Top Controls + Info Icon Guide -->
<div class="card-legal !p-4 sm:!p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.clients.index', ['scope' => 'pending']) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 transition {{ ($scope ?? 'converted') === 'pending' ? 'bg-navy-900 text-white border-navy-900 shadow-sm' : (($pendingApprovalCount ?? 0) > 0 ? 'bg-amber-50 text-amber-900 border-amber-300 hover:bg-amber-100' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50') }}">
                <span>Pending Approvals</span>
                <span class="rounded-full px-1.5 py-0.5 text-[11px] {{ ($scope ?? 'converted') === 'pending' ? 'bg-gold-500 text-navy-950 font-bold' : (($pendingApprovalCount ?? 0) > 0 ? 'bg-amber-200 text-amber-950 font-bold' : 'bg-slate-100 text-slate-700') }}">{{ $pendingApprovalCount ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.clients.index', ['scope' => 'converted']) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 transition {{ ($scope ?? 'converted') === 'converted' ? 'bg-navy-900 text-white border-navy-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <span>Converted &amp; Approved Clients</span>
                <span class="rounded-full px-1.5 py-0.5 text-[11px] {{ ($scope ?? 'converted') === 'converted' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $convertedCount ?? $clients->total() }}</span>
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
    <form method="POST" action="{{ route('admin.clients.store') }}" class="card-legal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
        @csrf
        <div class="sm:col-span-2 lg:col-span-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Create Direct Walk-In / Retained Client</div>
        <input type="text" name="full_name" placeholder="Full Name *" required class="input-legal">
        <input type="date" name="date_of_birth" max="{{ date('Y-m-d') }}" title="Date of Birth (Optional)" class="input-legal">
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
        <table class="w-full min-w-[720px] text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3 pl-5 pr-3">Client Code &amp; Status</th>
                    <th class="py-3 px-3">Name &amp; Contact</th>
                    <th class="py-3 px-3">Location</th>
                    <th class="py-3 px-3">Cases</th>
                    <th class="py-3 px-3">Consent</th>
                    <th class="py-3 pl-3 pr-5 text-right">Approval &amp; Retention</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($clients as $client)
                    @php($convertedEnquiry = $client->enquiries->first(fn($e) => $e->status === 'converted' || $e->converted_at !== null))
                    @php($approvalState = $client->approval_status ?? 'approved')
                    <tr class="hover:bg-slate-50/80 {{ $approvalState === 'pending' ? 'bg-amber-50/40' : '' }}">
                        <td class="py-3.5 pl-5 pr-3 whitespace-nowrap">
                            <div class="font-bold text-navy-900">{{ $client->client_code }}</div>
                            @if($approvalState === 'pending')
                                <span class="mt-1 inline-flex items-center rounded-full bg-amber-100 border border-amber-300 text-amber-900 px-2 py-0.5 text-[11px] font-bold">
                                    Pending Approval
                                </span>
                            @elseif($approvalState === 'rejected')
                                <span class="mt-1 inline-flex items-center rounded-full bg-rose-100 border border-rose-200 text-rose-800 px-2 py-0.5 text-[11px] font-semibold">
                                    Declined (Login Blocked)
                                </span>
                            @elseif($convertedEnquiry)
                                <span class="mt-1 inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 px-2 py-0.5 text-[11px] font-semibold">
                                    Converted: {{ $convertedEnquiry->enquiry_code }}
                                </span>
                            @elseif($client->cases_count > 0)
                                <span class="mt-1 inline-flex items-center rounded-full bg-blue-50 border border-blue-200 text-blue-800 px-2 py-0.5 text-[11px] font-semibold">
                                    Active Case Client
                                </span>
                            @elseif($client->approved_at)
                                <span class="mt-1 inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 px-2 py-0.5 text-[11px] font-semibold">
                                    Approved Self-Signup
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
                            <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                @if($approvalState !== 'approved')
                                    <form method="POST" action="{{ route('admin.clients.approve', $client) }}" class="inline">
                                        @csrf
                                        <button type="submit" title="Approve" aria-label="Approve"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition">
                                            <x-action-icon type="approve" />
                                        </button>
                                    </form>
                                @endif
                                @if($approvalState === 'pending')
                                    <form method="POST" action="{{ route('admin.clients.reject', $client) }}" class="inline" onsubmit="return confirm('Decline this client sign-up and keep portal login disabled?')">
                                        @csrf
                                        <button type="submit" title="Decline" aria-label="Decline"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-300 bg-rose-50 text-rose-800 hover:bg-rose-600 hover:text-white transition">
                                            <x-action-icon type="decline" />
                                        </button>
                                    </form>
                                @endif
                                @if(auth()->user()->hasPermission('consent.manage'))
                                    <form method="POST" action="{{ route('admin.clients.anonymize', $client) }}" class="inline" onsubmit="return confirm('Anonymize client PII per GDPR/DPDP?')">
                                        @csrf
                                        <button type="submit" title="Anonymize PII" aria-label="Anonymize PII"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-600 hover:text-white transition">
                                            <x-action-icon type="anonymize" />
                                        </button>
                                    </form>
                                @endif
                                @if(auth()->user()->hasPermission('clients.manage'))
                                    <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" class="inline" onsubmit="return confirm('Permanently delete client {{ addslashes($client->full_name) }} ({{ $client->client_code }}) and remove their portal login? This cannot be undone.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Delete" aria-label="Delete"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition">
                                            <x-action-icon type="delete" />
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500">
                            @if(($scope ?? 'converted') === 'pending')
                                No pending client registrations awaiting approval.
                            @else
                                No converted clients yet. Convert an enquiry in <strong>Enquiries &amp; Leads</strong> or approve a Client Sign-Up to onboard a client here.
                            @endif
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
