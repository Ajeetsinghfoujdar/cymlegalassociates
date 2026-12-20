@extends('layouts.public')

@section('meta_title', $portalTitle . ' | CYM Legal Associates')

@section('content')
@php($type = $portalType ?? 'client')
<section class="py-3 sm:py-5 px-4 bg-[#FAF9F6]">
    <div class="max-w-5xl mx-auto">
        <div class="rounded-2xl overflow-hidden shadow-xl border border-stone-200 bg-white grid lg:grid-cols-12">
            <!-- Left Side: Compact Sign In Form + Tabbed Sign Up CTA -->
            <div class="lg:col-span-7 p-5 sm:p-6 flex flex-col justify-between space-y-3.5">
                <div class="space-y-3.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-200 pb-3">
                        <div>
                            <h1 id="login-portal-title" class="text-xl sm:text-2xl font-serif font-bold text-navy-900">{{ $portalTitle }}</h1>
                            <p class="text-xs text-zinc-500">Enter your credentials to access your secure portal.</p>
                        </div>
                        <span class="rounded-full bg-navy-900 px-2.5 py-0.5 text-[10px] font-semibold tracking-wider uppercase text-gold-400">
                            Secure Access
                        </span>
                    </div>

                    <!-- Portal Switcher Tabs (stays on /sign-in without changing URL) -->
                    <div class="grid grid-cols-3 gap-1.5 rounded-lg bg-stone-100 p-1 text-[11px] sm:text-xs font-semibold text-center" role="tablist">
                        <button type="button" data-login-tab="client" onclick="switchLoginPortalTab('client')"
                                class="login-tab-btn rounded-md py-1.5 transition {{ $type === 'client' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'text-zinc-600 hover:text-navy-900' }}">
                            Client Portal
                        </button>
                        <button type="button" data-login-tab="lawyer" onclick="switchLoginPortalTab('lawyer')"
                                class="login-tab-btn rounded-md py-1.5 transition {{ $type === 'lawyer' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'text-zinc-600 hover:text-navy-900' }}">
                            Lawyer Portal
                        </button>
                        <button type="button" data-login-tab="admin" onclick="switchLoginPortalTab('admin')"
                                class="login-tab-btn rounded-md py-1.5 transition {{ $type === 'admin' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'text-zinc-600 hover:text-navy-900' }}">
                            Admin CRM
                        </button>
                    </div>

                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   placeholder="name@cymlegalassociates.com" class="input-legal !py-2">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Password</label>
                            <div class="relative">
                                <input id="login-password" type="password" name="password" required class="input-legal !py-2 pr-14">
                                <button type="button" onclick="const p=document.getElementById('login-password'); p.type = p.type==='password'?'text':'password'; this.textContent = p.type==='password'?'Show':'Hide';"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-zinc-500 hover:text-navy-900">
                                    Show
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-0.5">
                            <label class="flex items-center gap-2 text-zinc-600">
                                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                                <span>Keep me signed in</span>
                            </label>
                        </div>
                        <button type="submit" class="btn-gold w-full py-2.5 text-sm sm:text-base">Sign In</button>
                    </form>
                </div>

                <!-- Dynamic Registration CTA per Tab -->
                <div data-login-cta="client" class="{{ $type === 'client' ? '' : 'hidden' }} rounded-xl border border-gold-500/40 bg-[#FAF8F3] px-4 py-3 flex flex-wrap items-center justify-between gap-2.5">
                    <div class="text-xs">
                        <div class="font-semibold text-navy-900">New to CYM Legal Associates?</div>
                        <div class="text-[11px] text-zinc-500">Approval required before first sign-in</div>
                    </div>
                    <a href="{{ route('signup') }}" class="btn-navy !py-2 !px-3.5 !text-xs inline-flex items-center gap-1.5 shrink-0">
                        <svg class="w-4 h-4 text-gold-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        <span>Client Sign Up / Create Account</span>
                    </a>
                </div>

                <div data-login-cta="lawyer" class="{{ $type === 'lawyer' ? '' : 'hidden' }} rounded-xl border border-gold-500/40 bg-[#FAF8F3] px-4 py-3 flex flex-wrap items-center justify-between gap-2.5">
                    <div class="text-xs">
                        <div class="font-semibold text-navy-900">Not part of our Lawyer Network yet?</div>
                        <div class="text-[11px] text-zinc-500">Verified advocate onboarding</div>
                    </div>
                    <a href="{{ route('signup', ['tab' => 'advocate']) }}" class="btn-navy !py-2 !px-3.5 !text-xs inline-flex items-center gap-1.5 shrink-0">
                        <svg class="w-4 h-4 text-gold-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        <span>Advocate Registration / Sign Up</span>
                    </a>
                </div>

                <div data-login-cta="admin" class="{{ $type === 'admin' ? '' : 'hidden' }} border-t border-stone-200 pt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-zinc-500">
                    <span>Authorized CYM Legal Associates staff &amp; CRM administrators only.</span>
                    <div class="flex items-center gap-2 font-semibold text-navy-900">
                        <button type="button" onclick="switchLoginPortalTab('client')" class="underline">Client Portal</button>
                        <span class="text-zinc-400">•</span>
                        <button type="button" onclick="switchLoginPortalTab('lawyer')" class="underline">Lawyer Portal</button>
                    </div>
                </div>
            </div>

            <!-- Right Side: Executive Navy & Gold Portal Info Panel (per tab) -->
            <div class="lg:col-span-5 bg-navy-950 text-white p-6 sm:p-7 flex flex-col justify-between border-t-4 lg:border-t-0 lg:border-l-4 border-gold-500 space-y-5">
                <div data-login-info="client" class="{{ $type === 'client' ? '' : 'hidden' }} flex-1 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <span class="inline-block rounded-full bg-gold-500/15 border border-gold-500/40 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-gold-400">
                            Client Portal
                        </span>
                        <div class="space-y-2">
                            <h2 class="text-xl sm:text-2xl font-serif font-bold leading-snug">Your Private Legal Case &amp; Document Desk</h2>
                            <p class="text-xs sm:text-sm text-stone-300 leading-relaxed">Access your cases, daily updates, hearing dates, and authorized documents.</p>
                        </div>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-stone-200 pt-1">
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>View daily chronological updates &amp; upcoming court hearings</span></li>
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Securely access private documents &amp; send coordinator queries</span></li>
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Admin-verified accounts ensure strict client confidentiality</span></li>
                        </ul>
                    </div>
                    <div class="pt-4 border-t border-navy-800 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-300">
                        <span>Are you an Advocate?</span>
                        <a href="{{ route('signup', ['tab' => 'advocate']) }}" class="font-semibold text-gold-400 hover:underline">Register as an Advocate →</a>
                    </div>
                </div>

                <div data-login-info="lawyer" class="{{ $type === 'lawyer' ? '' : 'hidden' }} flex-1 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <span class="inline-block rounded-full bg-gold-500/15 border border-gold-500/40 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-gold-400">
                            Advocate Workspace
                        </span>
                        <div class="space-y-2">
                            <h2 class="text-xl sm:text-2xl font-serif font-bold leading-snug">Collaborating Across Domestic &amp; NRI Jurisdictions</h2>
                            <p class="text-xs sm:text-sm text-stone-300 leading-relaxed">Access your advocate profile, assigned cases, daily case updates, and hearings.</p>
                        </div>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-stone-200 pt-1">
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Manage assigned legal &amp; immigration matters in one workspace</span></li>
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Post chronological hearing notes &amp; track court dates</span></li>
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Protected credentials verified by CYM Legal Associates admin</span></li>
                        </ul>
                    </div>
                    <div class="pt-4 border-t border-navy-800 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-300">
                        <span>Looking for Client Portal?</span>
                        <a href="{{ route('signup') }}" class="font-semibold text-gold-400 hover:underline">Client Sign Up →</a>
                    </div>
                </div>

                <div data-login-info="admin" class="{{ $type === 'admin' ? '' : 'hidden' }} flex-1 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <span class="inline-block rounded-full bg-gold-500/15 border border-gold-500/40 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-gold-400">
                            CRM &amp; Administration
                        </span>
                        <div class="space-y-2">
                            <h2 class="text-xl sm:text-2xl font-serif font-bold leading-snug">Centralized Legal CRM &amp; Approvals Desk</h2>
                            <p class="text-xs sm:text-sm text-stone-300 leading-relaxed">Sign in to CYM Legal Associates CRM &amp; Admin Dashboard.</p>
                        </div>
                        <ul class="space-y-2.5 text-xs sm:text-sm text-stone-200 pt-1">
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Review incoming enquiries, leads &amp; client sign-up approvals</span></li>
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Verify advocate credentials &amp; publish website content</span></li>
                            <li class="flex items-start gap-2.5"><svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>Full role-based security &amp; audit logging across operations</span></li>
                        </ul>
                    </div>
                    <div class="pt-4 border-t border-navy-800 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-300">
                        <span>Need assistance?</span>
                        <a href="{{ route('enquiry.create') }}" class="font-semibold text-gold-400 hover:underline">Contact Helpdesk →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
