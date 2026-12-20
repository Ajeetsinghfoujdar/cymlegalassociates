@extends('layouts.portal')

@section('title', 'Admin CRM Dashboard | CYM Legal Associates')
@section('heading', 'Centralized CRM & Admin Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
    <div class="card-legal"><div class="text-sm text-slate-500">Total Enquiries</div><div class="text-2xl font-bold text-navy-900">{{ $stats['total_enquiries'] }}</div></div>
    <a href="{{ route('admin.enquiries.index', ['open_state' => 'unopened']) }}" class="card-legal block hover:border-gold-500 transition">
        <div class="text-sm text-slate-500">Not Opened Enquiries</div>
        <div class="text-2xl font-bold text-amber-700">{{ $stats['unopened_enquiries'] }}</div>
    </a>
    <a href="{{ route('admin.clients.index', ['scope' => 'pending']) }}" class="card-legal block hover:border-gold-500 transition {{ ($stats['pending_client_signups'] ?? 0) > 0 ? 'border-amber-300 bg-amber-50/40' : '' }}">
        <div class="text-sm text-slate-500">Pending Client Approvals</div>
        <div class="text-2xl font-bold text-amber-700">{{ $stats['pending_client_signups'] ?? 0 }}</div>
    </a>
    <div class="card-legal"><div class="text-sm text-slate-500">Total Clients</div><div class="text-2xl font-bold text-navy-900">{{ $stats['total_clients'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Active Cases</div><div class="text-2xl font-bold text-emerald-700">{{ $stats['total_active_cases'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Pending Cases</div><div class="text-2xl font-bold text-amber-700">{{ $stats['pending_cases'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Completed Cases</div><div class="text-2xl font-bold text-navy-900">{{ $stats['completed_cases'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">New Lawyer Regs</div><div class="text-2xl font-bold text-amber-700">{{ $stats['new_lawyer_registrations'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Approved Lawyers</div><div class="text-2xl font-bold text-emerald-700">{{ $stats['approved_lawyers'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Upcoming Appointments</div><div class="text-2xl font-bold text-navy-900">{{ $stats['upcoming_appointments'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Upcoming Court Dates</div><div class="text-2xl font-bold text-navy-900">{{ $stats['upcoming_court_dates'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Pending Documents</div><div class="text-2xl font-bold text-navy-900">{{ $stats['pending_documents'] }}</div></div>
    <div class="card-legal"><div class="text-sm text-slate-500">Upcoming Seminars</div><div class="text-2xl font-bold text-navy-900">{{ $stats['upcoming_seminars'] }}</div></div>
</div>

@if(($pendingClients ?? collect())->isNotEmpty())
<div class="card-legal border-amber-300 bg-amber-50/40 space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-200 text-amber-950 text-xs font-bold">{{ $stats['pending_client_signups'] ?? $pendingClients->count() }}</span>
            <h2 class="text-base sm:text-lg font-serif font-bold text-navy-900">Pending Client Sign-Ups Awaiting Approval</h2>
        </div>
        <a href="{{ route('admin.clients.index', ['scope' => 'pending']) }}" class="text-sm font-semibold underline text-navy-900">View All Pending</a>
    </div>
    <div class="divide-y divide-amber-200/70 text-sm">
        @foreach($pendingClients as $pendingClient)
            <div class="py-2.5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="font-semibold text-navy-900">{{ $pendingClient->client_code }} — {{ $pendingClient->full_name }}</div>
                    <div class="text-xs text-slate-600">{{ $pendingClient->email }} • {{ $pendingClient->whatsapp_number }} • {{ $pendingClient->city }}, {{ $pendingClient->country }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.clients.approve', $pendingClient) }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('admin.clients.reject', $pendingClient) }}" onsubmit="return confirm('Decline this client sign-up?')">
                        @csrf
                        <button type="submit" class="rounded-lg border border-rose-300 bg-white px-3 py-1.5 text-xs font-semibold text-rose-800 hover:bg-rose-50 transition">Decline</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="grid lg:grid-cols-2 gap-6">
    <div class="card-legal">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">Recent Enquiries</h2>
            <a href="{{ route('admin.enquiries.index') }}" class="text-sm underline text-navy-900">Manage All</a>
        </div>
        <div class="space-y-2 text-sm">
            @forelse($recentEnquiries as $enq)
                <div class="border-b border-slate-100 pb-2 flex justify-between gap-2">
                    <div>
                        <div class="font-semibold text-navy-900 flex flex-wrap items-center gap-2">
                            <span>{{ $enq->enquiry_code }} — {{ $enq->full_name }}</span>
                            @if($enq->isUnopened())
                                <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-800 px-2 py-0.5 text-[11px] font-semibold">Not Open</span>
                            @endif
                        </div>
                        <div class="text-slate-600">{{ $enq->service_required }} • {{ $enq->enquiry_category }}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-slate-100 uppercase font-semibold h-fit">{{ $enq->priority }}</span>
                </div>
            @empty
                <p class="text-slate-500">No enquiries yet.</p>
            @endforelse
        </div>
    </div>

    <div class="card-legal">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">Upcoming Court / Hearing Dates</h2>
            <a href="{{ route('admin.cases.index') }}" class="text-sm underline text-navy-900">All Cases</a>
        </div>
        <div class="space-y-2 text-sm">
            @forelse($upcomingHearings as $case)
                <div class="border-b border-slate-100 pb-2 flex flex-wrap justify-between gap-2">
                    <div>
                        <a href="{{ route('admin.cases.show', $case) }}" class="font-semibold text-navy-900 underline">{{ $case->case_id }}</a> — {{ $case->title }}
                        <div class="text-slate-500">{{ $case->court_authority }} • {{ $case->assignedAdvocate?->full_name }}</div>
                    </div>
                    <span class="font-semibold text-gold-600">{{ $case->next_hearing_date?->format('d M Y') }}</span>
                </div>
            @empty
                <p class="text-slate-500">No upcoming court dates.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
