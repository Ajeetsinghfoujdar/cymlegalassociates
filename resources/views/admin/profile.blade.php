@extends('layouts.portal')

@section('title', 'Profile | CYM Legal Associates')
@section('heading', 'Profile Settings')

@section('content')
@php
    $canManageBranding = $user->hasAnyRole(['super_admin', 'administrator', 'founder_management']);
    $activeSection = request()->query('section', 'profile');
    if (! in_array($activeSection, ['profile', 'contact', 'logo', 'social', 'disclaimer'], true)) {
        $activeSection = 'profile';
    }
    if (! $canManageBranding && $activeSection !== 'profile') {
        $activeSection = 'profile';
    }
@endphp

<!-- Section Navigation Tabs -->
<div class="flex flex-wrap items-center gap-2 border-b border-stone-200 pb-3 text-sm" role="tablist">
    <button type="button" onclick="switchProfileTab('profile')" data-tab-btn="profile"
            class="profile-tab-btn rounded-lg px-4 py-2 font-semibold transition {{ $activeSection === 'profile' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
        My Profile
    </button>
    @if($canManageBranding)
        <button type="button" onclick="switchProfileTab('contact')" data-tab-btn="contact"
                class="profile-tab-btn rounded-lg px-4 py-2 font-semibold transition {{ $activeSection === 'contact' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Website Contact &amp; Offices
        </button>
        <button type="button" onclick="switchProfileTab('logo')" data-tab-btn="logo"
                class="profile-tab-btn rounded-lg px-4 py-2 font-semibold transition {{ $activeSection === 'logo' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Firm Logo
        </button>
        <button type="button" onclick="switchProfileTab('social')" data-tab-btn="social"
                class="profile-tab-btn rounded-lg px-4 py-2 font-semibold transition {{ $activeSection === 'social' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Social Media Links
        </button>
        <button type="button" onclick="switchProfileTab('disclaimer')" data-tab-btn="disclaimer"
                class="profile-tab-btn rounded-lg px-4 py-2 font-semibold transition {{ $activeSection === 'disclaimer' ? 'bg-navy-900 text-gold-400 shadow-sm' : 'bg-white border border-stone-200 text-zinc-700 hover:bg-stone-100' }}">
            Disclaimer Popup
        </button>
    @endif
</div>

<!-- Tab 1: My Profile -->
<div data-tab-panel="profile" class="{{ $activeSection === 'profile' ? '' : 'hidden' }} max-w-3xl">
    <form method="POST" action="{{ route('admin.profile.update') }}" class="card-legal space-y-4 text-sm">
        @csrf
        <h2 class="text-lg font-serif font-bold text-navy-900">My Profile Information</h2>
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold text-zinc-600">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $user->whatsapp_number) }}" class="input-legal">
            </div>
        </div>
        <p class="text-xs text-zinc-500">Saving Phone and WhatsApp here also updates the public website header, footer, and WhatsApp button.</p>
        <div class="border-t border-stone-200 pt-3 grid sm:grid-cols-2 gap-3">
            <div>
                <label class="text-xs font-semibold text-zinc-600">New Password (optional)</label>
                <div class="relative">
                    <input id="admin-new-password" type="password" name="password" autocomplete="new-password" placeholder="Leave blank to keep current" class="input-legal pr-11">
                    <button type="button" onclick="toggleProfilePassword('admin-new-password', this)" aria-label="Show or hide password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-navy-900 p-1">
                        <svg data-eye="show" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg data-eye="hide" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Confirm New Password</label>
                <div class="relative">
                    <input id="admin-confirm-password" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Confirm password" class="input-legal pr-11">
                    <button type="button" onclick="toggleProfilePassword('admin-confirm-password', this)" aria-label="Show or hide password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-navy-900 p-1">
                        <svg data-eye="show" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg data-eye="hide" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
            </div>
        </div>
        <script>
        function toggleProfilePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const showText = input.type === 'password';
            input.type = showText ? 'text' : 'password';
            btn.querySelector('[data-eye="show"]').classList.toggle('hidden', showText);
            btn.querySelector('[data-eye="hide"]').classList.toggle('hidden', !showText);
        }
        </script>
        <button type="submit" class="btn-navy">Save Profile Changes</button>
    </form>
</div>

