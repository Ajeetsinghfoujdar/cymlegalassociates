@extends('layouts.portal')

@section('title', 'Reports & Analytics | CYM CRM')
@section('heading', 'Reports & Analytics')

@section('content')
<div class="flex flex-wrap gap-3">
    <a href="{{ route('admin.export', 'enquiries') }}" class="btn-navy !text-xs">Export Enquiries CSV</a>
    <a href="{{ route('admin.export', 'clients') }}" class="btn-navy !text-xs">Export Clients CSV</a>
    <a href="{{ route('admin.export', 'cases') }}" class="btn-navy !text-xs">Export Cases CSV</a>
    <a href="{{ route('admin.export', 'lawyers') }}" class="btn-navy !text-xs">Export Lawyers CSV</a>
</div>

<div class="grid md:grid-cols-3 gap-6 text-sm">
    <div class="card-legal space-y-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">Enquiries by Service</h2>
        @foreach($enquiriesByService as $row)
            <div class="flex justify-between border-b border-slate-100 py-1"><span>{{ $row->service_required }}</span><strong>{{ $row->total }}</strong></div>
        @endforeach
    </div>
    <div class="card-legal space-y-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">Cases by Status</h2>
        @foreach($casesByStatus as $row)
            <div class="flex justify-between border-b border-slate-100 py-1"><span>{{ strtoupper($row->current_status) }}</span><strong>{{ $row->total }}</strong></div>
        @endforeach
    </div>
    <div class="card-legal space-y-2">
        <h2 class="text-lg font-serif font-bold text-navy-900">Approved Lawyers by State</h2>
        @foreach($lawyersByState as $row)
            <div class="flex justify-between border-b border-slate-100 py-1"><span>{{ $row->state }}</span><strong>{{ $row->total }}</strong></div>
        @endforeach
    </div>
</div>
@endsection
