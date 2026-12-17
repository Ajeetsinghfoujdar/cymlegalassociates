@extends('layouts.public')

@section('meta_title', $category->meta_title ?: ($category->name . ' | CYM Legal Associates'))
@section('meta_description', $category->meta_description ?: $category->short_description)

@section('content')
<section class="bg-navy-900 text-white py-14 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 space-y-3">
        <div class="text-xs uppercase tracking-wider text-gold-400">CYM Legal Associates • Practice Area</div>
        <h1 class="text-3xl sm:text-4xl font-serif font-bold">{{ $category->name }}</h1>
        @if($category->short_description)
            <p class="text-stone-200 max-w-3xl text-sm sm:text-base">{{ $category->short_description }}</p>
        @endif
        <div class="pt-2 flex flex-wrap gap-3">
            <a href="{{ route('enquiry.create', ['service' => $category->name]) }}" class="btn-gold w-full sm:w-auto text-center">Submit Enquiry for {{ $category->name }}</a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::firmWhatsapp()) }}?text={{ urlencode('Hello CYM Legal Associates, I need legal assistance regarding ' . $category->name . '.') }}"
               target="_blank"
               class="btn-outline-white w-full sm:w-auto text-center">WhatsApp Assistance</a>
        </div>
    </div>
</section>

<section class="py-10 sm:py-12 max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 min-w-0 space-y-8">
        @if(!empty($category->overview_html))
            <div class="card-legal space-y-4">
                <h2 class="text-xl font-serif font-bold text-navy-900">Overview &amp; Scope of Assistance</h2>
                <div class="prose-legal text-sm">
                    {!! $category->safeOverviewHtml() !!}
                </div>
            </div>
        @endif

        <!-- Sub Categories & Inside Services -->
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-xl sm:text-2xl font-serif font-bold text-navy-900">Specialized Sub-Categories &amp; Services</h2>
                    <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Select any sub-category or service below to connect via WhatsApp or open the enquiry form.</p>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                @forelse($category->subCategories as $sub)
                    <div class="card-legal !p-5 border-t-2 border-t-gold-500/80 hover:border-gold-500 hover:shadow-md transition flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <button type="button"
                                    data-parent="{{ $category->name }}"
                                    data-sub="{{ $sub->name }}"
                                    data-service="{{ $sub->name }}"
                                    data-summary="{{ $sub->description }}"
                                    onclick="openServiceConsultModal(this.dataset)"
                                    class="text-left w-full group">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-navy-900 text-base group-hover:text-gold-600 transition">{{ $sub->name }}</h3>
                                    <span class="shrink-0 rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[11px] font-semibold text-amber-800">
                                        {{ $sub->services->count() }} {{ Str::plural('Service', $sub->services->count()) }}
                                    </span>
                                </div>
                                @if($sub->description)
                                    <p class="text-xs sm:text-sm text-zinc-600 mt-1 leading-relaxed">{{ $sub->description }}</p>
                                @endif
                            </button>

                            @if($sub->services->isNotEmpty())
                                <div class="pt-2 border-t border-stone-100 space-y-1.5">
                                    @foreach($sub->services as $svc)
                                        <button type="button"
                                                data-parent="{{ $category->name }}"
                                                data-sub="{{ $sub->name }}"
                                                data-service="{{ $svc->title }}"
                                                data-summary="{{ $svc->short_description ?: $sub->description }}"
                                                onclick="openServiceConsultModal(this.dataset)"
                                                class="w-full text-left flex items-center justify-between gap-2 rounded-lg border border-stone-200/80 bg-stone-50/70 px-3 py-2 text-xs sm:text-sm font-medium text-navy-900 hover:bg-amber-50/60 hover:border-gold-500 transition group">
                                            <span>{{ $svc->title }}</span>
                                            <span class="text-gold-600 text-xs font-semibold shrink-0 group-hover:translate-x-0.5 transition-transform">Consult →</span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="pt-2 border-t border-stone-100 flex items-center justify-between gap-2">
                            <button type="button"
                                    data-parent="{{ $category->name }}"
                                    data-sub="{{ $sub->name }}"
                                    data-service="{{ $sub->name }}"
                                    data-summary="{{ $sub->description }}"
                                    onclick="openServiceConsultModal(this.dataset)"
                                    class="text-xs font-semibold text-navy-900 hover:text-gold-600 underline">
                                Enquire / WhatsApp for {{ $sub->name }} →
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full card-legal text-sm text-zinc-600">
                        Sub-categories for {{ $category->name }} are being updated. You can submit an enquiry using the sidebar option.
                    </div>
                @endforelse
            </div>
        </div>

        @if(!empty($category->faqs))
            <div class="card-legal space-y-4">
                <h2 class="text-xl font-serif font-bold text-navy-900">Frequently Asked Questions</h2>
                <div class="space-y-3">
                    @foreach($category->faqs as $faq)
                        <div class="border-b border-stone-200 pb-3 last:border-0">
                            <h3 class="text-sm font-semibold text-navy-900">{{ $faq['question'] ?? '' }}</h3>
                            <p class="text-sm text-zinc-600 mt-1">{{ $faq['answer'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <aside class="lg:col-span-4 min-w-0 space-y-6">
        <div class="card-legal bg-navy-900 text-white space-y-4">
            <h3 class="text-lg font-serif font-bold text-gold-400">Request Legal Assistance</h3>
            <p class="text-xs text-stone-300 leading-relaxed">All website enquiry forms connect directly to our central CRM and send instant confirmation emails to you and our coordinator.</p>
            <a href="{{ route('enquiry.create', ['service' => $category->name]) }}" class="btn-gold w-full">Open Enquiry Form</a>
            <div class="border-t border-navy-800 pt-3 text-xs space-y-1.5 text-stone-300">
                <div>Phone: {{ \App\Models\SiteSetting::firmPhone() }}</div>
                <div>Email: {{ \App\Models\SiteSetting::firmEmail() }}</div>
                <div><strong class="text-gold-400">Office 1:</strong> {{ \App\Models\SiteSetting::firmAddress() }}</div>
                @if(\App\Models\SiteSetting::firmAddress2())
                    <div><strong class="text-gold-400">Office 2:</strong> {{ \App\Models\SiteSetting::firmAddress2() }}</div>
                @endif
            </div>
        </div>
    </aside>
</section>

@include('public.partials.service-consultation-modal')
@endsection
