<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
use App\Support\LogoProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $logoLight = SiteSetting::getValue('firm_logo_light');
        $logoDark = SiteSetting::getValue('firm_logo_dark');
        $firmPhone = SiteSetting::firmPhone();
        $firmWhatsapp = SiteSetting::firmWhatsapp();
        $firmEmail = SiteSetting::firmEmail();
        $firmAddress = SiteSetting::firmAddress();
        $firmAddress2 = SiteSetting::firmAddress2();
        $socialLinkedin = SiteSetting::getValue('social_linkedin', '');
        $socialFacebook = SiteSetting::getValue('social_facebook', '');
        $socialInstagram = SiteSetting::getValue('social_instagram', '');
        $socialYoutube = SiteSetting::getValue('social_youtube', '');
        $socialX = SiteSetting::getValue('social_x', '');
        $socialThreads = SiteSetting::getValue('social_threads', '');
        $socialTelegram = SiteSetting::getValue('social_telegram', '');
        $disclaimer = SiteSetting::disclaimerConfig();

        return view('admin.profile', compact(
            'user',
            'logoLight',
            'logoDark',
            'firmPhone',
            'firmWhatsapp',
            'firmEmail',
            'firmAddress',
            'firmAddress2',
            'socialLinkedin',
            'socialFacebook',
            'socialInstagram',
            'socialYoutube',
            'socialX',
            'socialThreads',
            'socialTelegram',
            'disclaimer'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        // Automatically sync admin phone & WhatsApp to the public header/footer when updated by leadership
        if ($user->hasAnyRole(['super_admin', 'administrator', 'founder_management'])) {
            if (! empty(trim((string) ($validated['phone'] ?? '')))) {
                SiteSetting::setValue('firm_phone', trim($validated['phone']));
            }
            if (! empty(trim((string) ($validated['whatsapp_number'] ?? '')))) {
                SiteSetting::setValue('firm_whatsapp', trim($validated['whatsapp_number']));
            }
        }

        AuditLogger::log('admin_profile_updated', get_class($user), $user->id, 'Admin updated profile details.');

        return redirect()->route('admin.profile.edit', ['section' => 'profile'])
            ->with('status', 'Admin profile updated successfully.');
    }

    public function updateFirmContact(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->hasAnyRole(['super_admin', 'administrator', 'founder_management']),
            403,
            'Only administrators can update website contact details.'
        );

        $validated = $request->validate([
            'firm_phone' => ['required', 'string', 'max:40'],
            'firm_whatsapp' => ['required', 'string', 'max:40'],
            'firm_email' => ['required', 'email', 'max:255'],
            'firm_address' => ['required', 'string', 'max:400'],
            'firm_address_2' => ['nullable', 'string', 'max:400'],
        ]);

        SiteSetting::setValue('firm_phone', trim($validated['firm_phone']));
        SiteSetting::setValue('firm_whatsapp', trim($validated['firm_whatsapp']));
        SiteSetting::setValue('firm_email', trim($validated['firm_email']));
        SiteSetting::setValue('firm_address', trim($validated['firm_address']));
        SiteSetting::setValue('firm_address_2', trim((string) ($validated['firm_address_2'] ?? '')));

        AuditLogger::log('firm_contact_updated', SiteSetting::class, null, 'Public website contact details updated.');

        return redirect()->route('admin.profile.edit', ['section' => 'contact'])
            ->with('status', 'Website contact details updated across header, footer, and public pages.');
    }

    public function updateSocialLinks(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->hasAnyRole(['super_admin', 'administrator', 'founder_management']),
            403,
            'Only administrators can update social media links.'
        );

        $validated = $request->validate([
            'social_linkedin' => ['nullable', 'string', 'max:255'],
            'social_instagram' => ['nullable', 'string', 'max:255'],
            'social_facebook' => ['nullable', 'string', 'max:255'],
            'social_youtube' => ['nullable', 'string', 'max:255'],
            'social_x' => ['nullable', 'string', 'max:255'],
            'social_threads' => ['nullable', 'string', 'max:255'],
            'social_telegram' => ['nullable', 'string', 'max:255'],
        ]);

        $normalize = static function (string $key, ?string $raw): ?string {
            $val = trim((string) $raw);
            if ($val === '') {
                return null;
            }
            if (preg_match('#^https?://#i', $val)) {
                return $val;
            }

            $handle = ltrim($val, '@/');
            return match ($key) {
                'social_linkedin' => str_contains($val, 'linkedin.com')
                    ? 'https://' . ltrim($val, '/')
                    : 'https://www.linkedin.com/company/' . \Illuminate\Support\Str::slug($handle),
                'social_instagram' => 'https://www.instagram.com/' . $handle,
                'social_facebook' => 'https://www.facebook.com/' . $handle,
                'social_youtube' => 'https://www.youtube.com/@' . $handle,
                'social_x' => 'https://x.com/' . $handle,
                'social_threads' => 'https://www.threads.net/@' . $handle,
                'social_telegram' => 'https://t.me/' . $handle,
                default => 'https://' . ltrim($val, '/'),
            };
        };

        foreach (['social_linkedin', 'social_instagram', 'social_facebook', 'social_youtube', 'social_x', 'social_threads', 'social_telegram'] as $key) {
            SiteSetting::setValue($key, $normalize($key, $validated[$key] ?? null));
        }

        AuditLogger::log('firm_social_updated', SiteSetting::class, null, 'Footer social media links updated.');

        return redirect()->route('admin.profile.edit', ['section' => 'social'])
            ->with('status', 'Footer social media links updated.');
    }

    public function updateDisclaimer(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->hasAnyRole(['super_admin', 'administrator', 'founder_management']),
            403,
            'Only administrators can update website disclaimer settings.'
        );

        $validated = $request->validate([
            'disclaimer_enabled' => ['nullable', 'boolean'],
            'disclaimer_title' => ['required', 'string', 'max:255'],
            'disclaimer_content' => ['required', 'string', 'max:15000'],
            'disclaimer_agree_text' => ['required', 'string', 'max:60'],
            'disclaimer_disagree_text' => ['required', 'string', 'max:60'],
        ]);

        SiteSetting::setValue('disclaimer_enabled', $request->boolean('disclaimer_enabled') ? '1' : '0');
        SiteSetting::setValue('disclaimer_title', trim($validated['disclaimer_title']));
        SiteSetting::setValue('disclaimer_content', trim($validated['disclaimer_content']));
        SiteSetting::setValue('disclaimer_agree_text', trim($validated['disclaimer_agree_text']));
        SiteSetting::setValue('disclaimer_disagree_text', trim($validated['disclaimer_disagree_text']));

        AuditLogger::log('disclaimer_popup_updated', SiteSetting::class, null, 'Website disclaimer confirmation popup updated.');

        return redirect()->route('admin.profile.edit', ['section' => 'disclaimer'])
            ->with('status', 'Disclaimer & Confirmation popup updated.');
    }

    public function updateLogo(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->hasAnyRole(['super_admin', 'administrator', 'founder_management']),
            403,
            'Only administrators can update firm branding.'
        );

        $request->validate([
            'firm_logo_light' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'firm_logo_dark' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'firm_favicon' => ['nullable', 'file', 'mimes:png,ico,svg,webp,jpg,jpeg', 'max:1024'],
        ]);

        if (! $request->hasFile('firm_logo_light') && ! $request->hasFile('firm_logo_dark') && ! $request->hasFile('firm_favicon')) {
            return back()->withErrors(['firm_logo_light' => 'Please select at least one logo or favicon file to upload.']);
        }

        if ($request->hasFile('firm_favicon')) {
            $existingFav = SiteSetting::getValue('firm_favicon');
            if ($existingFav && Storage::disk('public')->exists($existingFav)) {
                Storage::disk('public')->delete($existingFav);
            }
            $favPath = $request->file('firm_favicon')->store('branding', 'public');
            SiteSetting::setValue('firm_favicon', $favPath);
        }

        foreach (['firm_logo_light', 'firm_logo_dark'] as $field) {
            if ($request->hasFile($field)) {
                $existing = SiteSetting::getValue($field);
                if ($existing && Storage::disk('public')->exists($existing)) {
                    Storage::disk('public')->delete($existing);
                }
                $rawPath = $request->file($field)->store('branding', 'public');
                $processedPath = LogoProcessor::processForTheme($rawPath, $field === 'firm_logo_dark');
                if ($processedPath !== $rawPath && Storage::disk('public')->exists($rawPath)) {
                    Storage::disk('public')->delete($rawPath);
                }
                SiteSetting::setValue($field, $processedPath);
            }
        }

        // If only Primary (Light) Logo was uploaded, auto-generate a crisp Dark-Header transparent variant
        if ($request->hasFile('firm_logo_light') && ! $request->hasFile('firm_logo_dark')) {
            $existingDark = SiteSetting::getValue('firm_logo_dark');
            if ($existingDark && Storage::disk('public')->exists($existingDark)) {
                Storage::disk('public')->delete($existingDark);
            }
            $lightPath = SiteSetting::getValue('firm_logo_light');
            if ($lightPath) {
                $autoDark = LogoProcessor::processForTheme($lightPath, true);
                SiteSetting::setValue('firm_logo_dark', $autoDark);
            }
        }

        AuditLogger::log('firm_logo_updated', SiteSetting::class, null, 'Firm logo updated from Admin Profile.');

        return redirect()->route('admin.profile.edit', ['section' => 'logo'])
            ->with('status', 'Firm logo updated and applied across the website and portals.');
    }

    public function resetLogo(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->hasAnyRole(['super_admin', 'administrator', 'founder_management']),
            403
        );

        foreach (['firm_logo_light', 'firm_logo_dark', 'firm_favicon'] as $field) {
            $existing = SiteSetting::getValue($field);
            if ($existing && Storage::disk('public')->exists($existing)) {
                Storage::disk('public')->delete($existing);
            }
            SiteSetting::setValue($field, null);
        }

        AuditLogger::log('firm_logo_reset', SiteSetting::class, null, 'Firm logo reset to default CYM wordmark.');

        return redirect()->route('admin.profile.edit', ['section' => 'logo'])
            ->with('status', 'Firm logo reset to default CYM Legal Associates wordmark.');
    }
}
