@extends('layouts.public')

@section('meta_title', $page->meta_title ?? $page->title ?? '')
@section('meta_description', $page->meta_description ?? $page->subtitle ?? '')
@section('canonical_url', $page->canonical_url ?? url()->current())

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => $page->schema_type ?? 'LegalService',
    'name' => $page->title,
    'description' => $page->meta_description ?? $page->subtitle,
    'url' => url()->current(),
    'provider' => [
        '@type' => 'LegalService',
        'name' => 'CYM Legal Associates',
        'url' => url('/'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<section class="bg-navy-900 text-white py-14 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 space-y-3">
        <div class="text-xs uppercase tracking-wider text-gold-400">CYM Legal Associates • Chavda • Yagnik • Modi</div>
        <h1 class="text-3xl sm:text-4xl font-serif font-bold">{{ $page->h1_heading ?: $page->title }}</h1>
        <p class="text-stone-200 max-w-3xl text-sm sm:text-base">{{ $page->subtitle }}</p>
        <div class="pt-2 flex flex-wrap gap-3">
            <a href="{{ route('enquiry.create', ['service' => $page->title]) }}" class="btn-gold w-full sm:w-auto text-center">Submit Enquiry for {{ $page->title }}</a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::firmWhatsapp()) }}" target="_blank" class="btn-outline-white w-full sm:w-auto text-center">WhatsApp Assistance</a>
        </div>
    </div>
</section>

