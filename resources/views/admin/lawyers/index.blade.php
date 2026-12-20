@extends('layouts.portal')

@section('title', 'Lawyer Management | CYM CRM')
@section('heading', 'Advocate & Lawyer Management')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex flex-wrap gap-2 text-sm w-full lg:w-auto">
        <input type="text" name="state" value="{{ request('state') }}" placeholder="State" class="rounded border border-slate-300 px-3 py-1.5 w-full sm:w-auto">
        <input type="text" name="city" value="{{ request('city') }}" placeholder="City" class="rounded border border-slate-300 px-3 py-1.5 w-full sm:w-auto">
        <select name="expertise" class="rounded border border-slate-300 px-3 py-1.5 w-full sm:w-auto">
            <option value="">All Practice Areas</option>
            @foreach(config('cyd.advocate_practice_areas') as $area)
                <option value="{{ $area }}" {{ request('expertise') === $area ? 'selected' : '' }}>{{ $area }}</option>
            @endforeach
        </select>
        <input type="number" name="min_experience" value="{{ request('min_experience') }}" placeholder="Min Exp" class="rounded border border-slate-300 px-3 py-1.5 w-full sm:w-24">
        <select name="status" class="rounded border border-slate-300 px-3 py-1.5 w-full sm:w-auto">
            <option value="">All Status</option>
            @foreach(['pending','approved','rejected','additional_info_requested'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-navy !py-1.5 !px-3 !text-xs">Search</button>
    </form>
    @if(auth()->user()->hasPermission('reports.view'))
        <a href="{{ route('admin.export', 'lawyers') }}" class="btn-gold !py-1.5 !px-3 !text-xs">Export CSV</a>
    @endif
</div>

<div class="card-legal overflow-x-auto">
    <table class="w-full min-w-[760px] text-sm text-left">
        <thead class="border-b border-slate-200 text-slate-500">
            <tr><th class="py-2">Reg #</th><th>Advocate</th><th>Bar Council</th><th>Location</th><th>Practice &amp; Exp</th><th>Status</th><th></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($advocates as $adv)
                <tr>
                    <td class="py-2 font-semibold">{{ $adv->registration_number }}</td>
                    <td>{{ $adv->full_name }}<div class="text-slate-500">{{ $adv->designation }} • {{ $adv->email }}</div></td>
                    <td>{{ $adv->bar_council_enrollment_number }}<div class="text-slate-500">{{ $adv->state_bar_council }}</div></td>
                    <td>{{ $adv->city }}, {{ $adv->country ?: $adv->state }}</td>
                    <td>{{ $adv->primary_practice_area }} ({{ $adv->years_of_experience }} yrs)</td>
                    <td><span class="uppercase font-semibold">{{ $adv->status }}</span></td>
                    <td class="whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('admin.lawyers.show', $adv) }}" class="btn-navy !py-1 !px-2.5 !text-xs">Verify / Review</a>
                            <form method="POST" action="{{ route('admin.lawyers.destroy', $adv) }}" class="inline" onsubmit="return confirm('Permanently delete advocate {{ addslashes($adv->full_name) }} ({{ $adv->registration_number }})? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-rose-700 transition">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $advocates->links() }}</div>
</div>
@endsection
