@extends('layouts.portal')

@section('title', $case->case_id . ' | Case Management')
@section('heading', 'Case Management: ' . $case->case_id)

@section('content')
<form method="POST" action="{{ route('admin.cases.update', $case) }}" class="card-legal grid sm:grid-cols-3 gap-3 text-sm">
    @csrf @method('PATCH')
    <div><label class="font-semibold">Client</label><div class="mt-1">{{ $case->client?->full_name }} ({{ $case->client?->client_code }})</div></div>
    <div>
        <label class="font-semibold">Assigned Advocate</label>
        <select name="assigned_advocate_id" class="input-legal">
            <option value="">Unassigned</option>
            @foreach($advocates as $a)<option value="{{ $a->id }}" {{ $case->assigned_advocate_id === $a->id ? 'selected' : '' }}>{{ $a->full_name }}</option>@endforeach
        </select>
    </div>
    <div><label class="font-semibold">Case Number</label><input type="text" name="case_number" value="{{ $case->case_number }}" class="input-legal"></div>
    <div><label class="font-semibold">Court / Authority</label><input type="text" name="court_authority" value="{{ $case->court_authority }}" class="input-legal"></div>
    <div><label class="font-semibold">Next Hearing Date</label><input type="date" name="next_hearing_date" value="{{ $case->next_hearing_date?->format('Y-m-d') }}" class="input-legal"></div>
    <div><label class="font-semibold">Important Deadlines</label><input type="text" name="important_deadlines" value="{{ $case->important_deadlines }}" class="input-legal"></div>
    <div class="sm:col-span-3"><label class="font-semibold">Internal Case Notes (Confidential)</label><textarea name="internal_notes" rows="2" class="input-legal">{{ $case->internal_notes }}</textarea></div>
    <button type="submit" class="btn-navy w-fit">Update Case Details</button>
</form>

<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-6 min-w-0 space-y-6">
        <form method="POST" action="{{ route('cases.updates.store', $case) }}" enctype="multipart/form-data" class="card-legal space-y-3 text-sm">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Add Chronological Daily Case Update</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                <select name="new_status" class="input-legal">
                    @foreach(['open','active','pending','hearing_scheduled','completed','closed'] as $st)
                        <option value="{{ $st }}" {{ $case->current_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <input type="date" name="next_hearing_date" value="{{ $case->next_hearing_date?->format('Y-m-d') }}" class="input-legal">
            </div>
            <textarea name="work_completed" rows="3" required placeholder="Work Completed *" class="input-legal"></textarea>
            <input type="text" name="next_action" placeholder="Next Action" class="input-legal">
            <textarea name="internal_notes" rows="2" placeholder="Confidential Internal Advocate Notes (Never sent to client)" class="input-legal"></textarea>
            <input type="file" name="supporting_documents[]" multiple class="input-legal">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_client_visible" value="1" checked> Publish as Client-Visible (Email &amp; Consented WhatsApp)</label>
            <button type="submit" class="btn-gold">Publish Chronological Update</button>
        </form>

        <form method="POST" action="{{ route('cases.documents.store', $case) }}" enctype="multipart/form-data" class="card-legal space-y-3 text-sm">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Upload Private Case Document</h2>
            <input type="text" name="title" placeholder="Document Title *" required class="input-legal">
            <input type="file" name="document" required class="input-legal">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_client_visible" value="1"> Visible to Client Portal</label>
            <button type="submit" class="btn-navy">Upload Document</button>
        </form>
    </div>

    <div class="lg:col-span-6 min-w-0 space-y-6">
        <div class="card-legal space-y-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">Chronological Updates Log</h2>
            @forelse($case->updates as $upd)
                <div class="rounded border border-slate-200 p-3 text-sm space-y-1">
                    <div class="flex flex-wrap justify-between gap-2 text-slate-500">
                        <span>{{ $upd->update_datetime->format('d M Y, h:i A') }} • {{ $upd->updater?->name }}</span>
                        <span class="font-semibold">{{ $upd->previous_status }} → {{ $upd->new_status }}</span>
                    </div>
                    <div>{{ $upd->work_completed }}</div>
                    <div class="text-sm text-slate-500">Email: {{ $upd->email_delivery_status }} | WhatsApp: {{ $upd->whatsapp_delivery_status }}</div>
                    @if($upd->internal_notes)
                        <div class="bg-amber-50 p-2 rounded text-amber-900"><strong>Internal Note:</strong> {{ $upd->internal_notes }}</div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No updates yet.</p>
            @endforelse
        </div>

        <div class="card-legal space-y-2">
            <h2 class="text-lg font-serif font-bold text-navy-900">Case Documents (Private Storage)</h2>
            @foreach($case->documents as $doc)
                <div class="flex items-center justify-between text-sm border-b border-slate-100 pb-2">
                    <span>{{ $doc->title }} ({{ $doc->original_name }})</span>
                    <a href="{{ route('cases.documents.download', $doc) }}" class="text-navy-900 underline font-semibold">Download</a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
