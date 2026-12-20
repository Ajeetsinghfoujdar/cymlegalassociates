@extends('layouts.public')

@section('meta_title', $sector->meta_title ?: ($sector->name . ' | Sectors | CYM Legal Associates'))
@section('meta_description', $sector->meta_description ?: $sector->short_description)

@section('content')
<section class="bg-navy-900 text-white py-12 sm:py-14 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 space-y-3">
        <div class="text-xs uppercase tracking-wider text-gold-400">
            <a href="{{ route('sectors.index') }}" class="hover:underline">Sectors</a> • CYM Legal Associates
        </div>
        <h1 class="text-3xl sm:text-4xl font-serif font-bold">{{ $sector->name }}</h1>
        @if($sector->short_description)
            <p class="text-stone-200 max-w-3xl text-sm sm:text-base">{{ $sector->short_description }}</p>
        @endif
        <div class="pt-2 flex flex-wrap gap-3">
            <button type="button"
                    data-parent="Industry Sectors"
                    data-sub="{{ $sector->name }}"
                    data-service="{{ $sector->name }}"
                    data-summary="{{ $sector->short_description }}"
                    onclick="openServiceConsultModal(this.dataset)"
                    class="btn-gold w-full sm:w-auto text-center">
                Consult for {{ $sector->name }}
            </button>
            <a href="{{ route('enquiry.create', ['service' => $sector->name]) }}" class="btn-outline-white w-full sm:w-auto text-center">Open Enquiry Form</a>
        </div>
    </div>
</section>

<section class="py-10 sm:py-12 max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 min-w-0 space-y-8">
        <div class="card-legal space-y-4">
            <h2 class="text-xl font-serif font-bold text-navy-900">Sector Legal Scope &amp; Advisory</h2>
            <div class="prose-legal text-sm sm:text-base">
                {!! $sector->safeOverviewHtml() !!}
            </div>
        </div>

        <div class="space-y-3">
            <h2 class="text-lg font-serif font-bold text-navy-900">Explore Other Sectors</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($otherSectors as $other)
                    <a href="{{ route('sectors.show', $other->slug) }}" class="rounded-xl border border-stone-200 bg-white px-4 py-3 text-xs sm:text-sm font-semibold text-navy-900 hover:border-gold-500 hover:text-gold-600 transition">
                        {{ $other->name }} →
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <aside class="lg:col-span-4 min-w-0 space-y-6">
        <div class="card-legal bg-navy-900 text-white space-y-4">
            <h3 class="text-lg font-serif font-bold text-gold-400">Request Sector Consultation</h3>
            <p class="text-sm text-stone-300">Connect directly with our advocates and documentation coordinators for matters in <strong>{{ $sector->name }}</strong>.</p>
            <a href="{{ route('enquiry.create', ['service' => $sector->name]) }}" class="btn-gold w-full">Open Enquiry Form</a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::firmWhatsapp()) }}?text={{ urlencode('Hello CYM Legal Associates, I need legal assistance in the ' . $sector->name . ' sector.') }}"
               target="_blank"
               class="btn-outline-white w-full">
                Chat on WhatsApp
            </a>
            <div class="text-xs text-stone-300 pt-2 border-t border-navy-700 space-y-1">
                <div>Phone: {{ \App\Models\SiteSetting::firmPhone() }}</div>
                <div>Email: {{ \App\Models\SiteSetting::firmEmail() }}</div>
            </div>
        </div>
    </aside>
</section>

@include('public.partials.service-consultation-modal')
@endsection
