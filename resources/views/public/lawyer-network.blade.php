@extends('layouts.public')

@section('meta_title', $page?->meta_title ?? 'Lawyer Network Directory | CYM Legal Associates')
@section('meta_description', $page?->meta_description ?? 'Search verified advocates by Indian state, city, practice area, and years of experience.')

@section('content')
<section class="bg-navy-900 text-white py-12 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold">{{ $page?->h1_heading ?: 'Verified Lawyer Network Directory' }}</h1>
            <p class="text-sm text-slate-300 mt-1">{{ $page?->subtitle ?: 'Search verified advocates by Indian state, city, practice area, and years of experience.' }}</p>
        </div>
        <a href="{{ route('advocate.register') }}" class="btn-gold">Register as an Advocate</a>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-10 space-y-8">
    @if(!empty($page?->body_content))
        <div class="card-legal prose-legal text-sm">
            {!! $page->safeBodyHtml() !!}
        </div>
    @endif
    <form method="GET" action="{{ route('lawyer.network') }}" class="card-legal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <input type="text" name="state" value="{{ request('state') }}" placeholder="Country or State (e.g. India)" class="input-legal">
        <input type="text" name="city" value="{{ request('city') }}" placeholder="City (e.g. Ahmedabad)" class="input-legal">
        <select name="expertise" class="input-legal">
            <option value="">All Practice Areas</option>
            @foreach(config('cyd.advocate_practice_areas') as $area)
                <option value="{{ $area }}" {{ request('expertise') === $area ? 'selected' : '' }}>{{ $area }}</option>
            @endforeach
        </select>
        <input type="number" name="min_experience" value="{{ request('min_experience') }}" placeholder="Min Years Exp" class="input-legal">
        <button type="submit" class="btn-navy">Filter Directory</button>
    </form>

    <div class="grid md:grid-cols-3 gap-6">
        @forelse($advocates as $advocate)
            <div class="card-legal space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded">Verified {{ $advocate->designation ?: 'Advocate' }}</span>
                    <span class="text-sm text-slate-500">{{ $advocate->years_of_experience }} yrs exp</span>
                </div>
                <h2 class="font-bold text-navy-900 text-lg">{{ $advocate->full_name }}</h2>
                <div class="text-sm font-semibold text-gold-600">
                    {{ $advocate->primary_practice_area }}
                    @if($advocate->sub_practice_area)
                        <span class="text-slate-500 font-normal">• {{ $advocate->sub_practice_area }}</span>
                    @endif
                </div>
                <div class="text-sm text-slate-600">{{ $advocate->city }}@if($advocate->state || $advocate->country), {{ $advocate->state ?: $advocate->country }}@endif</div>
                @if($advocate->specialisation)
                    <div class="text-sm text-slate-600">Specialisation: {{ $advocate->specialisation }}</div>
                @elseif($advocate->educational_qualification)
                    <div class="text-sm text-slate-600">Qualification: {{ $advocate->educational_qualification }}</div>
                @endif
                @if($advocate->jurisdictions)
                    <div class="text-sm text-slate-600">Jurisdictions: {{ $advocate->jurisdictions }}</div>
                @endif
                <div class="text-sm text-slate-600">Languages: {{ $advocate->languages_known }}</div>
                @if($advocate->show_contact_in_directory)
                    <div class="text-sm text-navy-900 pt-2 border-t border-slate-100">{{ $advocate->email }}</div>
                @else
                    <div class="pt-2 border-t border-slate-100">
                        <a href="{{ route('enquiry.create') }}" class="text-sm font-semibold text-navy-900 underline">Request Consultation via CYM →</a>
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-full card-legal text-center text-sm text-slate-600">No verified advocates matched your filter criteria.</div>
        @endforelse
    </div>

    <div>{{ $advocates->links() }}</div>
</section>
@endsection