<section class="py-10 sm:py-12 max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 min-w-0 space-y-8">
        <div class="card-legal space-y-4">
            <h2 class="text-xl font-serif font-bold text-navy-900">Overview &amp; Scope of Assistance</h2>
            <div class="prose-legal text-sm">
                {!! $page->safeBodyHtml() !!}
            </div>
        </div>

        @isset($matchedServiceCategory)
            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-serif font-bold text-navy-900">Sub-Categories &amp; Specialized Services under {{ $matchedServiceCategory->name }}</h2>
                    <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Click any sub-category or service to contact via WhatsApp or open the enquiry form.</p>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($matchedServiceCategory->subCategories as $sub)
                        <div class="card-legal !p-5 border-t-2 border-t-gold-500/80 hover:border-gold-500 transition space-y-3">
                            <button type="button"
                                    data-parent="{{ $matchedServiceCategory->name }}"
                                    data-sub="{{ $sub->name }}"
                                    data-service="{{ $sub->name }}"
                                    data-summary="{{ $sub->description }}"
                                    onclick="openServiceConsultModal(this.dataset)"
                                    class="text-left w-full group">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-navy-900 group-hover:text-gold-600 transition">{{ $sub->name }}</h3>
                                    <span class="rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[11px] font-semibold text-amber-800">{{ $sub->services->count() }} Services</span>
                                </div>
                                @if($sub->description)
                                    <p class="text-xs sm:text-sm text-zinc-600 mt-1">{{ $sub->description }}</p>
                                @endif
                            </button>
                            @if($sub->services->isNotEmpty())
                                <div class="pt-2 border-t border-stone-100 space-y-1.5">
                                    @foreach($sub->services as $svc)
                                        <button type="button"
                                                data-parent="{{ $matchedServiceCategory->name }}"
                                                data-sub="{{ $sub->name }}"
                                                data-service="{{ $svc->title }}"
                                                data-summary="{{ $svc->short_description ?: $sub->description }}"
                                                onclick="openServiceConsultModal(this.dataset)"
                                                class="w-full text-left flex items-center justify-between gap-2 rounded-lg border border-stone-200/80 bg-stone-50/70 px-3 py-1.5 text-xs sm:text-sm font-medium text-navy-900 hover:bg-amber-50/60 hover:border-gold-500 transition">
                                            <span>{{ $svc->title }}</span>
                                            <span class="text-gold-600 text-xs font-semibold shrink-0">Consult →</span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endisset

        @isset($serviceCategories)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($serviceCategories as $cat)
                    <a href="{{ route('services.category.show', $cat->slug) }}" class="card-legal border-t-2 border-t-gold-500/80 hover:-translate-y-0.5 hover:border-gold-500 hover:shadow-md transition-all flex flex-col justify-between group">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-navy-900 text-gold-400 flex items-center justify-center mb-3 group-hover:bg-gold-500 group-hover:text-navy-950 transition">
                                <x-service-icon :slug="$cat->icon_key ?: $cat->slug" />
                            </div>
                            <h3 class="font-bold text-navy-900 group-hover:text-gold-600 transition">{{ $cat->name }}</h3>
                            <p class="text-sm text-zinc-600 mt-1">{{ Str::limit($cat->short_description, 95) }}</p>
                        </div>
                        <span class="mt-3 text-xs font-semibold text-gold-600">{{ $cat->sub_categories_count }} Sub Categories • {{ $cat->services_count }} Services →</span>
                    </a>
                @endforeach
            </div>
        @elseif(isset($servicePages))
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($servicePages as $sp)
                    <a href="{{ route('website.page', $sp->slug) }}" class="card-legal border-t-2 border-t-gold-500/80 hover:-translate-y-0.5 hover:border-gold-500 hover:shadow-md transition-all flex flex-col justify-between group">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-navy-900 text-gold-400 flex items-center justify-center mb-3 group-hover:bg-gold-500 group-hover:text-navy-950 transition">
                                <x-service-icon :slug="$sp->slug" />
                            </div>
                            <h3 class="font-bold text-navy-900 group-hover:text-gold-600 transition">{{ $sp->title }}</h3>
                            <p class="text-sm text-zinc-600 mt-1">{{ Str::limit($sp->subtitle, 95) }}</p>
                        </div>
                        <span class="mt-3 text-xs font-semibold text-gold-600">Explore Service →</span>
                    </a>
                @endforeach
            </div>
        @endisset

        @isset($sectors)
            @if($sectors->isNotEmpty())
                <div class="pt-4 space-y-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-gold-600">Industry Focus</span>
                        <h2 class="text-xl font-serif font-bold text-navy-900 mt-0.5">Industry Sectors</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($sectors as $sec)
                            <a href="{{ route('sectors.show', $sec->slug) }}" class="rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm font-semibold text-navy-900 hover:border-gold-500 hover:text-gold-600 transition flex items-center justify-between gap-2">
                                <span>{{ $sec->name }}</span>
                                <span class="text-gold-600 text-xs shrink-0">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endisset

        @isset($advocates)
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach($advocates as $member)
                    @php
                        $memberSpec = $member->specialisation ?: ($member->sub_practice_area ?: ($member->educational_qualification ?: $member->primary_practice_area));
                        $memberJur = $member->jurisdictions ?: trim(($member->state ? $member->state . ', ' : '') . ($member->country ?: 'India'), ', ');
                    @endphp
                    <div class="card-legal space-y-1.5">
                        <h3 class="font-bold text-navy-900">{{ $member->full_name }}</h3>
                        <div class="text-sm text-gold-600 font-semibold">{{ $member->designation }}</div>
                        <div class="text-xs text-zinc-500">{{ $member->city }}@if($member->state || $member->country), {{ $member->state ?: $member->country }}@endif</div>
                        <div class="text-sm text-zinc-600 pt-2 border-t border-stone-100"><strong>Specialisation:</strong> {{ $memberSpec }}</div>
                        <div class="text-sm text-zinc-600"><strong>Practice Areas:</strong> {{ $member->primary_practice_area }}@if($member->sub_practice_area) • {{ $member->sub_practice_area }}@endif</div>
                        <div class="text-sm text-zinc-600"><strong>Jurisdictions:</strong> {{ $memberJur }}</div>
                        <div class="text-sm text-zinc-600"><strong>Languages:</strong> {{ $member->languages_known ?: 'English, Hindi' }}</div>
                    </div>
                @endforeach
            </div>
        @endisset

        @isset($stories)
            <div class="space-y-4">
                @foreach($stories as $story)
                    <div class="card-legal border-l-4 border-l-gold-500">
                        <div class="text-xs font-semibold text-gold-600">{{ $story->service_category }}</div>
                        <div class="prose-legal text-sm text-zinc-700 mt-1">{!! $story->safeQuoteHtml() !!}</div>
                        <div class="text-sm font-semibold text-navy-900 mt-2">{{ $story->client_name }}@if($story->client_location) ({{ $story->client_location }})@endif</div>
                    </div>
                @endforeach
            </div>
        @endisset

        @isset($posts)
            <div class="grid sm:grid-cols-2 gap-5">
                @foreach($posts as $post)
                    <article class="card-legal flex flex-col justify-between">
                        <div>
                            @php $postImg = \App\Models\SiteSetting::mediaUrl($post->featured_image_path); @endphp
                            @if($postImg)
                                <img src="{{ $postImg }}" alt="{{ $post->image_alt_text ?? $post->title }}" class="w-full h-44 object-cover rounded-lg mb-3 border border-stone-200">
                            @endif
                            <div class="text-xs font-semibold text-gold-600">{{ $post->category }} • {{ $post->published_at?->format('d M Y') }}</div>
                            <h3 class="font-bold text-navy-900 mt-1">{{ $post->title }}</h3>
                            <p class="text-sm text-zinc-600 mt-2">{{ $post->excerpt }}</p>
                        </div>
                        <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 inline-block text-sm font-semibold text-navy-900 underline">Read Full Update →</a>
                    </article>
                @endforeach
            </div>
            <div>{{ $posts->links() }}</div>
        @endisset

        @if(!empty($page->faqs))
            <div class="card-legal space-y-4">
                <h2 class="text-xl font-serif font-bold text-navy-900">Frequently Asked Questions</h2>
                <div class="space-y-3">
                    @foreach($page->faqs as $faq)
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
        <div class="card-legal bg-navy-900 text-white border-0 space-y-4">
            <h3 class="font-serif font-bold text-lg text-gold-400">Request Legal Assistance</h3>
            <p class="text-sm text-stone-300">All website enquiry forms connect directly to our central CRM and assign your matter to a dedicated coordinator.</p>
            <a href="{{ route('enquiry.create') }}" class="btn-gold w-full">Open Enquiry Form</a>
            <div class="text-sm text-stone-300 pt-2 border-t border-navy-700 space-y-1.5">
                <div>Phone: {{ \App\Models\SiteSetting::firmPhone() }}</div>
                <div>Email: {{ \App\Models\SiteSetting::firmEmail() }}</div>
                <div class="text-xs pt-1"><strong class="text-gold-400">Office 1:</strong> {{ \App\Models\SiteSetting::firmAddress() }}</div>
                @if(\App\Models\SiteSetting::firmAddress2() !== '')
                    <div class="text-xs"><strong class="text-gold-400">Office 2:</strong> {{ \App\Models\SiteSetting::firmAddress2() }}</div>
                @endif
            </div>
        </div>
    </aside>
