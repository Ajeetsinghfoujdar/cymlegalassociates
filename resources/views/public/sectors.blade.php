@extends('layouts.public')

@section('meta_title', 'Sectors | CYM Legal Associates')
@section('meta_description', 'Industry-focused legal advisory, compliance, contracts, and litigation support across 20+ specialized sectors by CYM Legal Associates.')

@section('content')
<section class="bg-navy-900 text-white py-12 sm:py-14 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 space-y-3">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-gold-400">CYM Legal Associates • Industry Expertise</span>
        <h1 class="text-3xl sm:text-4xl font-serif font-bold">Industry Sectors</h1>
        <p class="text-stone-200 max-w-3xl text-sm sm:text-base">
            Focused commercial, regulatory, transactional, and dispute resolution representation tailored to your industry sector.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-10 sm:py-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($sectors as $idx => $sector)
            <a href="{{ route('sectors.show', $sector->slug) }}"
               class="card-legal border-t-2 border-t-gold-500/80 hover:border-gold-500 hover:-translate-y-0.5 hover:shadow-md transition-all flex flex-col justify-between group">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-gold-600 mb-1.5">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</div>
                    <h2 class="font-bold text-navy-950 text-base group-hover:text-gold-600 transition-colors">{{ $sector->name }}</h2>
                    @if($sector->short_description)
                        <p class="text-xs sm:text-sm text-zinc-600 mt-2 leading-relaxed">{{ Str::limit($sector->short_description, 105) }}</p>
                    @endif
                </div>
                <span class="mt-4 pt-3 border-t border-stone-100 text-xs font-semibold text-navy-900 group-hover:text-gold-600">
                    Explore Sector Services →
                </span>
            </a>
        @endforeach
    </div>
</section>
@endsection
