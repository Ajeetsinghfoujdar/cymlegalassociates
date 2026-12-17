@extends('layouts.portal')

@section('title', 'Client Management | CYM CRM')
@section('heading', 'Client Management')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex gap-2 text-sm">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search client code, name, email..." class="rounded border border-slate-300 px-3 py-1.5">
        <button type="submit" class="btn-navy !py-1.5 !px-3 !text-xs">Search</button>
    </form>
    @if(auth()->user()->hasPermission('reports.view'))
        <a href="{{ route('admin.export', 'clients') }}" class="btn-gold !py-1.5 !px-3 !text-xs">Export CSV</a>
    @endif
</div>

<form method="POST" action="{{ route('admin.clients.store') }}" class="card-legal grid sm:grid-cols-4 gap-3 text-sm">
    @csrf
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

<div class="card-legal overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr><th class="py-2">Code</th><th>Name &amp; Contact</th><th>Location</th><th>Cases</th><th>Consent</th><th>Data Retention</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($clients as $client)
                <tr>
                    <td class="py-2 font-semibold">{{ $client->client_code }}</td>
                    <td>{{ $client->full_name }}<div class="text-slate-500">{{ $client->email }} • {{ $client->whatsapp_number }}</div></td>
                    <td>{{ $client->city }}, {{ $client->country }}</td>
                    <td>{{ $client->cases_count }}</td>
                    <td>Mkt: {{ $client->marketing_consent ? 'Yes' : 'No' }} / WA: {{ $client->whatsapp_consent ? 'Yes' : 'No' }}</td>
                    <td>
                        @if(auth()->user()->hasPermission('consent.manage'))
                            <form method="POST" action="{{ route('admin.clients.anonymize', $client) }}" onsubmit="return confirm('Anonymize client PII per GDPR/DPDP?')">
                                @csrf
                                <button type="submit" class="text-rose-700 underline text-sm">Anonymize PII</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $clients->links() }}</div>
</div>
@endsection
