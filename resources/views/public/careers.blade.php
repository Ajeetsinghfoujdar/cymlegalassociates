@extends('layouts.public')

@section('meta_title', $page?->meta_title ?? 'Careers at CYM Legal Associates')
@section('meta_description', $page?->meta_description ?? 'Explore legal associate, junior advocate, internship, and coordinator opportunities at CYM Legal Associates.')

@section('content')
<section class="bg-navy-900 text-white py-12 sm:py-14 border-b-4 border-gold-500">
    <div class="max-w-7xl mx-auto px-4 space-y-3">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-gold-400">CYM Legal Associates • Chavda • Yagnik • Modi</span>
        <h1 class="text-3xl sm:text-4xl font-serif font-bold">{{ $page?->h1_heading ?: 'Careers at CYM Legal Associates' }}</h1>
        <p class="text-stone-200 max-w-3xl text-sm sm:text-base">{{ $page?->subtitle ?: 'Build your career in litigation, NRI legal services, corporate documentation, and global immigration coordination.' }}</p>
    </div>
</section>

<section class="py-10 sm:py-12 max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-8">
    <!-- Left Column: Career Form (CV Optional) -->
    <div class="lg:col-span-7 min-w-0 space-y-6">
        @if(!empty($page?->body_content))
            <div class="card-legal prose-legal text-sm">
                {!! $page->safeBodyHtml() !!}
            </div>
        @endif

        <form method="POST" action="{{ route('career.store') }}" enctype="multipart/form-data" class="card-legal !p-5 sm:!p-7 space-y-4">
            @csrf
            <div class="border-b border-stone-200 pb-3">
                <h2 class="text-xl font-serif font-bold text-navy-900">Apply for a Position</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Complete the details below. Uploading your CV / Resume is completely optional.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Rohan Desai" class="input-legal">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" class="input-legal">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Mobile / WhatsApp Number <span class="text-red-500">*</span></label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required placeholder="+91 98765 43210" class="input-legal">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">City / Location <span class="text-red-500">*</span></label>
                    <input type="text" name="city" value="{{ old('city') }}" required placeholder="e.g. Ahmedabad" class="input-legal">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Position Applied For <span class="text-red-500">*</span></label>
                    <select name="position" required class="input-legal">
                        <option value="">Select Position</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos }}" {{ old('position') === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Qualification &amp; Experience <span class="text-zinc-400 font-normal">(Optional)</span></label>
                    <input type="text" name="qualification_experience" value="{{ old('qualification_experience') }}" placeholder="e.g. LL.B., 2 Years Litigation" class="input-legal">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">LinkedIn / Portfolio URL <span class="text-zinc-400 font-normal">(Optional)</span></label>
                    <input type="text" name="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://linkedin.com/in/your-profile" class="input-legal">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">
                        Upload CV / Resume <span class="rounded bg-stone-100 px-2 py-0.5 text-[10px] font-semibold text-zinc-600 ml-1">Optional — Not Compulsory</span>
                    </label>
                    <input type="file" name="cv" accept=".pdf,.doc,.docx" class="input-legal !py-2">
                    <p class="text-[11px] text-zinc-500 mt-1">PDF, DOC, or DOCX up to 5 MB (you can also submit without attaching a CV).</p>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Brief Note / Why CYM Legal Associates? <span class="text-zinc-400 font-normal">(Optional)</span></label>
                    <textarea name="cover_note" rows="3" placeholder="Tell us briefly about your legal interests, skills, or availability..." class="input-legal">{{ old('cover_note') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn-gold w-full sm:w-auto !px-7 !py-3">Submit Career Application</button>
        </form>
    </div>

    <!-- Right Column: Open Areas & Why Join CYM -->
    <aside class="lg:col-span-5 min-w-0 space-y-5">
        <div class="card-legal bg-navy-950 text-white border-t-4 border-t-gold-500 space-y-4">
            <span class="inline-block rounded-full bg-gold-500/15 border border-gold-500/40 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-gold-400">
                Growth &amp; Mentorship
            </span>
            <h2 class="text-xl font-serif font-bold">Why Build Your Career at CYM?</h2>
            <ul class="space-y-2.5 text-sm text-stone-200">
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-gold-400 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Direct partner mentorship across Civil, Criminal, Family, Property &amp; NRI matters</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-gold-400 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Exposure to cross-border documentation (Portugal, UK, USA, Canada, Australia)</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-gold-400 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Structured modern legal CRM, drafting standards &amp; transparent research culture</span>
                </li>
            </ul>
        </div>

        <div class="card-legal space-y-3">
            <h3 class="text-base font-serif font-bold text-navy-900">Key Roles &amp; Practice Tracks</h3>
            <div class="space-y-2 text-xs sm:text-sm text-zinc-700">
                @foreach(array_slice($positions, 0, 5) as $track)
                    <div class="rounded-lg border border-stone-200 bg-stone-50/80 px-3.5 py-2 font-medium text-navy-900">
                        {{ $track }}
                    </div>
                @endforeach
            </div>
            <div class="pt-2 border-t border-stone-200 text-xs text-zinc-600">
                Practicing independent advocates looking for case collaboration can apply via <a href="{{ route('signup', ['tab' => 'advocate']) }}" class="font-semibold text-navy-900 underline">Advocate Registration →</a>
            </div>
        </div>
    </aside>
</section>
@endsection
