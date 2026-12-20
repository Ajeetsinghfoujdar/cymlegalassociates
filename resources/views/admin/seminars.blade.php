@extends('layouts.portal')

@section('title', 'Seminar Management | CYM CRM')
@section('heading', 'Seminar & Event Management')

@section('content')
<form method="POST" action="{{ route('admin.seminars.store') }}" enctype="multipart/form-data" class="card-legal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
    @csrf
    <input type="text" name="title" placeholder="Seminar Title *" required class="input-legal lg:col-span-2">
    <input type="text" name="topic" placeholder="Topic *" required class="input-legal lg:col-span-2">
    <textarea name="description" rows="2" placeholder="Description *" required class="input-legal sm:col-span-2 lg:col-span-4"></textarea>
    <input type="date" name="seminar_date" required class="input-legal">
    <input type="text" name="seminar_time" value="11:00 AM IST" required class="input-legal">
    <input type="text" name="venue" placeholder="Venue / Online Link *" required class="input-legal">
    <select name="mode" class="input-legal"><option value="Hybrid">Hybrid</option><option value="Online">Online</option><option value="Offline">Offline</option></select>
    <input type="text" name="speaker_name" placeholder="Speaker Name *" required class="input-legal">
    <input type="text" name="speaker_designation" placeholder="Speaker Designation" class="input-legal">
    <input type="number" step="0.01" name="registration_fee" value="0" required class="input-legal">
    <input type="number" name="max_participants" value="100" required class="input-legal">
    <select name="schedule_type" class="input-legal">
        <option value="one_time">One-Time Event</option>
        <option value="weekly">Weekly Recurring</option>
        <option value="monthly_saturday">Specific Saturday of Month</option>
    </select>
    <input type="number" name="monthly_saturday_ordinal" min="1" max="4" placeholder="Saturday # (1-4)" class="input-legal">
    <select name="registration_status" class="input-legal"><option value="open">Open</option><option value="closed">Closed</option></select>
    <input type="file" name="poster" class="input-legal">
    <button type="submit" class="btn-gold sm:col-span-2 lg:col-span-4 w-fit">Create Seminar</button>
</form>

<div class="card-legal overflow-x-auto">
    <table class="w-full min-w-[680px] text-sm text-left">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr><th class="py-2">Seminar</th><th>Date &amp; Mode</th><th>Schedule</th><th>Participants</th><th>Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($seminars as $sem)
                <tr>
                    <td class="py-2 font-semibold">{{ $sem->title }}<div class="text-slate-500">{{ $sem->speaker_name }}</div></td>
                    <td>{{ $sem->seminar_date->format('d M Y') }} • {{ $sem->seminar_time }} ({{ $sem->mode }})</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $sem->schedule_type)) }}</td>
                    <td>{{ $sem->registrations_count }} / {{ $sem->max_participants }}</td>
                    <td class="flex flex-wrap gap-2 py-2">
                        <a href="{{ route('admin.seminars.participants', $sem) }}" class="btn-navy !py-1 !px-2 !text-xs">CSV List</a>
                        <form method="POST" action="{{ route('admin.seminars.reminders', $sem) }}">
                            @csrf
                            <button type="submit" class="btn-gold !py-1 !px-2 !text-xs">Send Reminders</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
