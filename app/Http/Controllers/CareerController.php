<?php

namespace App\Http\Controllers;

use App\Models\CareerApplication;
use App\Models\SiteSetting;
use App\Models\WebsitePage;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CareerController extends Controller
{
    public const POSITIONS = [
        'Legal Associate (Litigation)',
        'Junior Advocate',
        'NRI & Property Documentation Executive',
        'Immigration Law Coordinator',
        'Legal Intern / Trainee',
        'Paralegal / Admin Coordinator',
        'Other / Open Application',
    ];

    public function index(): View
    {
        $page = WebsitePage::where('slug', 'careers')->where('is_published', true)->first();

        return view('public.careers', [
            'page' => $page,
            'positions' => self::POSITIONS,
        ]);
    }

    public function store(Request $request, CommunicationService $comms): RedirectResponse
    {
        $rawLinkedIn = trim((string) $request->input('linkedin_url', ''));
        if ($rawLinkedIn !== '' && ! preg_match('#^https?://#i', $rawLinkedIn)) {
            $request->merge(['linkedin_url' => 'https://' . $rawLinkedIn]);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:35'],
            'city' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:180'],
            'qualification_experience' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'cover_note' => ['nullable', 'string', 'max:4000'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $cvPath = null;
        $cvName = null;
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $cvName = $file->getClientOriginalName();
            $cvPath = Storage::disk('private')->putFile('careers', $file);
        }

        $code = 'CYM-CAR-' . date('Y') . '-' . str_pad((string) (CareerApplication::max('id') + 1), 4, '0', STR_PAD_LEFT);

        $application = CareerApplication::create([
            'application_code' => $code,
            'full_name' => trim($validated['full_name']),
            'email' => strtolower(trim($validated['email'])),
            'whatsapp_number' => trim($validated['whatsapp_number']),
            'city' => trim($validated['city']),
            'position' => trim($validated['position']),
            'qualification_experience' => $validated['qualification_experience'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'cover_note' => $validated['cover_note'] ?? null,
            'cv_path' => $cvPath,
            'cv_original_name' => $cvName,
            'status' => 'new',
        ]);

        $applicantBody = "Dear {$application->full_name},\n\n"
            . "Thank you for applying to join CYM Legal Associates. Your career application has been received.\n\n"
            . "Application ID: {$application->application_code}\n"
            . "Position Applied: {$application->position}\n"
            . "City / Location: {$application->city}\n"
            . "CV / Resume Attached: " . ($application->cv_original_name ?: 'Not uploaded (Optional)') . "\n"
            . "Status: Under Review\n\n"
            . "Our recruitment & partners desk will review your application and contact you if your profile aligns with current openings.\n\n"
            . "Warm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)";

        $comms->sendEmail(
            $application->email,
            "Career Application Received ({$application->application_code}) - {$application->position}",
            $applicantBody,
            $application->full_name,
            'career_acknowledgement',
            "career-ack-{$application->id}",
            $application
        );

        $waDigits = preg_replace('/[^0-9]/', '', (string) $application->whatsapp_number);
        $adminBody = "A new Career Application has been submitted on CYM Legal Associates.\n\n"
            . "Application ID: {$application->application_code}\n"
            . "Applicant Name: {$application->full_name}\n"
            . "Position: {$application->position}\n"
            . "Email: {$application->email}\n"
            . "WhatsApp / Mobile: {$application->whatsapp_number}\n"
            . "City: {$application->city}\n"
            . "Qualification / Exp: " . ($application->qualification_experience ?: 'Not specified') . "\n"
            . "CV Attached: " . ($application->cv_original_name ?: 'No CV uploaded (Optional)') . "\n"
            . ($waDigits ? "Applicant WhatsApp: https://wa.me/{$waDigits}\n" : '')
            . "Manage Careers CRM: " . route('admin.careers.index');

        $comms->sendEmail(
            SiteSetting::firmEmail(),
            "New Career Application ({$application->application_code}) - {$application->position}",
            $adminBody,
            'CYM Legal Associates Admin',
            'admin_career_alert',
            "career-admin-{$application->id}",
            $application
        );

        AuditLogger::log('career_application_submitted', CareerApplication::class, $application->id, "Career application {$application->application_code} submitted for {$application->position}.");

        return back()->with('status', "Thank you! Your Career Application ID is {$application->application_code}. Confirmation has been sent to your email.");
    }

    public function adminIndex(Request $request): View
    {
        abort_unless($request->user()->isAdminStaff(), 403);

        $applications = CareerApplication::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->input('q') . '%';
                $q->where(fn ($sub) => $sub->where('full_name', 'like', $s)
                    ->orWhere('email', 'like', $s)
                    ->orWhere('application_code', 'like', $s)
                    ->orWhere('position', 'like', $s));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $newCount = CareerApplication::where('status', 'new')->count();

        return view('admin.careers', compact('applications', 'newCount'));
    }

    public function updateStatus(Request $request, CareerApplication $application): RedirectResponse
    {
        abort_unless($request->user()->isAdminStaff(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:new,shortlisted,interviewed,hired,archived'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $application->update($validated);
        AuditLogger::log('career_application_updated', CareerApplication::class, $application->id, "Career application {$application->application_code} updated to {$validated['status']}.");

        return back()->with('status', "Application {$application->application_code} updated.");
    }

    public function downloadCv(Request $request, CareerApplication $application): StreamedResponse
    {
        abort_unless($request->user()->isAdminStaff(), 403);
        abort_unless($application->cv_path && Storage::disk('private')->exists($application->cv_path), 404);

        return Storage::disk('private')->download($application->cv_path, $application->cv_original_name ?: 'cv.pdf');
    }

    public function destroy(Request $request, CareerApplication $application): RedirectResponse
    {
        abort_unless($request->user()->isAdminStaff(), 403);

        $code = $application->application_code;
        if ($application->cv_path && Storage::disk('private')->exists($application->cv_path)) {
            Storage::disk('private')->delete($application->cv_path);
        }
        $application->delete();

        AuditLogger::log('career_application_deleted', CareerApplication::class, null, "Career application {$code} deleted.");

        return back()->with('status', "Career application {$code} deleted.");
    }
}
