<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advocate;
use App\Models\AdvocateDocument;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LawyerManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('lawyers.manage'), 403);

        $advocates = Advocate::query()
            ->when($request->filled('state'), fn ($q) => $q->where('state', 'like', '%' . $request->input('state') . '%'))
            ->when($request->filled('city'), fn ($q) => $q->where('city', 'like', '%' . $request->input('city') . '%'))
            ->when($request->filled('expertise'), fn ($q) => $q->where('primary_practice_area', $request->input('expertise')))
            ->when($request->filled('min_experience'), fn ($q) => $q->where('years_of_experience', '>=', (int) $request->input('min_experience')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.lawyers.index', compact('advocates'));
    }

    public function show(Request $request, Advocate $advocate): View
    {
        abort_unless($request->user()->hasPermission('lawyers.manage'), 403);
        $advocate->load(['documents', 'qualifications', 'user']);

        return view('admin.lawyers.show', compact('advocate'));
    }

    public function update(Request $request, Advocate $advocate): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('lawyers.manage'), 403);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:advocates,email,' . $advocate->id],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'alternative_contact_number' => ['nullable', 'string', 'max:30'],
            'educational_qualification' => ['required', 'string', 'max:255'],
            'law_degree' => ['required', 'string', 'max:100'],
            'university_name' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'integer', 'min:1950', 'max:' . date('Y')],
            'bar_council_enrollment_number' => ['required', 'string', 'max:100'],
            'state_bar_council' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'professional_address' => ['required', 'string', 'max:1000'],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:70'],
            'primary_practice_area' => ['required', 'string', 'max:255'],
            'languages_known' => ['required', 'string', 'max:255'],
            'previous_experience' => ['nullable', 'string', 'max:3000'],
            'professional_profile' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', 'in:pending,approved,rejected,needs_info'],
            'profile_photo' => ['nullable', 'image', 'max:4096'],
            'is_public_in_directory' => ['nullable', 'boolean'],
            'is_featured_on_website' => ['nullable', 'boolean'],
            'show_contact_in_directory' => ['nullable', 'boolean'],
        ]);

        $photoPath = $advocate->profile_photo_path;
        if ($request->hasFile('profile_photo')) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('profile_photo')->store('advocates', 'public');
        }

        $advocate->update([
            'full_name' => $validated['full_name'],
            'designation' => $validated['designation'] ?? $advocate->designation,
            'email' => $validated['email'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'alternative_contact_number' => $validated['alternative_contact_number'] ?? null,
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
            'languages_known' => $validated['languages_known'],
            'previous_experience' => $validated['previous_experience'] ?? $advocate->previous_experience,
            'professional_profile' => $validated['professional_profile'] ?? null,
            'status' => $validated['status'],
            'profile_photo_path' => $photoPath,
            'is_public_in_directory' => $request->boolean('is_public_in_directory'),
            'is_featured_on_website' => $request->boolean('is_featured_on_website'),
            'show_contact_in_directory' => $request->boolean('show_contact_in_directory'),
        ]);

        if ($advocate->user) {
            $advocate->user->update([
                'name' => $validated['full_name'],
                'phone' => $validated['alternative_contact_number'] ?? $advocate->user->phone,
                'whatsapp_number' => $validated['whatsapp_number'],
            ]);
        }

        AuditLogger::log('advocate_updated_by_admin', Advocate::class, $advocate->id, "Admin updated advocate {$advocate->registration_number}");

        return back()->with('status', "Advocate '{$advocate->full_name}' updated successfully.");
    }

    public function verify(Request $request, Advocate $advocate, CommunicationService $comms): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('lawyers.approve'), 403);

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject,request_info'],
            'verification_notes' => ['nullable', 'string', 'max:2000'],
            'is_featured_on_website' => ['nullable', 'boolean'],
            'is_public_in_directory' => ['nullable', 'boolean'],
        ]);

        if ($validated['action'] === 'approve') {
            $tempPassword = Str::random(10);
            DB::transaction(function () use ($request, $advocate, $validated, $tempPassword) {
                $user = $advocate->user ?? User::firstOrCreate(
                    ['email' => $advocate->email],
                    [
                        'name' => $advocate->full_name,
                        'phone' => $advocate->alternative_contact_number,
                        'whatsapp_number' => $advocate->whatsapp_number,
                        'password' => Hash::make($tempPassword),
                        'email_verified_at' => now(),
                    ]
                );
                $roleId = Role::where('slug', 'registered_lawyer')->value('id');
                if ($roleId) {
                    $user->roles()->syncWithoutDetaching([$roleId]);
                }

                $advocate->update([
                    'user_id' => $user->id,
                    'status' => 'approved',
                    'verification_notes' => $validated['verification_notes'] ?? 'Documents verified.',
                    'is_featured_on_website' => $request->boolean('is_featured_on_website'),
                    'is_public_in_directory' => $request->boolean('is_public_in_directory', true),
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

                $advocate->documents()->update(['is_verified' => true]);
            });

            $rendered = $comms->renderTemplate('advocate_approved', [
                'full_name' => $advocate->full_name,
                'registration_number' => $advocate->registration_number,
                'login_url' => route('lawyer.login'),
                'email' => $advocate->email,
                'temporary_password' => $tempPassword,
            ]);

            $comms->sendEmail(
                $advocate->email,
                $rendered['subject'],
                $rendered['email_body'],
                $advocate->full_name,
                'advocate_approved',
                "advocate-approved-{$advocate->id}",
                $advocate
            );
            $comms->sendWhatsApp(
                $advocate->whatsapp_number,
                $rendered['whatsapp_body'],
                $advocate->full_name,
                $rendered['whatsapp_template'],
                "advocate-wa-approved-{$advocate->id}",
                $advocate
            );
        } elseif ($validated['action'] === 'reject') {
            $advocate->update([
                'status' => 'rejected',
                'verification_notes' => $validated['verification_notes'] ?? 'Verification rejected.',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
        } else {
            $advocate->update([
                'status' => 'additional_info_requested',
                'verification_notes' => $validated['verification_notes'] ?? 'Additional documents requested.',
            ]);

            $comms->sendEmail(
                $advocate->email,
                "Additional Information Requested - {$advocate->registration_number}",
                "Dear {$advocate->full_name},\n\nOur verification team requested additional details for {$advocate->registration_number}:\n" . ($validated['verification_notes'] ?? ''),
                $advocate->full_name
            );
        }

        AuditLogger::log("advocate_{$validated['action']}", Advocate::class, $advocate->id, "Advocate {$advocate->registration_number} status set to {$advocate->status}.");

        return back()->with('status', "Advocate status updated to {$advocate->status}.");
    }

    public function downloadDocument(Request $request, AdvocateDocument $document): StreamedResponse
    {
        abort_unless($request->user()->hasPermission('lawyers.manage'), 403);
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        return Storage::disk('private')->download($document->file_path, $document->original_name);
    }
}
