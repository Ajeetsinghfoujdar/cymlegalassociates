@extends('layouts.portal')

@section('title', 'Case Management | CYM CRM')
@section('heading', 'Case Management')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap items-center gap-2 text-sm w-full lg:w-auto">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Case ID, Case #, Title..." class="rounded border border-slate-300 px-3 py-1.5 w-full sm:w-auto min-w-[180px] flex-1 sm:flex-initial">
        <select name="status" class="rounded border border-slate-300 px-3 py-1.5 w-full sm:w-auto">
            <option value="">All Statuses</option>
            @foreach(['open','active','pending','hearing_scheduled','completed','closed'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-navy !py-1.5 !px-3 !text-xs">Filter</button>
    </form>
    @if(auth()->user()->hasPermission('reports.view'))
        <a href="{{ route('admin.export', 'cases') }}" class="btn-gold !py-1.5 !px-3 !text-xs">Export CSV</a>
    @endif
</div>

<form method="POST" action="{{ route('admin.cases.store') }}" class="card-legal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
    @csrf
    <select name="client_id" required class="input-legal">
        <option value="">Select Client *</option>
        @foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->client_code }} - {{ $c->full_name }}</option>@endforeach
    </select>
    <select name="assigned_advocate_id" class="input-legal">
        <option value="">Assign Advocate</option>
        @foreach($advocates as $a)<option value="{{ $a->id }}">{{ $a->full_name }} ({{ $a->city }})</option>@endforeach
    </select>
    <input type="text" name="case_number" placeholder="Court Case Number" class="input-legal">
    <input type="text" name="title" placeholder="Case Title *" required class="input-legal">
    <input type="text" name="case_category" placeholder="Case Category *" required class="input-legal">
    <input type="text" name="court_authority" placeholder="Court / Authority" class="input-legal">
    <input type="text" name="state" placeholder="State" class="input-legal">
    <input type="text" name="city" placeholder="City" class="input-legal">
    <input type="date" name="case_registration_date" class="input-legal">
    <select name="current_status" class="input-legal">
        @foreach(['open','active','pending','hearing_scheduled','completed','closed'] as $st)
            <option value="{{ $st }}">{{ $st }}</option>
        @endforeach
    </select>
    <input type="date" name="next_hearing_date" class="input-legal">
    <input type="text" name="important_deadlines" placeholder="Important Deadlines" class="input-legal">
    <button type="submit" class="btn-gold sm:col-span-2 lg:col-span-4 w-fit">Create New Case</button>
</form>

<div class="card-legal overflow-x-auto">
    <table class="w-full min-w-[700px] text-sm text-left">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr><th class="py-2">Case ID</th><th>Title</th><th>Client</th><th>Advocate</th><th>Status</th><th>Next Hearing</th><th></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($cases as $case)
                <tr>
                    <td class="py-2 font-semibold">{{ $case->case_id }}</td>
                    <td>{{ $case->title }}<div class="text-slate-500">{{ $case->case_number }} • {{ $case->court_authority }}</div></td>
                    <td>{{ $case->client?->full_name }}</td>
                    <td>{{ $case->assignedAdvocate?->full_name ?? 'Unassigned' }}</td>
                    <td><span class="uppercase font-semibold">{{ $case->current_status }}</span></td>
                    <td>{{ $case->next_hearing_date?->format('d M Y') ?? 'TBD' }}</td>
                    <td class="text-right">
                        <a href="{{ route('admin.cases.show', $case) }}" title="Manage Case" aria-label="Manage Case"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-900 text-gold-400 hover:bg-navy-800 transition">
                            <x-action-icon type="edit" />
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $cases->links() }}</div>
</div>
@endsection
