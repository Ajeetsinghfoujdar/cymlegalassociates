@extends('layouts.public')

@section('meta_title', $portalTitle . ' | CYM Legal Associates')

@section('content')
<section class="py-10 sm:py-14 px-4">
    <div class="max-w-lg mx-auto">
        <div class="card-legal border-t-4 border-t-gold-500 space-y-6 p-5 sm:p-8">
            <div class="text-center space-y-3 border-b border-stone-200 pb-5">
                <x-cym-logo theme="light" class="mx-auto" />
                <div class="pt-2">
                    <span class="inline-block rounded-full bg-navy-900 px-3 py-1 text-xs font-semibold tracking-wider uppercase text-gold-400">
                        Secure Portal Access
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-navy-900">{{ $portalTitle }}</h1>
                <p class="text-sm text-zinc-600">{{ $portalSubtitle }}</p>
            </div>

            <!-- Portal Switcher Tabs -->
            <div class="grid grid-cols-3 gap-1.5 sm:gap-2 rounded-lg bg-stone-100 p-1 text-[11px] sm:text-xs font-semibold text-center">
                <a href="{{ route('client.login') }}"
                   class="rounded-md py-2 transition {{ ($portalType ?? '') === 'client' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'text-zinc-600 hover:text-navy-900' }}">
                    Client Portal
                </a>
                <a href="{{ route('lawyer.login') }}"
                   class="rounded-md py-2 transition {{ ($portalType ?? '') === 'lawyer' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'text-zinc-600 hover:text-navy-900' }}">
                    Lawyer Portal
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md py-2 transition {{ ($portalType ?? '') === 'admin' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'text-zinc-600 hover:text-navy-900' }}">
                    Admin CRM
                </a>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-semibold text-zinc-700">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="name@cymlegalassociates.com" class="input-legal">
                </div>
                <div>
                    <label class="text-sm font-semibold text-zinc-700">Password</label>
                    <div class="relative">
                        <input id="login-password" type="password" name="password" required class="input-legal pr-16">
                        <button type="button" onclick="const p=document.getElementById('login-password'); p.type = p.type==='password'?'text':'password'; this.textContent = p.type==='password'?'Show':'Hide';"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-zinc-500 hover:text-navy-900">
                            Show
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-zinc-600">
                        <input type="checkbox" name="remember" value="1">
                        <span>Keep me signed in</span>
                    </label>
                </div>
                <button type="submit" class="btn-gold w-full py-3 text-base">Sign In to {{ $portalTitle }}</button>
            </form>

            <div class="border-t border-stone-200 pt-4 text-center text-xs text-zinc-500 space-y-1">
                <div>Need legal assistance? <a href="{{ route('enquiry.create') }}" class="font-semibold text-navy-900 underline">Submit Online Enquiry</a></div>
                <div>Are you an advocate? <a href="{{ route('advocate.register') }}" class="font-semibold text-navy-900 underline">Register for CYM Lawyer Network</a></div>
            </div>
        </div>
    </div>
</section>
@endsection
