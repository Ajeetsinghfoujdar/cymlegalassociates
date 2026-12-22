@extends('layouts.portal')

@section('title', 'Lawyer Portal | CYM Legal Associates')
@section('heading', 'Advocate & Lawyer Portal')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="card-legal">
        <div class="text-sm text-slate-500">Registration #</div>
        <div class="text-lg font-serif font-bold text-navy-900">{{ $advocate?->registration_number ?? 'Staff Advocate' }}</div>
    </div>
    <div class="card-legal">
        <div class="text-sm text-slate-500">Assigned Cases</div>
        <div class="text-lg font-bold text-navy-900">{{ $cases->count() }}</div>
    </div>
    <div class="card-legal">
        <div class="text-sm text-slate-500">Pending Tasks</div>
        <div class="text-lg font-bold text-navy-900">{{ $tasks->where('status', '!=', 'completed')->count() }}</div>
    </div>
    <div class="card-legal">
        <div class="text-sm text-slate-500">Appointments</div>
        <div class="text-lg font-bold text-navy-900">{{ $appointments->count() }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 min-w-0 space-y-6">
        <div class="card-legal">
            <h2 class="text-lg font-serif font-bold text-navy-900 mb-3">Authorized Assigned Cases</h2>
            <div class="space-y-3">
                @forelse($cases as $case)
                    <div class="rounded-lg border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-gold-600">{{ $case->case_id }} • {{ $case->case_category }}</div>
                            <div class="font-bold text-navy-900">{{ $case->title }}</div>
                            <div class="text-sm text-slate-600 mt-1">
                                Client: {{ $case->client?->full_name }} • Status: <strong>{{ strtoupper($case->current_status) }}</strong> •
                                Next Hearing: {{ $case->next_hearing_date?->format('d M Y') ?? 'TBD' }}
                            </div>
                        </div>
                        <a href="{{ route('lawyer.cases.show', $case) }}" title="Manage & Update Case" aria-label="Manage & Update Case"
                           class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition shrink-0">
                            <x-action-icon type="edit" />
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No assigned cases found.</p>
                @endforelse
            </div>
        </div>

        <div class="card-legal">
            <h2 class="text-lg font-serif font-bold text-navy-900 mb-3">My Tasks</h2>
            <div class="space-y-2 text-sm">
                @forelse($tasks as $task)
                    <form method="POST" action="{{ route('lawyer.tasks.update', $task) }}" class="flex flex-wrap items-center justify-between border-b border-slate-100 pb-2 gap-3">
                        @csrf @method('PATCH')
                        <div>
                            <div class="font-semibold text-navy-900">{{ $task->title }}</div>
                            <div class="text-slate-500">Due: {{ $task->due_date?->format('d M Y') ?? 'N/A' }} • Priority: {{ strtoupper($task->priority) }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <select name="status" class="rounded border border-slate-300 px-2 py-1 text-sm">
                                @foreach(['pending', 'in_progress', 'completed'] as $st)
                                    <option value="{{ $st }}" {{ $task->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-navy !py-1 !px-2 !text-xs">Update</button>
                        </div>
                    </form>
                @empty
                    <p class="text-slate-500">No tasks assigned.</p>
                @endforelse
            </div>
        </div>

        <div class="card-legal">
            <h2 class="text-lg font-serif font-bold text-navy-900 mb-3">Recent Work History</h2>
            <div class="space-y-2 text-sm">
                @forelse($workHistory as $item)
                    <div class="border-b border-slate-100 pb-2">
                        <span class="font-semibold text-navy-900">{{ $item->legalCase?->case_id }}</span>
                        ({{ $item->update_datetime->format('d M Y H:i') }}): {{ $item->work_completed }}
                    </div>
                @empty
                    <p class="text-slate-500">No work history recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 min-w-0 space-y-6">
        @if($advocate)
            <div class="card-legal space-y-3 text-sm">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-serif font-bold text-navy-900">Advocate Profile</h2>
                    <span class="rounded bg-stone-100 px-2 py-0.5 text-[11px] font-semibold text-zinc-600">Admin Managed</span>
                </div>
                <div class="space-y-1.5 text-zinc-700">
                    <div><strong>Name:</strong> {{ $advocate->full_name }}</div>
                    <div><strong>Email:</strong> {{ $advocate->email }}</div>
                    <div><strong>WhatsApp:</strong> {{ $advocate->whatsapp_number }}</div>
                    <div><strong>Bar Enrollment:</strong> {{ $advocate->bar_council_enrollment_number }}</div>
                    <div><strong>Practice Area:</strong> {{ $advocate->primary_practice_area }}</div>
                    <div><strong>Languages:</strong> {{ $advocate->languages_known }}</div>
                    <div><strong>Location:</strong> {{ $advocate->city }}, {{ $advocate->state }}</div>
                    <div><strong>Address:</strong> {{ $advocate->professional_address }}</div>
                </div>
                <p class="text-xs text-zinc-500 border-t border-stone-100 pt-2">
                    Profile details and directory visibility can only be updated by CYM Administration.
                </p>
            </div>
        @endif

        <div class="card-legal space-y-2 text-sm">
            <h2 class="text-lg font-serif font-bold text-navy-900">Appointments &amp; Hearings</h2>
            @forelse($appointments as $apt)
                <div class="rounded border border-slate-200 p-2.5">
                    <div class="font-semibold">{{ $apt->title }}</div>
                    <div class="text-slate-600">{{ $apt->client?->full_name }} • {{ $apt->scheduled_at->format('d M Y, h:i A') }}</div>
                </div>
            @empty
                <p class="text-slate-500">No upcoming appointments.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