@if($canManageBranding)
    <!-- Tab 2: Website Contact & Offices -->
    <div data-tab-panel="contact" class="{{ $activeSection === 'contact' ? '' : 'hidden' }} max-w-3xl">
        <form method="POST" action="{{ route('admin.profile.contact.update') }}" class="card-legal space-y-4 text-sm">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Website Header, Footer &amp; Office Addresses</h2>
            <p class="text-xs text-zinc-600">
                Controls the public Phone, WhatsApp, Email, and up to two Office Addresses shown on the website header, footer, contact section, and service pages.
            </p>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Public Phone Number *</label>
                    <input type="text" name="firm_phone" value="{{ old('firm_phone', $firmPhone) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Public WhatsApp Number *</label>
                    <input type="text" name="firm_whatsapp" value="{{ old('firm_whatsapp', $firmWhatsapp) }}" required class="input-legal">
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Public Email Address *</label>
                <input type="email" name="firm_email" value="{{ old('firm_email', $firmEmail) }}" required class="input-legal">
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Office Address 1 *</label>
                <textarea name="firm_address" rows="2" required class="input-legal">{{ old('firm_address', $firmAddress) }}</textarea>
            </div>
            <div>
                <label class="text-xs font-semibold text-zinc-600">Office Address 2 (Optional)</label>
                <textarea name="firm_address_2" rows="2" placeholder="Second branch / chamber address (leave blank to hide)" class="input-legal">{{ old('firm_address_2', $firmAddress2) }}</textarea>
            </div>
            <button type="submit" class="btn-gold">Update Website Contact Info</button>
        </form>
    </div>

    <!-- Tab 3: Firm Logo -->
    <div data-tab-panel="logo" class="{{ $activeSection === 'logo' ? '' : 'hidden' }} max-w-3xl">
        <div class="card-legal space-y-4 text-sm">
            <h2 class="text-lg font-serif font-bold text-navy-900">Upload Firm Logo</h2>
            <p class="text-xs text-zinc-600">
                Upload your CYM Legal Associates logo (PNG, JPG, WEBP, or SVG). It automatically trims blank margins and generates crisp Light &amp; Dark versions for headers, footer, login pages, and sidebar.
            </p>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="rounded-lg border border-stone-200 bg-white p-4 text-center space-y-2">
                    <div class="text-xs font-semibold text-zinc-500 uppercase">Light Background Preview</div>
                    <div class="py-2 flex items-center justify-center min-h-[88px]">
                        <x-cym-logo theme="light" :compact="true" />
                    </div>
                </div>
                <div class="rounded-lg border border-navy-800 bg-navy-950 p-4 text-center space-y-2">
                    <div class="text-xs font-semibold text-stone-400 uppercase">Dark Header Preview</div>
                    <div class="py-2 flex items-center justify-center min-h-[88px]">
                        <x-cym-logo theme="dark" :compact="true" />
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.profile.logo.update') }}" enctype="multipart/form-data" class="space-y-4 pt-2">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-zinc-700">Primary Logo (Light / Website Header &amp; Login Pages)</label>
                    <input type="file" name="firm_logo_light" accept="image/*" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-700">Dark Background Logo (Optional)</label>
                    <input type="file" name="firm_logo_dark" accept="image/*" class="input-legal">
                    <p class="text-xs text-zinc-500 mt-1">If omitted, a crisp white + gold transparent dark version is generated automatically from your Primary Logo.</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-700">Website Favicon (Optional — PNG, SVG, or ICO)</label>
                    <div class="flex items-center gap-3 mt-1">
                        <img src="{{ \App\Models\SiteSetting::faviconUrl() }}" alt="Current Favicon" class="w-8 h-8 rounded border border-stone-200 bg-white p-0.5 object-contain">
                        <input type="file" name="firm_favicon" accept=".png,.svg,.ico,.webp,.jpg,.jpeg" class="input-legal !mt-0 flex-1">
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="btn-gold">Upload &amp; Apply Logo</button>
                </div>
            </form>

            @if($logoLight || $logoDark)
                <form method="POST" action="{{ route('admin.profile.logo.reset') }}" onsubmit="return confirm('Reset uploaded logo back to default CYM wordmark?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-rose-700 underline">Reset to Default CYM Wordmark</button>
                </form>
            @endif
        </div>
    </div>

    <!-- Tab 4: Footer Social Media Links -->
    <div data-tab-panel="social" class="{{ $activeSection === 'social' ? '' : 'hidden' }} max-w-3xl">
        <form method="POST" action="{{ route('admin.profile.social.update') }}" class="card-legal space-y-4 text-sm">
            @csrf
            <h2 class="text-lg font-serif font-bold text-navy-900">Footer Social Media Links</h2>
            <p class="text-xs text-zinc-600">
                Add your official social profile URLs or @usernames (empty fields are hidden automatically on the website &amp; email footer).
            </p>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-zinc-600">LinkedIn (URL or Company Name)</label>
                    <input type="text" name="social_linkedin" value="{{ old('social_linkedin', $socialLinkedin) }}" placeholder="https://www.linkedin.com/company/cym-legal-associates" class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Instagram (URL or @username)</label>
                    <input type="text" name="social_instagram" value="{{ old('social_instagram', $socialInstagram) }}" placeholder="@cymlegalassociates or https://instagram.com/..." class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Facebook (URL or @username)</label>
                    <input type="text" name="social_facebook" value="{{ old('social_facebook', $socialFacebook) }}" placeholder="@cymlegalassociates or https://facebook.com/..." class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">YouTube (URL or @username)</label>
                    <input type="text" name="social_youtube" value="{{ old('social_youtube', $socialYoutube) }}" placeholder="@cymlegalassociates or https://youtube.com/@..." class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">X / Twitter (URL or @username)</label>
                    <input type="text" name="social_x" value="{{ old('social_x', $socialX) }}" placeholder="@cymlegalassociates or https://x.com/..." class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Threads (URL or @username)</label>
                    <input type="text" name="social_threads" value="{{ old('social_threads', $socialThreads) }}" placeholder="@cymlegalassociates or https://www.threads.net/@..." class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Telegram (URL or @username)</label>
                    <input type="text" name="social_telegram" value="{{ old('social_telegram', $socialTelegram) }}" placeholder="@cymlegalassociates or https://t.me/..." class="input-legal">
                </div>
            </div>
            <button type="submit" class="btn-navy">Save Social Links</button>
        </form>
    </div>

    <!-- Tab 5: Bar Council Disclaimer & Confirmation Popup -->
    <div data-tab-panel="disclaimer" class="{{ $activeSection === 'disclaimer' ? '' : 'hidden' }} max-w-4xl">
        <form method="POST" action="{{ route('admin.profile.disclaimer.update') }}" class="card-legal space-y-4 text-sm">
            @csrf
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-serif font-bold text-navy-900">Disclaimer &amp; Confirmation Popup</h2>
                <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold text-navy-900 underline">Preview on Website</a>
            </div>
            <p class="text-xs text-zinc-600">
                Shown to first-time visitors in accordance with Bar Council of India guidelines before browsing the website.
            </p>

            <input type="hidden" name="disclaimer_enabled" value="0">
            <label class="flex items-center gap-2 text-sm font-medium text-zinc-800">
                <input type="checkbox" name="disclaimer_enabled" value="1" {{ old('disclaimer_enabled', $disclaimer['enabled']) ? 'checked' : '' }}>
                <span>Enable Disclaimer &amp; Confirmation Popup on Website</span>
            </label>

            <div>
                <label class="text-xs font-semibold text-zinc-600">Popup Heading *</label>
                <input type="text" name="disclaimer_title" value="{{ old('disclaimer_title', $disclaimer['title']) }}" required class="input-legal font-semibold">
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                    <label for="disclaimer-editor" class="text-xs font-semibold text-zinc-600">Popup Content * (CKEditor)</label>
                    <span class="text-[11px] text-zinc-400">Rich Text Editor</span>
                </div>
                <textarea id="disclaimer-editor" name="disclaimer_content" rows="10" class="input-legal">{{ old('disclaimer_content', $disclaimer['raw_content']) }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Agree Button Label *</label>
                    <input type="text" name="disclaimer_agree_text" value="{{ old('disclaimer_agree_text', $disclaimer['agree_text']) }}" required class="input-legal">
                </div>
                <div>
                    <label class="text-xs font-semibold text-zinc-600">Disagree Button Label *</label>
                    <input type="text" name="disclaimer_disagree_text" value="{{ old('disclaimer_disagree_text', $disclaimer['disagree_text']) }}" required class="input-legal">
                </div>
            </div>

            <button type="submit" class="btn-gold">Save Disclaimer Popup</button>
        </form>
    </div>
@endif

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const discEl = document.getElementById('disclaimer-editor');
    if (discEl && window.ClassicEditor) {
        window.ClassicEditor.create(discEl, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'undo', 'redo']
        }).then((editor) => {
            const form = discEl.closest('form');
            if (form) {
                form.addEventListener('submit', () => editor.updateSourceElement());
            }
        }).catch(() => {});
    }
});
function switchProfileTab(section) {
    document.querySelectorAll('[data-tab-panel]').forEach(panel => {
        panel.classList.toggle('hidden', panel.dataset.tabPanel !== section);
    });
    document.querySelectorAll('[data-tab-btn]').forEach(btn => {
        const active = btn.dataset.tabBtn === section;
        btn.classList.toggle('bg-navy-900', active);
        btn.classList.toggle('text-gold-400', active);
        btn.classList.toggle('shadow-sm', active);
        btn.classList.toggle('bg-white', !active);
        btn.classList.toggle('border', !active);
        btn.classList.toggle('border-stone-200', !active);
        btn.classList.toggle('text-zinc-700', !active);
        btn.classList.toggle('hover:bg-stone-100', !active);
    });
    if (window.history && window.history.replaceState) {
        const url = new URL(window.location.href);
        url.searchParams.set('section', section);
        window.history.replaceState({}, '', url);
    }
}
</script>
@endsection
