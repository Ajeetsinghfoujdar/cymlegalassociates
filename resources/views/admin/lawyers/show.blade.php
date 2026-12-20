@extends('layouts.portal')

@section('title', $advocate->registration_number . ' | Advocate Management')
@section('heading', 'Advocate & Lawyer Management: ' . $advocate->full_name)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.lawyers.index') }}" class="text-sm font-semibold text-navy-900 underline">← Back to Lawyer Directory</a>
    <div class="flex flex-wrap items-center gap-2.5">
        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase {{ $advocate->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
            Status: {{ $advocate->status }} • {{ $advocate->registration_number }}
        </span>
        <form method="POST" action="{{ route('admin.lawyers.destroy', $advocate) }}" onsubmit="return confirm('Permanently delete advocate {{ addslashes($advocate->full_name) }} ({{ $advocate->registration_number }})? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700 transition">Delete Advocate</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6">
    <!-- Admin-Only Advocate Profile Editor -->
    <div class="lg:col-span-7 min-w-0 space-y-6">
        <form method="POST" action="{{ route('admin.lawyers.update', $advocate) }}" enctype="multipart/form-data" class="card-legal space-y-4 text-sm">
            @csrf @method('PATCH')
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-serif font-bold text-navy-900">Edit Advocate Profile (Admin Only)</h2>
                <span class="text-xs text-zinc-500">Lawyers cannot edit these details</span>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $advocate->full_name) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Professional Title *</label>
                    <select name="designation" class="input-legal">
                        @foreach(['Lawyer', 'Consultant', 'Advocate', 'Solicitor', 'Attorney', 'Barrister'] as $tOpt)
                            <option value="{{ $tOpt }}" {{ old('designation', $advocate->designation) === $tOpt ? 'selected' : '' }}>{{ $tOpt }}</option>
                        @endforeach
                        @if($advocate->designation && !in_array($advocate->designation, ['Lawyer', 'Consultant', 'Advocate', 'Solicitor', 'Attorney', 'Barrister'], true))
                            <option value="{{ $advocate->designation }}" selected>{{ $advocate->designation }}</option>
                        @endif
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Professional Email *</label>
                    <input type="email" name="email" value="{{ old('email', $advocate->email) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Mobile Number (with Country Code) *</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $advocate->whatsapp_number) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $advocate->date_of_birth?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Country *</label>
                    <input type="text" name="country" value="{{ old('country', $advocate->country ?: 'India') }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">City *</label>
                    <input type="text" name="city" value="{{ old('city', $advocate->city) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Status *</label>
                    <select name="status" class="input-legal">
                        @foreach(['pending', 'approved', 'needs_info', 'rejected'] as $st)
                            <option value="{{ $st }}" {{ old('status', $advocate->status) === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Bar Council / Association Name *</label>
                    <input type="text" name="state_bar_council" value="{{ old('state_bar_council', $advocate->state_bar_council) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Bar Registration / Licence No. *</label>
                    <input type="text" name="bar_council_enrollment_number" value="{{ old('bar_council_enrollment_number', $advocate->bar_council_enrollment_number) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Year of Enrolment</label>
                    <input type="number" name="enrolment_year" value="{{ old('enrolment_year', $advocate->enrolment_year ?: $advocate->graduation_year) }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Years of Experience *</label>
                    <input type="number" name="years_of_experience" value="{{ old('years_of_experience', $advocate->years_of_experience) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Main Practice Area *</label>
                    <select name="primary_practice_area" required class="input-legal">
                        @foreach(config('cyd.advocate_practice_areas') as $area)
                            <option value="{{ $area }}" {{ old('primary_practice_area', $advocate->primary_practice_area) === $area ? 'selected' : '' }}>{{ $area }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Sub Practice Area</label>
                    <input type="text" name="sub_practice_area" value="{{ old('sub_practice_area', $advocate->sub_practice_area) }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Specialisation</label>
                    <input type="text" name="specialisation" value="{{ old('specialisation', $advocate->specialisation) }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Countries / Jurisdictions of Practice</label>
                    <input type="text" name="jurisdictions" value="{{ old('jurisdictions', $advocate->jurisdictions) }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Law Firm / Organisation</label>
                    <input type="text" name="firm_name" value="{{ old('firm_name', $advocate->firm_name) }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Professional Website</label>
                    <input type="url" name="website_url" value="{{ old('website_url', $advocate->website_url) }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">LinkedIn Profile</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $advocate->linkedin_url) }}" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">State (Optional)</label>
                    <input type="text" name="state" value="{{ old('state', $advocate->state) }}" class="input-legal">
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Languages Known *</label>
                <input type="text" name="languages_known" value="{{ old('languages_known', $advocate->languages_known) }}" required class="input-legal">
            </div>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Office Address (Optional)</label>
                <textarea name="professional_address" rows="2" class="input-legal">{{ old('professional_address', $advocate->professional_address) }}</textarea>
            </div>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Previous Experience</label>
                <textarea name="previous_experience" rows="2" class="input-legal">{{ old('previous_experience', $advocate->previous_experience) }}</textarea>
            </div>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Public Professional Bio</label>
                <textarea name="professional_profile" rows="2" class="input-legal">{{ old('professional_profile', $advocate->professional_profile) }}</textarea>
            </div>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Profile Photograph (Optional)</label>
                @php $advPhoto = \App\Models\SiteSetting::mediaUrl($advocate->profile_photo_path); @endphp
                @if($advPhoto)
                    <img src="{{ $advPhoto }}" alt="{{ $advocate->full_name }}" class="w-16 h-16 rounded-full object-cover border border-gold-500 my-2">
                @endif
                <input type="file" name="profile_photo" accept="image/*" class="input-legal">
            </div>

            <div class="grid sm:grid-cols-3 gap-2 pt-1">
                <input type="hidden" name="is_public_in_directory" value="0">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_public_in_directory" value="1" {{ old('is_public_in_directory', $advocate->is_public_in_directory) ? 'checked' : '' }}> Public Directory</label>

                <input type="hidden" name="is_featured_on_website" value="0">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured_on_website" value="1" {{ old('is_featured_on_website', $advocate->is_featured_on_website) ? 'checked' : '' }}> Meet Our Team</label>

                <input type="hidden" name="show_contact_in_directory" value="0">
                <label class="flex items-center gap-2"><input type="checkbox" name="show_contact_in_directory" value="1" {{ old('show_contact_in_directory', $advocate->show_contact_in_directory) ? 'checked' : '' }}> Show Email</label>
            </div>

            <button type="submit" class="btn-navy">Save Advocate Details</button>
        </form>
    </div>

    <div class="lg:col-span-5 min-w-0 space-y-6">
        <form method="POST" action="{{ route('admin.lawyers.verify', $advocate) }}" class="card-legal space-y-4 text-sm">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Verification Decision</h2>
            <div>
                <label class="font-semibold">Decision *</label>
                <select name="action" class="input-legal">
                    <option value="approve">Approve &amp; Send Lawyer Portal Credentials</option>
                    <option value="request_info">Request Additional Information</option>
                    <option value="reject">Reject Application</option>
                </select>
            </div>
            <div>
                <label class="font-semibold">Verification Notes</label>
                <textarea name="verification_notes" rows="3" class="input-legal">{{ $advocate->verification_notes }}</textarea>
            </div>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_public_in_directory" value="1" {{ $advocate->is_public_in_directory ? 'checked' : '' }}> Show in Public Lawyer Directory</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured_on_website" value="1" {{ $advocate->is_featured_on_website ? 'checked' : '' }}> Feature on Meet Our Team</label>
            <button type="submit" class="btn-gold w-full">Submit Verification Action</button>
        </form>

        <div class="card-legal space-y-2 text-sm">
            <h2 class="text-lg font-serif font-bold text-navy-900">Uploaded Verification Documents (Private)</h2>
            <div class="text-xs text-zinc-500 pb-1">Collaboration: {{ implode(', ', $advocate->collaboration_types ?? []) }}</div>
            @forelse($advocate->documents as $doc)
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-1">
                    <span class="break-words">{{ strtoupper($doc->document_type) }} — {{ $doc->original_name }}</span>
                    <a href="{{ route('admin.lawyers.documents.download', $doc) }}" class="text-navy-900 underline font-semibold">Download</a>
                </div>
            @empty
                <p class="text-zinc-500">No private documents uploaded.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
