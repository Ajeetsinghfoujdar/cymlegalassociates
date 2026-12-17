@extends('layouts.public')

@section('meta_title', $page?->meta_title ?? 'Online Legal Consultation & Enquiry | CYM Legal Associates')
@section('meta_description', $page?->meta_description ?? 'Submit your legal or immigration enquiry to receive a unique Enquiry ID and Email/WhatsApp confirmation.')

@section('content')
<section class="bg-navy-900 text-white py-12 border-b-4 border-gold-500">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-serif font-bold">{{ $page?->h1_heading ?: 'Online Legal Consultation & Enquiry' }}</h1>
        <p class="text-sm text-slate-300 mt-1">{{ $page?->subtitle ?: 'Submit your legal or immigration enquiry to receive a unique Enquiry ID and Email/WhatsApp confirmation.' }}</p>
    </div>
</section>

<section class="max-w-4xl mx-auto px-4 py-10 space-y-6">
    @if(!empty($page?->body_content))
        <div class="card-legal prose-legal text-sm">
            {!! $page->safeBodyHtml() !!}
        </div>
    @endif
    <form method="POST" action="{{ route('enquiry.store') }}" enctype="multipart/form-data" class="card-legal space-y-5">
        @csrf
        <input type="hidden" name="source_page" value="{{ request()->fullUrl() }}">

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-slate-700">Full Name *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">WhatsApp Number *</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Alternative Contact Number (Optional)</label>
                <input type="text" name="alternative_contact_number" value="{{ old('alternative_contact_number') }}" class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Country *</label>
                <input type="text" name="country" value="{{ old('country', 'India') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">State *</label>
                <input type="text" name="state" value="{{ old('state') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">City *</label>
                <input type="text" name="city" value="{{ old('city') }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Service Required *</label>
                <select name="service_required" required class="input-legal">
                    @foreach($services as $svc)
                        <option value="{{ $svc }}" {{ (old('service_required', request('service')) === $svc) ? 'selected' : '' }}>{{ $svc }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Case / Enquiry Category *</label>
                <input type="text" name="enquiry_category" value="{{ old('enquiry_category', request('category', request('service', 'Legal Consultation'))) }}" required class="input-legal">
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Preferred Contact Method *</label>
                <select name="preferred_contact_method" required class="input-legal">
                    <option value="WhatsApp">WhatsApp</option>
                    <option value="Email">Email</option>
                    <option value="Phone">Phone</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Preferred Language *</label>
                <select name="preferred_language" required class="input-legal">
                    <option value="en">English</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-slate-700">Document Upload (Stored Privately)</label>
                <input type="file" name="document" class="input-legal">
            </div>
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">Complete Address (Optional)</label>
            <input type="text" name="complete_address" value="{{ old('complete_address') }}" class="input-legal">
        </div>

        <div>
            <label class="text-sm font-semibold text-slate-700">Brief Description of the Issue *</label>
            <textarea name="description" rows="4" required class="input-legal">{{ old('description') }}</textarea>
        </div>

        <div class="space-y-2 text-sm text-slate-700">
            <label class="flex items-start gap-2">
                <input type="checkbox" name="privacy_consent" value="1" required class="mt-0.5">
                <span>I consent to CYM Legal Associates processing my enquiry details according to the <a href="{{ route('website.page', 'privacy-policy') }}" class="underline text-navy-900">Privacy Policy</a>. *</span>
            </label>
            <label class="flex items-start gap-2">
                <input type="checkbox" name="marketing_consent" value="1" class="mt-0.5">
                <span>I separately consent to receive legal awareness updates, seminar invitations, and festival/campaign communications (optional).</span>
            </label>
        </div>

        <button type="submit" class="btn-gold">Submit Online Enquiry</button>
    </form>
</section>
@endsection
