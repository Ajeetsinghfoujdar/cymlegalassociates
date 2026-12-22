@extends('layouts.portal')

@section('title', 'Client Portal | CYM Legal Associates')
@section('heading', 'Client Portal Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="card-legal">
        <div class="text-sm text-slate-500">Client Code</div>
        <div class="text-lg font-bold text-navy-900">{{ $client?->client_code ?? 'N/A' }}</div>
    </div>
    <div class="card-legal">
        <div class="text-sm text-slate-500">My Cases</div>
        <div class="text-lg font-bold text-navy-900">{{ $cases->count() }}</div>
    </div>
    <div class="card-legal">
        <div class="text-sm text-slate-500">Upcoming Appointments</div>
        <div class="text-lg font-bold text-navy-900">{{ $appointments->where('status', 'scheduled')->count() }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 min-w-0 space-y-6">
        <div class="card-legal">
            <h2 class="text-lg font-serif font-bold text-navy-900 mb-3">My Cases &amp; Hearing Dates</h2>
            <div class="space-y-3">
                @forelse($cases as $case)
                    <div class="rounded-lg border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-gold-600">{{ $case->case_id }} • {{ $case->case_category }}</div>
                            <div class="font-bold text-navy-900">{{ $case->title }}</div>
                            <div class="text-sm text-slate-600 mt-1">
                                Status: <strong>{{ strtoupper($case->current_status) }}</strong> •
                                Next Hearing: <strong>{{ $case->next_hearing_date?->format('d M Y') ?? 'TBD' }}</strong> •
                                Advocate: {{ $case->assignedAdvocate?->full_name ?? 'Assigned Team' }}
                            </div>
                        </div>
                        <a href="{{ route('client.cases.show', $case) }}" title="View Case History" aria-label="View Case History"
                           class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-stone-300 bg-white text-navy-900 hover:bg-navy-900 hover:text-white transition shrink-0">
                            <x-action-icon type="view" />
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No cases assigned yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 min-w-0 space-y-6">
        <div class="card-legal">
            <h2 class="text-lg font-serif font-bold text-navy-900 mb-3">Upcoming Appointments</h2>
            <div class="space-y-2 text-sm">
                @forelse($appointments as $apt)
                    <div class="rounded border border-slate-200 p-3">
                        <div class="font-semibold text-navy-900">{{ $apt->title }}</div>
                        <div class="text-slate-600">{{ $apt->scheduled_at->format('d M Y, h:i A') }} • {{ $apt->appointment_type }}</div>
                        @if($apt->meeting_link)
                            <a href="{{ $apt->meeting_link }}" target="_blank" class="text-navy-900 underline">Join Link</a>
                        @endif
                    </div>
                @empty
                    <p class="text-slate-500">No upcoming appointments.</p>
                @endforelse
            </div>
        </div>

        <div class="card-legal">
            <h2 class="text-lg font-serif font-bold text-navy-900 mb-3">Notifications</h2>
            <div class="space-y-2 text-sm">
                @forelse($notifications as $note)
                    <div class="rounded bg-slate-50 border border-slate-200 p-2.5">
                        <div class="font-semibold text-navy-900">{{ $note->data['title'] ?? 'Update' }}</div>
                        <div class="text-slate-600">{{ $note->data['message'] ?? '' }}</div>
                    </div>
                @empty
                    <p class="text-slate-500">No notifications.</p>
                @endforelse
            </div>
        </div>

        @if($client)
        <form method="POST" action="{{ route('client.queries.store') }}" class="card-legal space-y-3">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Contact Assigned Team / Submit Query</h2>
            <select name="service_required" class="input-legal">
                @foreach(config('cyd.enquiry_services') as $svc)
                    <option value="{{ $svc }}">{{ $svc }}</option>
                @endforeach
            </select>
            <textarea name="description" rows="3" required placeholder="Write your additional query..." class="input-legal"></textarea>
            <button type="submit" class="btn-gold w-full">Send Query</button>
        </form>

        <form method="POST" action="{{ route('client.profile.update') }}" class="card-legal space-y-3">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">My Profile &amp; Preferences</h2>
            <input type="text" name="full_name" value="{{ $client->full_name }}" required class="input-legal">
            <input type="text" name="whatsapp_number" value="{{ $client->whatsapp_number }}" required class="input-legal">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="marketing_consent" value="1" {{ $client->marketing_consent ? 'checked' : '' }}>
                <span>Receive Email Campaigns</span>
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="whatsapp_consent" value="1" {{ $client->whatsapp_consent ? 'checked' : '' }}>
                <span>Receive WhatsApp Notifications</span>
            </label>
            <button type="submit" class="btn-navy w-full">Save Profile</button>
        </form>
        @endif
    </div>
</div>
@endsection
