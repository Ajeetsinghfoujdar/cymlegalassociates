@extends('layouts.portal')

@section('title', 'Lead Management | CYM CRM')
@section('heading', 'Lead Management')

@section('content')
<form method="GET" class="flex gap-2 text-sm">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search lead code, name, email..." class="rounded border border-slate-300 px-3 py-1.5">
    <button type="submit" class="btn-navy !py-1.5 !px-3 !text-xs">Search</button>
</form>

<div class="card-legal overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr><th class="py-2">Lead Code</th><th>Name &amp; Contact</th><th>Interest</th><th>Source</th><th>Stage</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($leads as $lead)
                <tr>
                    <td class="py-2 font-semibold">{{ $lead->lead_code }}</td>
                    <td>{{ $lead->full_name }}<div class="text-slate-500">{{ $lead->email }} • {{ $lead->whatsapp_number }}</div></td>
                    <td>{{ $lead->service_interest }}</td>
                    <td>{{ $lead->source }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="stage" class="rounded border border-slate-300 px-2 py-1">
                                @foreach(['new','contacted','qualified','proposal_sent','converted','lost'] as $stage)
                                    <option value="{{ $stage }}" {{ $lead->stage === $stage ? 'selected' : '' }}>{{ $stage }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-navy !py-1 !px-2 !text-xs">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $leads->links() }}</div>
</div>
@endsection
