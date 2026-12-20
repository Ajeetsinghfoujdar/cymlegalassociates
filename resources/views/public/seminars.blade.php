@extends('layouts.public')

@section('meta_title', $page?->meta_title ?? 'Seminars & Events | CYM Legal Associates')
@section('meta_description', $page?->meta_description ?? 'Register for upcoming online, offline, and hybrid legal and immigration awareness sessions.')

@section('content')
<section class="bg-navy-900 text-white py-12 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-serif font-bold">{{ $page?->h1_heading ?: 'Legal Awareness Seminars & Events' }}</h1>
        <p class="text-sm text-slate-300 mt-1">{{ $page?->subtitle ?: 'Register for upcoming online, offline, and hybrid legal and immigration awareness sessions.' }}</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-10 space-y-8">
    @if(!empty($page?->body_content))
        <div class="card-legal prose-legal text-sm">
            {!! $page->safeBodyHtml() !!}
        </div>
    @endif
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
        @forelse($seminars as $seminar)
            <div class="card-legal flex flex-col justify-between space-y-4">
                <div>
                    <div class="text-sm font-semibold text-gold-600">
                        {{ $seminar->seminar_date->format('d M Y') }} • {{ $seminar->seminar_time }} • {{ $seminar->mode }}
                    </div>
                    <h2 class="font-bold text-navy-900 text-lg mt-1">{{ $seminar->title }}</h2>
                    <p class="text-sm text-slate-600 mt-2">{{ Str::limit($seminar->description, 150) }}</p>
                    <div class="text-sm text-slate-700 mt-3 space-y-1">
                        <div><strong>Speaker:</strong> {{ $seminar->speaker_name }}</div>
                        <div><strong>Venue:</strong> {{ $seminar->venue }}</div>
                        <div><strong>Seats Left:</strong> {{ $seminar->seatsRemaining() }} / {{ $seminar->max_participants }}</div>
                        <div><strong>Fee:</strong> {{ $seminar->registration_fee > 0 ? 'INR ' . number_format((float) $seminar->registration_fee, 2) : 'Free' }}</div>
                    </div>
                </div>
                <a href="{{ route('seminars.show', $seminar) }}" class="btn-gold w-full">View &amp; Register</a>
            </div>
        @empty
            <div class="col-span-full card-legal text-center text-sm text-slate-600">No seminars scheduled yet.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $seminars->links() }}</div>
</section>
@endsection
