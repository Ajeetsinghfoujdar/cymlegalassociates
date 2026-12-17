<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Seminar;
use App\Models\SeminarRegistration;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function show(Seminar $seminar): View
    {
        return view('public.seminar-show', compact('seminar'));
    }

    public function register(Request $request, Seminar $seminar, CommunicationService $comms): RedirectResponse
    {
        if ($seminar->registration_status !== 'open' || $seminar->seatsRemaining() <= 0) {
            return back()->withErrors(['seminar' => 'Registrations for this seminar are currently closed or full.']);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'professional_category' => ['required', 'string', 'max:150'],
            'seminar_topic' => ['nullable', 'string', 'max:255'],
            'attendance_type' => ['required', 'in:Online,Offline,Hybrid'],
            'questions_comments' => ['nullable', 'string', 'max:2000'],
        ]);

        $registration = DB::transaction(function () use ($seminar, $validated) {
            $lead = Lead::create([
                'lead_code' => 'CYM-LD-' . date('Y') . '-' . str_pad((string) (Lead::max('id') + 1), 4, '0', STR_PAD_LEFT),
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'country' => $validated['country'],
                'city' => $validated['city'],
                'service_interest' => 'Seminar: ' . $seminar->title,
                'source' => 'seminar_registration',
                'stage' => 'new',
            ]);

            $regCode = 'CYM-SEM-' . date('Y') . '-' . str_pad((string) (SeminarRegistration::max('id') + 1), 4, '0', STR_PAD_LEFT);

            return SeminarRegistration::create([
                'registration_code' => $regCode,
                'seminar_id' => $seminar->id,
                'lead_id' => $lead->id,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'country' => $validated['country'],
                'city' => $validated['city'],
                'professional_category' => $validated['professional_category'],
                'seminar_topic' => $validated['seminar_topic'] ?? $seminar->topic,
                'attendance_type' => $validated['attendance_type'],
                'questions_comments' => $validated['questions_comments'] ?? null,
            ]);
        });

        $rendered = $comms->renderTemplate('seminar_confirmation', [
            'full_name' => $registration->full_name,
            'seminar_title' => $seminar->title,
            'seminar_date' => $seminar->seminar_date->format('d M Y'),
            'seminar_time' => $seminar->seminar_time,
            'mode' => $registration->attendance_type,
            'registration_code' => $registration->registration_code,
            'venue' => $seminar->venue,
        ]);

        $comms->sendEmail(
            $registration->email,
            $rendered['subject'],
            $rendered['email_body'],
            $registration->full_name,
            'seminar_confirmation',
            "seminar-email-{$registration->id}",
            $registration
        );
        $comms->sendWhatsApp(
            $registration->whatsapp_number,
            $rendered['whatsapp_body'],
            $registration->full_name,
            $rendered['whatsapp_template'],
            "seminar-wa-{$registration->id}",
            $registration
        );

        AuditLogger::log('seminar_registered', SeminarRegistration::class, $registration->id, "Registered {$registration->registration_code} for {$seminar->title}");

        return back()->with('status', "Registration confirmed! Your Registration ID is {$registration->registration_code}.");
    }

    public function submitFeedback(Request $request, SeminarRegistration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'feedback_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback_response' => ['required', 'string', 'max:2000'],
        ]);

        $registration->update($validated);

        return back()->with('status', 'Thank you for submitting your seminar feedback.');
    }
}