const cymLoginMeta = {
    client: 'Client Login',
    lawyer: 'Lawyer Login',
    admin: 'Staff & Admin Login'
};
function switchLoginPortalTab(type) {
    if (!cymLoginMeta[type]) return;
    const titleEl = document.getElementById('login-portal-title');
    if (titleEl) titleEl.textContent = cymLoginMeta[type];
    document.title = cymLoginMeta[type] + ' | CYM Legal Associates';

    document.querySelectorAll('.login-tab-btn').forEach((btn) => {
        const active = btn.dataset.loginTab === type;
        btn.classList.toggle('bg-navy-900', active);
        btn.classList.toggle('text-gold-400', active);
        btn.classList.toggle('shadow-sm', active);
        btn.classList.toggle('text-zinc-600', !active);
        btn.classList.toggle('hover:text-navy-900', !active);
    });

    document.querySelectorAll('[data-login-cta]').forEach((el) => {
        el.classList.toggle('hidden', el.dataset.loginCta !== type);
    });
    document.querySelectorAll('[data-login-info]').forEach((el) => {
        el.classList.toggle('hidden', el.dataset.loginInfo !== type);
    });
}
if (window.location.pathname === '/sign-in' && window.location.search) {
    window.history.replaceState(null, '', '/sign-in');
}
</script>
@endsection
