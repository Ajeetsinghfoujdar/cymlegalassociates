@extends('layouts.portal')

@section('title', 'Career Applications | CYM CRM')
@section('heading', 'Career Applications')

@section('content')
<div class="card-legal !p-4 sm:!p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-slate-600">
            Showing applications submitted from the public <a href="{{ route('careers') }}" target="_blank" class="font-semibold text-navy-900 underline">Careers Page</a> (CV upload is optional).
        </div>
        <form method="GET" class="flex flex-wrap items-center gap-2 text-sm w-full lg:w-auto">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, email, position..." class="rounded-lg border border-slate-300 px-3 py-1.5 flex-1 min-w-[200px]">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5">
                <option value="">All Statuses</option>
                @foreach(['new', 'shortlisted', 'interviewed', 'hired', 'archived'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-navy !py-1.5 !px-3.5 !text-xs">Filter</button>
        </form>
    </div>
</div>

<div class="card-legal !p-0 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[780px] text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3 pl-5 pr-3">ID &amp; Date</th>
                    <th class="py-3 px-3">Applicant</th>
                    <th class="py-3 px-3">Position &amp; Qual</th>
                    <th class="py-3 px-3">CV / Notes</th>
                    <th class="py-3 px-3">Status Update</th>
                    <th class="py-3 pl-3 pr-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($applications as $app)
                    <tr class="hover:bg-slate-50/80 align-top">
                        <td class="py-3.5 pl-5 pr-3 whitespace-nowrap">
                            <div class="font-bold text-navy-900">{{ $app->application_code }}</div>
                            <div class="text-xs text-slate-500">{{ $app->created_at->format('d M Y') }}</div>
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="font-semibold text-navy-900">{{ $app->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $app->email }} • {{ $app->whatsapp_number }}</div>
                            <div class="text-xs text-slate-500">{{ $app->city }}</div>
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="font-medium text-navy-900">{{ $app->position }}</div>
                            @if($app->qualification_experience)
                                <div class="text-xs text-slate-600">{{ $app->qualification_experience }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-xs space-y-1">
                            @if($app->cv_path)
                                <a href="{{ route('admin.careers.cv', $app) }}" class="inline-flex items-center rounded bg-navy-900 text-gold-400 px-2 py-0.5 font-semibold hover:bg-navy-800">
                                    Download CV ({{ $app->cv_original_name }})
                                </a>
                            @else
                                <span class="text-slate-400">No CV attached</span>
                            @endif
                            @if($app->cover_note)
                                <p class="text-slate-600 max-w-xs">{{ Str::limit($app->cover_note, 110) }}</p>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            <form method="POST" action="{{ route('admin.careers.update', $app) }}" class="flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                    @foreach(['new', 'shortlisted', 'interviewed', 'hired', 'archived'] as $st)
                                        <option value="{{ $st }}" {{ $app->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-navy !py-1 !px-2.5 !text-xs">Save</button>
                            </form>
                        </td>
                        <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.careers.destroy', $app) }}" onsubmit="return confirm('Delete application {{ $app->application_code }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" title="Delete" aria-label="Delete"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition">
                                    <x-action-icon type="delete" />
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500">No career applications received yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($applications->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100">{{ $applications->links() }}</div>
    @endif
</div>
@endsection
