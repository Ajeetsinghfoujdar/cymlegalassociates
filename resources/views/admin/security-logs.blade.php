@extends('layouts.portal')

@section('title', 'Security, Audit & Delivery Logs | CYM CRM')
@section('heading', 'Security, Audit Trail, Login & Delivery Logs')

@section('content')
@if(auth()->user()->hasPermission('backup.manage'))
    <div class="flex justify-end">
        <a href="{{ route('admin.backup.export') }}" class="btn-gold">Download Encrypted/JSON Backup Snapshot</a>
    </div>
@endif

<div class="grid lg:grid-cols-2 gap-6 text-sm">
    <div class="card-legal space-y-3">
        <h2 class="text-lg font-serif font-bold text-navy-900">Audit Trail</h2>
        @foreach($auditLogs as $log)
            <div class="border-b border-slate-100 pb-2">
                <strong>{{ $log->action }}</strong> by {{ $log->user?->name ?? 'Guest/System' }} — {{ $log->description }}
                <div class="text-xs text-slate-500 mt-0.5">{{ $log->created_at }} • IP: {{ $log->ip_address }}</div>
            </div>
        @endforeach
    </div>

    <div class="card-legal space-y-3">
        <h2 class="text-lg font-serif font-bold text-navy-900">Login Activity Monitoring</h2>
        @foreach($loginActivities as $act)
            <div class="border-b border-slate-100 pb-2">
                <strong>{{ $act->email }}</strong> — <span class="uppercase">{{ $act->status }}</span>
                <div class="text-xs text-slate-500 mt-0.5">{{ $act->logged_in_at }} • IP: {{ $act->ip_address }}</div>
            </div>
        @endforeach
    </div>

    <div class="card-legal space-y-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">Email Delivery Logs</h2>
        @foreach($emailLogs as $log)
            <div class="border-b border-slate-100 pb-1.5">
                <strong>{{ $log->recipient_email }}</strong> — {{ $log->subject }} <span class="uppercase font-semibold">[{{ $log->status }}]</span>
            </div>
        @endforeach
    </div>

    <div class="card-legal space-y-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">WhatsApp Business Cloud API Logs</h2>
        @foreach($whatsappLogs as $log)
            <div class="border-b border-slate-100 pb-1.5">
                <strong>{{ $log->recipient_number }}</strong> — {{ Str::limit($log->message_body, 90) }} <span class="uppercase font-semibold">[{{ $log->status }}]</span>
            </div>
        @endforeach
    </div>
</div>
@endsection
