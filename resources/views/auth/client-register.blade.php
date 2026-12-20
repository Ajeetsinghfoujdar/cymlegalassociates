@extends('layouts.public')

@section('meta_title', 'Client Sign Up | CYM Legal Associates')

@section('content')
<section class="py-5 sm:py-7 px-4 bg-[#FAF9F6]">
    <div class="max-w-5xl mx-auto">
        <div class="rounded-2xl overflow-hidden shadow-xl border border-stone-200 bg-white grid lg:grid-cols-12">
            <!-- Left Side: Crisp Client Sign Up Form -->
            <div class="lg:col-span-7 p-5 sm:p-7 space-y-3.5">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-stone-200">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-serif font-bold text-navy-900">Client Sign Up</h2>
                        <p class="text-xs text-zinc-500">Fill in your details below to open your Client Portal account.</p>
                    </div>
                    <a href="{{ route('client.login') }}" class="text-xs font-semibold text-navy-900 underline hover:text-gold-600">Already registered? Sign In</a>
                </div>

                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs text-red-800 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('client.register.store') }}" class="space-y-3">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" required autofocus placeholder="e.g. Rajeshbhai Shah" class="input-legal !py-2">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" class="input-legal !py-2">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">WhatsApp / Mobile Number <span class="text-red-500">*</span></label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required placeholder="+91 98765 43210" class="input-legal !py-2">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Country <span class="text-red-500">*</span></label>
                            <input type="text" name="country" value="{{ old('country', 'India') }}" required class="input-legal !py-2">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">State <span class="text-red-500">*</span></label>
                            <input type="text" name="state" value="{{ old('state') }}" required placeholder="Gujarat" class="input-legal !py-2">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">City <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}" required placeholder="Ahmedabad" class="input-legal !py-2">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Create Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input id="signup-password" type="password" name="password" required minlength="8" placeholder="Min. 8 characters" class="input-legal !py-2 pr-14">
                                <button type="button" onclick="const p=document.getElementById('signup-password'); p.type=p.type==='password'?'text':'password'; this.textContent=p.type==='password'?'Show':'Hide';"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-zinc-500 hover:text-navy-900">Show</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input id="signup-password-confirm" type="password" name="password_confirmation" required minlength="8" placeholder="Re-enter password" class="input-legal !py-2 pr-14">
                                <button type="button" onclick="const p=document.getElementById('signup-password-confirm'); p.type=p.type==='password'?'text':'password'; this.textContent=p.type==='password'?'Show':'Hide';"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-zinc-500 hover:text-navy-900">Show</button>
                            </div>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 text-xs text-zinc-600 pt-0.5">
                        <input type="checkbox" name="privacy_consent" value="1" {{ old('privacy_consent') ? 'checked' : '' }} required class="mt-0.5 rounded border-slate-300">
                        <span>
                            I agree to the
                            <a href="/terms-conditions" target="_blank" class="font-semibold text-navy-900 underline">Terms &amp; Conditions</a>
                            and
                            <a href="/privacy-policy" target="_blank" class="font-semibold text-navy-900 underline">Privacy Policy</a>. *
                        </span>
                    </label>

                    <button type="submit" class="btn-gold w-full py-2.5 text-sm sm:text-base">Submit Registration for Approval</button>
                    <p class="text-[11px] text-center text-zinc-500">
                        New client accounts are verified and approved by CYM Legal Associates before portal login is enabled.
                    </p>
                </form>
            </div>

            <!-- Right Side: Dark Navy Executive Showcase Info Panel -->
            <div class="lg:col-span-5 bg-navy-950 text-white p-6 sm:p-8 flex flex-col justify-between border-t-4 lg:border-t-0 lg:border-l-4 border-gold-500">
                <div class="space-y-5">
                    <div class="space-y-2.5">
                        <span class="inline-block rounded-full bg-gold-500/15 border border-gold-500/40 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-gold-400">
                            Client Portal Registration
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-serif font-bold leading-snug">
                            Create Your Private Client Account
                        </h1>
                        <p class="text-sm text-stone-300 leading-relaxed">
                            Access organized legal representation, real-time case status tracking, hearing reminders, and encrypted document exchange with CYM Legal Associates.
                        </p>
                    </div>

                    <ul class="space-y-3 text-sm text-stone-200 pt-1">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Track daily chronological case updates &amp; upcoming hearing dates</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Upload and download case documents inside private vault storage</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Submit follow-up queries directly to your assigned legal coordinator</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-5 mt-5 border-t border-navy-800 space-y-2 text-xs text-stone-300">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span>Are you an Advocate / Lawyer?</span>
                        <a href="{{ route('advocate.register') }}" class="font-semibold text-gold-400 hover:underline">Register for Lawyer Network →</a>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span>Need legal guidance first?</span>
                        <a href="{{ route('enquiry.create') }}" class="font-semibold text-stone-200 underline hover:text-gold-400">Submit Quick Enquiry</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