</section>

@if(in_array($page->slug, ['about', 'founder-leadership'], true))
<section class="py-14 bg-[#FAF8F3] border-y border-stone-200">
    <div class="max-w-7xl mx-auto px-4 space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-gold-600">Founding Leadership</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-navy-950 mt-1">Meet Our Founding Partners</h2>
                <p class="text-sm text-zinc-600 mt-1">Chavda • Yagnik • Modi — Partner-led advocacy built on integrity, experience, and transparency.</p>
            </div>
            <a href="{{ route('enquiry.create') }}" class="btn-navy !text-xs">Consult Our Partners</a>
        </div>
        @php
            $advocatePhotos = \App\Models\Advocate::where('status', 'approved')
                ->whereNotNull('profile_photo_path')
                ->get(['full_name', 'profile_photo_path']);
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach(\App\Models\SiteSetting::foundingPartners() as $partner)
                @php
                    $rawPhotoPath = $partner['photo_path'] ?? null;
                    if (! $rawPhotoPath) {
                        $wordsAll = preg_split('/\s+/', trim(str_ireplace('Advocate', '', $partner['name']))) ?: [];
                        $lastName = end($wordsAll) ?: '';
                        $firstName = $wordsAll[0] ?? '';
                        $matchedAdv = $advocatePhotos->first(function ($a) use ($lastName, $firstName) {
                            $advName = strtolower((string) $a->full_name);
                            return ($lastName !== '' && str_contains($advName, strtolower($lastName)))
                                || ($firstName !== '' && str_contains($advName, strtolower($firstName)));
                        });
                        $rawPhotoPath = $matchedAdv?->profile_photo_path;
                    }
                    $photoUrl = \App\Models\SiteSetting::mediaUrl($rawPhotoPath);
                    $words = preg_split('/\s+/', trim(str_ireplace('Advocate', '', $partner['name'])));
                    $initials = strtoupper(substr($words[0] ?? 'C', 0, 1) . substr($words[1] ?? 'M', 0, 1));
                @endphp
                <div class="card-legal !p-0 overflow-hidden border-t-4 border-t-gold-500 hover:-translate-y-1 hover:shadow-lg transition-all duration-200 flex flex-col">
                    @if($photoUrl)
                        <div class="relative h-60 sm:h-64 w-full bg-[#FAF8F3] border-b-2 border-gold-500/60 p-3 flex items-center justify-center overflow-hidden shrink-0">
                            <img src="{{ $photoUrl }}" alt="{{ $partner['name'] }}" class="max-h-full max-w-full w-auto h-auto rounded-lg object-contain shadow-sm">
                        </div>
                    @else
                        <div class="relative h-60 sm:h-64 w-full bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 border-b-2 border-gold-500/60 flex items-center justify-center overflow-hidden shrink-0">
                            <div class="w-28 h-28 rounded-full bg-navy-900 text-gold-400 border-2 border-gold-500 flex items-center justify-center font-serif font-bold text-3xl shadow-md">
                                {{ $initials }}
                            </div>
                        </div>
                    @endif
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="text-center space-y-1.5">
                            <h3 class="font-bold text-navy-950 text-lg">{{ $partner['name'] }}</h3>
                            <div class="text-xs font-semibold text-gold-600 uppercase tracking-wider">{{ $partner['designation'] }}</div>
                            @if(!empty($partner['experience']))
                                <span class="inline-block mt-1 rounded-full bg-navy-900/5 border border-stone-200 px-3.5 py-1 text-xs font-semibold text-navy-900">
                                    {{ $partner['experience'] }}
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-zinc-600 leading-relaxed pt-3 border-t border-stone-100">
                            {{ $partner['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@isset($matchedServiceCategory)
    @include('public.partials.service-consultation-modal')
@endisset
@endsection
