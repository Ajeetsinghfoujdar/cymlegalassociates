<?php

namespace App\Http\Controllers;

use App\Models\Advocate;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\WebsitePage;
use App\Notifications\SystemAlertNotification;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AdvocateRegistrationController extends Controller
{
    public const PROFESSIONAL_TITLES = [
        'Lawyer',
        'Consultant',
        'Advocate',
        'Solicitor',
        'Attorney',
        'Barrister',
    ];

    public function create(): View
    {
        $page = WebsitePage::where('slug', 'register-as-an-advocate')->first();

        return view('public.advocate-register', [
            'page' => $page,
            'professionalTitles' => self::PROFESSIONAL_TITLES,
            'practiceAreas' => config('cyd.advocate_practice_areas'),
            'collaborationTypes' => config('cyd.advocate_collaboration_types'),
        ]);
    }

    public function store(Request $request, CommunicationService $comms): RedirectResponse
    {
        // Normalize optional URL inputs if the protocol was omitted
        foreach (['website_url', 'linkedin_url'] as $urlField) {
            $raw = trim((string) $request->input($urlField, ''));
            if ($raw !== '' && ! preg_match('#^https?://#i', $raw)) {
                $request->merge([$urlField => 'https://' . $raw]);
            }
        }

        $validated = $request->validate([
            // Section 1 – Personal Information
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:advocates,email'],
            'whatsapp_number' => ['required', 'string', 'max:35'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'country' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Section 2 – Professional Information
            'designation' => ['required', 'in:' . implode(',', self::PROFESSIONAL_TITLES)],
            'state_bar_council' => ['required', 'string', 'max:255'],
            'bar_council_enrollment_number' => ['required', 'string', 'max:120'],
            'enrolment_year' => ['required', 'integer', 'min:1950', 'max:' . date('Y')],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:70'],

            // Section 3 – Legal Expertise
            'primary_practice_area' => ['required', 'string', 'max:150'],
            'sub_practice_area' => ['required', 'string', 'max:255'],
            'specialisation' => ['required', 'string', 'max:255'],
            'jurisdictions' => ['required', 'string', 'max:500'],
            'languages_known' => ['required', 'string', 'max:255'],

            // Section 4 – Professional Profile
            'firm_name' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'collaboration_types' => ['required', 'array', 'min:1'],
            'collaboration_types.*' => ['string', 'max:150'],

            // Section 5 – Declaration
            'confirmed_accurate' => ['accepted'],
            'confirmed_authorised' => ['accepted'],
            'agreed_terms' => ['accepted'],
        ], [
            'confirmed_accurate.accepted' => 'Please confirm that the information provided is accurate.',
            'confirmed_authorised.accepted' => 'Please confirm that you are authorised to practise law in your stated jurisdiction.',
            'agreed_terms.accepted' => 'Please agree to the Terms & Conditions and Privacy Policy.',
        ]);

        $advocate = DB::transaction(function () use ($request, $validated) {
            $regNo = 'CYM-ADV-' . date('Y') . '-' . str_pad((string) (Advocate::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $photoPath = $request->file('profile_photo')->store('advocates/photos', 'public');

            return Advocate::create([
                'registration_number' => $regNo,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'date_of_birth' => $validated['date_of_birth'],
                'country' => $validated['country'],
                'state' => '',
                'city' => $validated['city'],
                'designation' => $validated['designation'],
                'state_bar_council' => $validated['state_bar_council'],
                'bar_council_enrollment_number' => $validated['bar_council_enrollment_number'],
                'enrolment_year' => (int) $validated['enrolment_year'],
                'graduation_year' => (int) $validated['enrolment_year'],
                'years_of_experience' => (int) $validated['years_of_experience'],
                'educational_qualification' => '',
                'law_degree' => '',
                'university_name' => '',
                'professional_address' => '',
                'primary_practice_area' => $validated['primary_practice_area'],
                'sub_practice_area' => $validated['sub_practice_area'],
                'specialisation' => $validated['specialisation'],
                'jurisdictions' => $validated['jurisdictions'],
                'languages_known' => $validated['languages_known'],
                'firm_name' => $validated['firm_name'] ?? null,
                'website_url' => $validated['website_url'] ?? null,
                'linkedin_url' => $validated['linkedin_url'] ?? null,
                'profile_photo_path' => $photoPath,
                'collaboration_types' => $validated['collaboration_types'],
                'confirmed_accurate' => true,
                'confirmed_authorised' => true,
                'agreed_terms' => true,
                'status' => 'pending',
            ]);
        });

        // Notify admins
        $admins = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['super_admin', 'administrator']))->get();
        Notification::send($admins, new SystemAlertNotification(
            'New Advocate Registration',
            "{$advocate->full_name} ({$advocate->registration_number}) registered from {$advocate->city}, {$advocate->country}.",
            route('admin.lawyers.index')
        ));

        // Send acknowledgement email & WhatsApp
        $rendered = $comms->renderTemplate('advocate_registration_ack', [
            'full_name' => $advocate->full_name,
            'registration_number' => $advocate->registration_number,
        ]);

        $comms->sendEmail(
            $advocate->email,
            $rendered['subject'],
            $rendered['email_body'],
            $advocate->full_name,
            'advocate_registration_ack',
            "advocate-ack-{$advocate->id}",
            $advocate
        );

        $waDigits = preg_replace('/[^0-9]/', '', (string) $advocate->whatsapp_number);
        $comms->sendEmail(
            SiteSetting::firmEmail(),
            "New Advocate Application ({$advocate->registration_number}) - {$advocate->full_name}",
            "A new Advocate Registration application has been received on CYM Legal Associates.\n\n"
                . "Registration Number: {$advocate->registration_number}\n"
                . "Full Name: {$advocate->full_name}\n"
                . "Title: {$advocate->designation}\n"
                . "Email: {$advocate->email}\n"
                . "Mobile / WhatsApp: {$advocate->whatsapp_number}\n"
                . "Practice Area: {$advocate->primary_practice_area}\n"
                . "Location: {$advocate->city}, {$advocate->country}\n"
                . ($waDigits ? "Advocate WhatsApp: https://wa.me/{$waDigits}\n" : '')
                . "Review URL: " . route('admin.lawyers.show', $advocate),
            'CYM Legal Associates Admin',
            'admin_advocate_alert',
            "advocate-admin-ack-{$advocate->id}",
            $advocate
        );
        $comms->sendWhatsApp(
            $advocate->whatsapp_number,
            $rendered['whatsapp_body'],
            $advocate->full_name,
            $rendered['whatsapp_template'],
            "advocate-wa-ack-{$advocate->id}",
            $advocate
        );

        AuditLogger::log('advocate_registered', Advocate::class, $advocate->id, "Advocate registration {$advocate->registration_number} submitted.");

        return redirect()
            ->route('advocate.register')
            ->with('status', "Registration submitted! Your Registration Number is {$advocate->registration_number}. Our verification team will review your application.");
    }
}
