@extends('layouts.portal')

@section('title', $case->case_id . ' | Advocate Case Workspace')
@section('heading', 'Advocate Case Workspace: ' . $case->case_id)

@section('content')
<div class="card-legal grid sm:grid-cols-3 gap-4 text-sm">
    <div><strong>Client:</strong> {{ $case->client?->full_name }}</div>
    <div><strong>Category:</strong> {{ $case->case_category }}</div>
    <div><strong>Court / Authority:</strong> {{ $case->court_authority ?? 'TBD' }}</div>
    <div><strong>Status:</strong> {{ strtoupper($case->current_status) }}</div>
    <div><strong>Next Hearing:</strong> {{ $case->next_hearing_date?->format('d M Y') ?? 'TBD' }}</div>
    <div><strong>Deadlines:</strong> {{ $case->important_deadlines ?? 'None' }}</div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-6 space-y-6">
        <form method="POST" action="{{ route('cases.updates.store', $case) }}" enctype="multipart/form-data" class="card-legal space-y-3">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Publish Chronological Daily Case Update</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm font-semibold">New Status</label>
                    <select name="new_status" class="input-legal">
                        @foreach(['open', 'active', 'pending', 'hearing_scheduled', 'completed', 'closed'] as $st)
                            <option value="{{ $st }}" {{ $case->current_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold">Next Hearing Date</label>
                    <input type="date" name="next_hearing_date" value="{{ $case->next_hearing_date?->format('Y-m-d') }}" class="input-legal">
                </div>
            </div>
            <div>
                <label class="text-sm font-semibold">Work Completed *</label>
                <textarea name="work_completed" rows="3" required class="input-legal"></textarea>
            </div>
            <div>
                <label class="text-sm font-semibold">Next Action</label>
                <input type="text" name="next_action" class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold">Confidential Internal Notes (Never shared with client)</label>
                <textarea name="internal_notes" rows="2" class="input-legal"></textarea>
            </div>
            <div>
                <label class="text-sm font-semibold">Supporting Documents</label>
                <input type="file" name="supporting_documents[]" multiple class="input-legal">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_client_visible" value="1" checked>
                <span>Client-Visible Update (triggers Email &amp; consented WhatsApp notification)</span>
            </label>
            <button type="submit" class="btn-gold">Save Chronological Update</button>
        </form>

        <form method="POST" action="{{ route('cases.documents.store', $case) }}" enctype="multipart/form-data" class="card-legal space-y-3">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Upload Private Case Document</h2>
            <input type="text" name="title" placeholder="Document Title" required class="input-legal">
            <input type="file" name="document" required class="input-legal">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_client_visible" value="1">
                <span>Allow Client Download</span>
            </label>
            <button type="submit" class="btn-navy">Upload Document</button>
        </form>
    </div>

    <div class="lg:col-span-6 space-y-6">
        <div class="card-legal space-y-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">Chronological History (Immutable)</h2>
            @forelse($case->updates as $upd)
                <div class="rounded border border-slate-200 p-3 text-sm space-y-1">
                    <div class="flex justify-between text-slate-500">
                        <span>{{ $upd->update_datetime->format('d M Y, h:i A') }} by {{ $upd->updater?->name }}</span>
                        <span class="font-semibold">{{ $upd->previous_status }} → {{ $upd->new_status }}</span>
                    </div>
                    <div>{{ $upd->work_completed }}</div>
                    @if($upd->internal_notes)
                        <div class="bg-amber-50 text-amber-900 p-2 rounded mt-1"><strong>Internal Note:</strong> {{ $upd->internal_notes }}</div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No updates yet.</p>
            @endforelse
        </div>

        <div class="card-legal space-y-2">
            <h2 class="text-lg font-serif font-bold text-navy-900">Case Documents</h2>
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
