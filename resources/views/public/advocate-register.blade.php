@extends('layouts.public')

@section('meta_title', $page?->meta_title ?? 'Register as an Advocate | CYM Legal Associates')
@section('meta_description', $page?->meta_description ?? 'Advocates, lawyers, and legal consultants can apply to collaborate with CYM Legal Associates.')

@section('content')
<section class="bg-navy-900 text-white py-12 border-b-4 border-gold-500">
    <div class="max-w-5xl mx-auto px-4">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-gold-400 mb-2">CYM Global Lawyer Network</span>
        <h1 class="text-3xl font-serif font-bold">{{ $page?->h1_heading ?: 'Register as an Advocate' }}</h1>
        <p class="text-sm text-slate-300 mt-1.5 max-w-2xl">{{ $page?->subtitle ?: 'Connect with CYM Legal Associates (Chavda • Yagnik • Modi) for trusted legal collaboration across India and global jurisdictions.' }}</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 py-8 sm:py-10 space-y-6">
    <!-- Registration Role Switcher Tabs (As Client / As Advocate) -->
    <div class="max-w-md mx-auto grid grid-cols-2 gap-1.5 rounded-xl bg-stone-200/80 p-1 text-xs sm:text-sm font-semibold text-center">
        <a href="{{ route('signup') }}"
           class="rounded-lg py-2 transition text-zinc-700 hover:text-navy-900">
            As Client
        </a>
        <a href="{{ route('signup', ['tab' => 'advocate']) }}"
           class="rounded-lg py-2 transition bg-navy-900 text-gold-400 shadow-sm">
            As Advocate
        </a>
    </div>

    @if(!empty($page?->body_content))
        <div class="card-legal prose-legal text-sm">
            {!! $page->safeBodyHtml() !!}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <div class="font-bold mb-1">Please review the highlighted fields below:</div>
            <ul class="list-disc pl-5 space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('public.partials.advocate-register-form')
</section>
@endsection
