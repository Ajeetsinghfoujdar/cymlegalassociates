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

<section class="max-w-5xl mx-auto px-4 py-10 space-y-6">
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

    <form method="POST" action="{{ route('advocate.register.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Section 1 – Personal Information -->
        <div class="card-legal !p-5 sm:!p-7 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-navy-900 text-gold-400 flex items-center justify-center text-sm font-bold shrink-0">1</span>
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Section 1 – Personal Information</h2>
                    <p class="text-xs text-slate-500">Your primary contact details for verification and communication.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Adv. Priya Mehta" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Professional Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="e.g. advocate@lawfirm.com" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Mobile Number with Country Code <span class="text-red-500">*</span></label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required placeholder="e.g. +91 98765 43210" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Date of Birth <span class="text-red-500">*</span></label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d') }}" required class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Country <span class="text-red-500">*</span></label>
                    <input type="text" name="country" list="cym-countries-list" value="{{ old('country', 'India') }}" required placeholder="e.g. India" class="input-legal">
                    <datalist id="cym-countries-list">
                        <option value="India">
                        <option value="United Kingdom">
                        <option value="United States">
                        <option value="Canada">
                        <option value="Australia">
                        <option value="Portugal">
                        <option value="United Arab Emirates">
                        <option value="Singapore">
                        <option value="Germany">
                    </datalist>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">City <span class="text-red-500">*</span></label>
                    <input type="text" name="city" value="{{ old('city') }}" required placeholder="e.g. Ahmedabad" class="input-legal">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Profile Photo <span class="text-red-500">*</span></label>
                    <div class="flex items-center gap-3">
                        <img id="advocatePhotoPreview" src="" alt="Preview" class="hidden w-12 h-12 rounded-full object-cover border-2 border-gold-500 shrink-0">
                        <input type="file" name="profile_photo" accept="image/png,image/jpeg,image/webp" required onchange="previewAdvocatePhoto(this)" class="input-legal !py-2">
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">JPG, PNG, or WEBP up to 2 MB.</p>
                </div>
            </div>
        </div>

        <!-- Section 2 – Professional Information -->
        <div class="card-legal !p-5 sm:!p-7 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-navy-900 text-gold-400 flex items-center justify-center text-sm font-bold shrink-0">2</span>
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Section 2 – Professional Information</h2>
                    <p class="text-xs text-slate-500">Bar Council / Association credentials and practice tenure.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Professional Title <span class="text-red-500">*</span></label>
                    <select name="designation" required class="input-legal">
                        <option value="">Select Professional Title</option>
                        @foreach($professionalTitles as $titleOption)
                            <option value="{{ $titleOption }}" {{ old('designation', 'Advocate') === $titleOption ? 'selected' : '' }}>{{ $titleOption }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Bar Council / Bar Association Name <span class="text-red-500">*</span></label>
                    <input type="text" name="state_bar_council" value="{{ old('state_bar_council') }}" required placeholder="e.g. Bar Council of Gujarat" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Bar Registration / Licence Number <span class="text-red-500">*</span></label>
                    <input type="text" name="bar_council_enrollment_number" value="{{ old('bar_council_enrollment_number') }}" required placeholder="e.g. G/1234/2016" class="input-legal">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Year of Enrolment <span class="text-red-500">*</span></label>
                        <input type="number" name="enrolment_year" value="{{ old('enrolment_year') }}" min="1950" max="{{ date('Y') }}" required placeholder="{{ date('Y') - 5 }}" class="input-legal">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Years of Experience <span class="text-red-500">*</span></label>
                        <input type="number" name="years_of_experience" value="{{ old('years_of_experience') }}" min="0" max="70" required placeholder="e.g. 8" class="input-legal">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3 – Legal Expertise -->
        <div class="card-legal !p-5 sm:!p-7 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-navy-900 text-gold-400 flex items-center justify-center text-sm font-bold shrink-0">3</span>
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Section 3 – Legal Expertise</h2>
                    <p class="text-xs text-slate-500">Core practice focus, jurisdictions covered, and working languages.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Main Practice Area <span class="text-red-500">*</span></label>
                    <select name="primary_practice_area" required class="input-legal">
                        <option value="">Select Main Practice Area</option>
                        @foreach($practiceAreas as $area)
                            <option value="{{ $area }}" {{ old('primary_practice_area') === $area ? 'selected' : '' }}>{{ $area }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Sub Practice Area <span class="text-red-500">*</span></label>
                    <input type="text" name="sub_practice_area" value="{{ old('sub_practice_area') }}" required placeholder="e.g. Property Title & Revenue Disputes" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Specialisation <span class="text-red-500">*</span></label>
                    <input type="text" name="specialisation" value="{{ old('specialisation') }}" required placeholder="e.g. NRI Litigation & Cross-Border Conveyancing" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Countries / Jurisdictions of Practice <span class="text-red-500">*</span></label>
                    <input type="text" name="jurisdictions" value="{{ old('jurisdictions') }}" required placeholder="e.g. India (Gujarat High Court), UK" class="input-legal">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Languages Known <span class="text-red-500">*</span></label>
                    <input type="text" name="languages_known" value="{{ old('languages_known', 'English, Hindi, Gujarati') }}" required placeholder="e.g. English, Hindi, Gujarati" class="input-legal">
                </div>
            </div>
        </div>

        <!-- Section 4 – Professional Profile -->
        <div class="card-legal !p-5 sm:!p-7 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-navy-900 text-gold-400 flex items-center justify-center text-sm font-bold shrink-0">4</span>
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Section 4 – Professional Profile</h2>
                    <p class="text-xs text-slate-500">Organisation details, profile photo, and how you wish to collaborate.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Law Firm / Organisation Name <span class="text-slate-400 font-normal">(Optional)</span></label>
                    <input type="text" name="firm_name" value="{{ old('firm_name') }}" placeholder="e.g. Mehta & Associates" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Professional Website <span class="text-slate-400 font-normal">(Optional)</span></label>
                    <input type="text" name="website_url" value="{{ old('website_url') }}" placeholder="https://yourfirm.com" class="input-legal">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">LinkedIn Profile <span class="text-slate-400 font-normal">(Optional)</span></label>
                    <input type="text" name="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://linkedin.com/in/your-profile" class="input-legal">
                </div>
            </div>

            <div class="pt-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Preferred Collaboration Type (Select Multiple) <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-sm">
                    @php($oldCollab = old('collaboration_types', []))
                    @foreach($collaborationTypes as $type)
                        <label class="flex items-center gap-2.5 rounded-lg border border-slate-200 bg-slate-50/60 px-3 py-2 cursor-pointer hover:border-gold-500 hover:bg-amber-50/30 transition">
                            <input type="checkbox" name="collaboration_types[]" value="{{ $type }}" {{ in_array($type, $oldCollab, true) ? 'checked' : '' }} class="rounded border-slate-300 text-navy-900 focus:ring-gold-500">
                            <span class="text-slate-700">{{ $type }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Section 5 – Declaration -->
        <div class="card-legal !p-5 sm:!p-7 space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-navy-900 text-gold-400 flex items-center justify-center text-sm font-bold shrink-0">5</span>
                <div>
                    <h2 class="text-lg font-serif font-bold text-navy-900">Section 5 – Declaration</h2>
                    <p class="text-xs text-slate-500">Please confirm all three declarations before submitting.</p>
                </div>
            </div>

            <div class="space-y-3 text-sm text-slate-700">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="confirmed_accurate" value="1" {{ old('confirmed_accurate') ? 'checked' : '' }} required class="mt-0.5 rounded border-slate-300 text-navy-900 focus:ring-gold-500">
                    <span>I confirm that the information provided is accurate. <span class="text-red-500">*</span></span>
                </label>

                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="confirmed_authorised" value="1" {{ old('confirmed_authorised') ? 'checked' : '' }} required class="mt-0.5 rounded border-slate-300 text-navy-900 focus:ring-gold-500">
                    <span>I confirm that I am authorised to practise law in my stated jurisdiction. <span class="text-red-500">*</span></span>
                </label>

                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="agreed_terms" value="1" {{ old('agreed_terms') ? 'checked' : '' }} required class="mt-0.5 rounded border-slate-300 text-navy-900 focus:ring-gold-500">
                    <span>
                        I agree to the
                        <a href="/terms-conditions" target="_blank" class="font-semibold text-navy-900 underline hover:text-gold-600">Terms &amp; Conditions</a>
                        and
                        <a href="/privacy-policy" target="_blank" class="font-semibold text-navy-900 underline hover:text-gold-600">Privacy Policy</a>.
                        <span class="text-red-500">*</span>
                    </span>
                </label>
            </div>

            <div class="pt-3">
                <button type="submit" class="btn-gold w-full sm:w-auto !px-7 !py-3">Submit Advocate Registration</button>
            </div>
        </div>
    </form>
</section>

<script>
function previewAdvocatePhoto(input) {
    const preview = document.getElementById('advocatePhotoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
