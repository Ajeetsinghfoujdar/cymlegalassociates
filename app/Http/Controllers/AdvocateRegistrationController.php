<?php

namespace App\Http\Controllers;

use App\Models\Advocate;
use App\Models\AdvocateDocument;
use App\Models\AdvocateQualification;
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
    public function create(): View
    {
        $page = WebsitePage::where('slug', 'register-as-an-advocate')->first();

        return view('public.advocate-register', [
            'page' => $page,
            'practiceAreas' => config('cyd.advocate_practice_areas'),
            'collaborationTypes' => config('cyd.advocate_collaboration_types'),
        ]);
    }

    public function store(Request $request, CommunicationService $comms): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'email' => ['required', 'email', 'unique:advocates,email'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'alternative_contact_number' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'educational_qualification' => ['required', 'string', 'max:255'],
            'law_degree' => ['required', 'string', 'max:100'],
            'university_name' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'integer', 'min:1950', 'max:' . date('Y')],
            'bar_council_enrollment_number' => ['required', 'string', 'max:120'],
            'state_bar_council' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'professional_address' => ['required', 'string', 'max:1000'],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:70'],
            'primary_practice_area' => ['required', 'string', 'max:150'],
            'secondary_practice_areas' => ['nullable', 'array'],
            'secondary_practice_areas.*' => ['string', 'max:150'],
            'languages_known' => ['required', 'string', 'max:255'],
            'previous_experience' => ['required', 'string', 'max:3000'],
            'cv_document' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'bar_council_certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'supporting_documents' => ['nullable', 'array'],
            'supporting_documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'collaboration_types' => ['required', 'array', 'min:1'],
            'collaboration_types.*' => ['string', 'max:150'],
        ]);

        $advocate = DB::transaction(function () use ($request, $validated) {
            $regNo = 'CYM-ADV-' . date('Y') . '-' . str_pad((string) (Advocate::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $photoPath = $request->file('profile_photo')->store('advocates/photos', 'public');

            $advocate = Advocate::create([
                'registration_number' => $regNo,
                'full_name' => $validated['full_name'],
                'designation' => 'Advocate',
                'profile_photo_path' => $photoPath,
                'email' => $validated['email'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'alternative_contact_number' => $validated['alternative_contact_number'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'educational_qualification' => $validated['educational_qualification'],
                'law_degree' => $validated['law_degree'],
                'university_name' => $validated['university_name'],
                'graduation_year' => $validated['graduation_year'],
                'bar_council_enrollment_number' => $validated['bar_council_enrollment_number'],
                'state_bar_council' => $validated['state_bar_council'],
                'state' => $validated['state'],
                'city' => $validated['city'],
                'professional_address' => $validated['professional_address'],
                'years_of_experience' => $validated['years_of_experience'],
                'primary_practice_area' => $validated['primary_practice_area'],
                'secondary_practice_areas' => $validated['secondary_practice_areas'] ?? [],
                'languages_known' => $validated['languages_known'],
                'previous_experience' => $validated['previous_experience'],
                'collaboration_types' => $validated['collaboration_types'],
                'status' => 'pending',
            ]);

            AdvocateQualification::create([
                'advocate_id' => $advocate->id,
                'degree_name' => $validated['law_degree'],
                'institution' => $validated['university_name'],
                'year_completed' => $validated['graduation_year'],
                'specialization' => $validated['primary_practice_area'],
            ]);

            foreach ([
                'cv' => $request->file('cv_document'),
                'bar_council_certificate' => $request->file('bar_council_certificate'),
            ] as $type => $file) {
                $path = $file->store("advocates/documents/{$advocate->id}", 'private');
                AdvocateDocument::create([
                    'advocate_id' => $advocate->id,
                    'document_type' => $type,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }

            if ($request->hasFile('supporting_documents')) {
                foreach ($request->file('supporting_documents') as $sup) {
                    $path = $sup->store("advocates/documents/{$advocate->id}", 'private');
                    AdvocateDocument::create([
                        'advocate_id' => $advocate->id,
                        'document_type' => 'supporting_document',
                        'original_name' => $sup->getClientOriginalName(),
                        'file_path' => $path,
                        'mime_type' => $sup->getClientMimeType(),
                        'file_size' => $sup->getSize(),
                    ]);
                }
            }

            return $advocate;
        });

        // Notify admins
        $admins = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['super_admin', 'administrator']))->get();
        Notification::send($admins, new SystemAlertNotification(
            'New Advocate Registration',
            "{$advocate->full_name} ({$advocate->registration_number}) registered from {$advocate->city}, {$advocate->state}.",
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
            ->with('status', "Registration submitted! Your Registration Number is {$advocate->registration_number}. Our verification team will review your documents.");
    }
}
