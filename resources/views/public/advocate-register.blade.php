@extends('layouts.public')

@section('meta_title', $page?->meta_title ?? 'Register as an Advocate | CYM Legal Associates')
@section('meta_description', $page?->meta_description ?? 'Advocates from any Indian state or city can apply to collaborate with CYM Legal Associates.')

@section('content')
<section class="bg-navy-900 text-white py-12 border-b-4 border-gold-500">
    <div class="max-w-5xl mx-auto px-4">
        <h1 class="text-3xl font-serif font-bold">{{ $page?->h1_heading ?: 'Register as an Advocate' }}</h1>
        <p class="text-sm text-slate-300 mt-1">{{ $page?->subtitle ?: 'Advocates from any Indian state or city can apply to collaborate with CYM Legal Associates.' }}</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 py-10 space-y-6">
    @if(!empty($page?->body_content))
        <div class="card-legal prose-legal text-sm">
            {!! $page->safeBodyHtml() !!}
        </div>
    @endif
    <form method="POST" action="{{ route('advocate.register.store') }}" enctype="multipart/form-data" class="card-legal space-y-6">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-slate-700">1. Full Name *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">2. Profile Photograph *</label>
                <input type="file" name="profile_photo" accept="image/*" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">3. Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">4. WhatsApp Number *</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">5. Alternative Contact Number</label>
                <input type="text" name="alternative_contact_number" value="{{ old('alternative_contact_number') }}" class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">6. Gender (Optional)</label>
                <select name="gender" class="input-legal">
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">7. Date of Birth (Optional)</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">8. Educational Qualification *</label>
                <input type="text" name="educational_qualification" value="{{ old('educational_qualification') }}" required placeholder="e.g. B.A., LL.B." class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">9. Law Degree *</label>
                <select name="law_degree" required class="input-legal">
                    <option value="LLB">LLB</option>
                    <option value="LLM">LLM</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">10. University Name *</label>
                <input type="text" name="university_name" value="{{ old('university_name') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">11. Year of Graduation *</label>
                <input type="number" name="graduation_year" value="{{ old('graduation_year', 2018) }}" min="1950" max="{{ date('Y') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">12. Bar Council Enrollment Number *</label>
                <input type="text" name="bar_council_enrollment_number" value="{{ old('bar_council_enrollment_number') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">13. State Bar Council *</label>
                <input type="text" name="state_bar_council" value="{{ old('state_bar_council') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">14. State *</label>
                <input type="text" name="state" value="{{ old('state') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">15. City *</label>
                <input type="text" name="city" value="{{ old('city') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">17. Years of Legal Experience *</label>
                <input type="number" name="years_of_experience" value="{{ old('years_of_experience', 1) }}" min="0" max="70" required class="input-legal">
            </div>
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">16. Complete Professional Address *</label>
            <textarea name="professional_address" rows="2" required class="input-legal">{{ old('professional_address') }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-slate-700">18. Primary Practice Area *</label>
                <select name="primary_practice_area" required class="input-legal">
                    @foreach($practiceAreas as $area)
                        <option value="{{ $area }}">{{ $area }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">20. Languages Known *</label>
                <input type="text" name="languages_known" value="{{ old('languages_known', 'English, Gujarati, Hindi') }}" required class="input-legal">
            </div>
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">19. Secondary Practice Areas (Multi-Select)</label>
            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 text-sm">
                @foreach($practiceAreas as $area)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="secondary_practice_areas[]" value="{{ $area }}">
                        <span>{{ $area }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">21. Previous Professional Experience *</label>
            <textarea name="previous_experience" rows="3" required class="input-legal">{{ old('previous_experience') }}</textarea>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="text-sm font-semibold text-slate-700">22. CV / Resume Upload (PDF/DOC) *</label>
                <input type="file" name="cv_document" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">23. Bar Council Certificate Upload *</label>
                <input type="file" name="bar_council_certificate" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">24. Other Supporting Documents</label>
                <input type="file" name="supporting_documents[]" multiple class="input-legal">
            </div>
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">25. Preferred Collaboration Type (Select Multiple) *</label>
            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 text-sm">
                @foreach($collaborationTypes as $type)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="collaboration_types[]" value="{{ $type }}">
                        <span>{{ $type }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn-gold">Submit Advocate Registration</button>
    </form>
</section>
@endsection
