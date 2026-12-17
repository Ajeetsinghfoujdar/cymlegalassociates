@extends('layouts.portal')

@section('title', $case->case_id . ' | Client Case Tracker')
@section('heading', 'Case Details: ' . $case->case_id)

@section('content')
<div class="card-legal grid sm:grid-cols-3 gap-4 text-sm">
    <div><strong>Title:</strong> {{ $case->title }}</div>
    <div><strong>Case Number:</strong> {{ $case->case_number ?? 'Pending Filing' }}</div>
    <div><strong>Court / Authority:</strong> {{ $case->court_authority ?? 'TBD' }}</div>
    <div><strong>Status:</strong> {{ strtoupper($case->current_status) }}</div>
    <div><strong>Next Hearing Date:</strong> {{ $case->next_hearing_date?->format('d M Y') ?? 'TBD' }}</div>
    <div><strong>Assigned Advocate:</strong> {{ $case->assignedAdvocate?->full_name ?? 'Assigned Team' }}</div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 card-legal space-y-4">
        <h2 class="text-lg font-serif font-bold text-navy-900">Chronological Daily Case Updates</h2>
        <div class="space-y-3">
            @forelse($case->clientVisibleUpdates as $update)
                <div class="rounded-lg border border-slate-200 p-4 text-sm space-y-1">
                    <div class="flex justify-between text-slate-500">
                        <span>{{ $update->update_datetime->format('d M Y, h:i A') }}</span>
                        <span class="font-semibold text-navy-900">{{ $update->previous_status }} → {{ $update->new_status }}</span>
                    </div>
                    <div class="text-slate-800"><strong>Work Completed:</strong> {{ $update->work_completed }}</div>
                    @if($update->next_action)
                        <div class="text-slate-700"><strong>Next Action:</strong> {{ $update->next_action }}</div>
                    @endif
                    @if($update->next_hearing_date)
                        <div class="text-gold-600 font-semibold">Next Hearing: {{ $update->next_hearing_date->format('d M Y') }}</div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">No client-visible updates published yet.</p>
            @endforelse
        </div>
    </div>

    <div class="lg:col-span-5 space-y-6">
        <div class="card-legal space-y-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">Authorized Case Documents</h2>
            @forelse($case->documents as $doc)
                <div class="flex items-center justify-between text-sm border-b border-slate-100 pb-2">
                    <div>
                        <div class="font-semibold">{{ $doc->title }}</div>
                        <div class="text-slate-500">{{ $doc->original_name }}</div>
                    </div>
                    <a href="{{ route('cases.documents.download', $doc) }}" class="btn-navy !py-1 !px-3 !text-xs">Download</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">No authorized documents yet.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('cases.documents.store', $case) }}" enctype="multipart/form-data" class="card-legal space-y-3">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Upload Requested Document</h2>
            <input type="text" name="title" placeholder="Document Title" required class="input-legal">
            <input type="file" name="document" required class="input-legal">
            <button type="submit" class="btn-gold w-full">Upload Securely</button>
        </form>
    </div>
</div>
@endsection
