@extends('layouts.portal')

@section('title', 'Appointment Management | CYM CRM')
@section('heading', 'Appointment Management')

@section('content')
<form method="POST" action="{{ route('admin.appointments.store') }}" class="card-legal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
    @csrf
    <select name="client_id" required class="input-legal">
        <option value="">Client *</option>
        @foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->full_name }}</option>@endforeach
    </select>
    <select name="advocate_id" class="input-legal">
        <option value="">Advocate (Optional)</option>
        @foreach($advocates as $a)<option value="{{ $a->id }}">{{ $a->full_name }}</option>@endforeach
    </select>
    <select name="case_id" class="input-legal">
        <option value="">Case (Optional)</option>
        @foreach($cases as $cs)<option value="{{ $cs->id }}">{{ $cs->case_id }}</option>@endforeach
    </select>
    <input type="text" name="title" placeholder="Appointment Title *" required class="input-legal">
    <input type="text" name="appointment_type" value="Online Video Consultation" required class="input-legal">
    <input type="datetime-local" name="scheduled_at" required class="input-legal">
    <input type="number" name="duration_minutes" value="30" min="10" required class="input-legal">
    <input type="url" name="meeting_link" placeholder="Meeting Link (https://...)" class="input-legal">
    <label class="flex items-center gap-2 sm:col-span-2"><input type="checkbox" name="send_reminder" value="1" checked> Send Email &amp; Consented WhatsApp Reminder</label>
    <button type="submit" class="btn-gold w-fit">Schedule Appointment</button>
</form>

<div class="card-legal overflow-x-auto">
    <table class="w-full min-w-[640px] text-sm text-left">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr><th class="py-2">Code</th><th>Title</th><th>Client &amp; Advocate</th><th>When</th><th>Status</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($appointments as $apt)
                <tr>
                    <td class="py-2 font-semibold">{{ $apt->appointment_code }}</td>
                    <td>{{ $apt->title }}<div class="text-slate-500">{{ $apt->appointment_type }}</div></td>
                    <td>{{ $apt->client?->full_name }} / {{ $apt->advocate?->full_name ?? 'Team' }}</td>
                    <td>{{ $apt->scheduled_at->format('d M Y, h:i A') }}</td>
                    <td>{{ strtoupper($apt->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
