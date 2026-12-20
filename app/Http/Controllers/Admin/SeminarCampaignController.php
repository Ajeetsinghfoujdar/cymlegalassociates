<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Client;
use App\Models\MessageTemplate;
use App\Models\Seminar;
use App\Models\SeminarRegistration;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SeminarCampaignController extends Controller
{
    public function seminars(Request $request): View
    {
        abort_unless($request->user()->hasPermission('seminars.manage'), 403);
        $seminars = Seminar::withCount('registrations')->orderByDesc('seminar_date')->paginate(12);

        return view('admin.seminars', compact('seminars'));
    }

    public function storeSeminar(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('seminars.manage'), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'seminar_date' => ['required', 'date'],
            'seminar_time' => ['required', 'string', 'max:50'],
            'venue' => ['required', 'string', 'max:255'],
            'mode' => ['required', 'in:Online,Offline,Hybrid'],
            'speaker_name' => ['required', 'string', 'max:255'],
            'speaker_photo' => ['nullable', 'image', 'max:2048'],
            'speaker_designation' => ['nullable', 'string', 'max:255'],
            'speaker_experience' => ['nullable', 'string', 'max:255'],
            'registration_fee' => ['required', 'numeric', 'min:0'],
            'max_participants' => ['required', 'integer', 'min:1'],
            'registration_deadline' => ['nullable', 'date'],
            'poster' => ['nullable', 'image', 'max:4096'],
            'registration_status' => ['required', 'in:open,closed,completed,cancelled'],
            'schedule_type' => ['required', 'in:one_time,weekly,monthly_saturday'],
            'monthly_saturday_ordinal' => ['nullable', 'integer', 'min:1', 'max:4'],
            'weekday' => ['nullable', 'string', 'max:20'],
        ]);

        $speakerPhoto = $request->hasFile('speaker_photo')
            ? $request->file('speaker_photo')->store('seminars/speakers', 'public')
            : null;
        $posterPath = $request->hasFile('poster')
            ? $request->file('poster')->store('seminars/posters', 'public')
            : null;

        $seminar = Seminar::create([
            'slug' => Str::slug($validated['title']) . '-' . strtolower(Str::random(4)),
            'title' => $validated['title'],
            'topic' => $validated['topic'],
            'description' => $validated['description'],
            'seminar_date' => $validated['seminar_date'],
            'seminar_time' => $validated['seminar_time'],
            'venue' => $validated['venue'],
            'mode' => $validated['mode'],
            'speaker_name' => $validated['speaker_name'],
            'speaker_photo_path' => $speakerPhoto,
            'speaker_designation' => $validated['speaker_designation'] ?? null,
            'speaker_experience' => $validated['speaker_experience'] ?? null,
            'registration_fee' => $validated['registration_fee'],
            'max_participants' => $validated['max_participants'],
            'registration_deadline' => $validated['registration_deadline'] ?? null,
            'poster_path' => $posterPath,
            'registration_status' => $validated['registration_status'],
            'schedule_type' => $validated['schedule_type'],
            'monthly_saturday_ordinal' => $validated['monthly_saturday_ordinal'] ?? null,
            'weekday' => $validated['weekday'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        AuditLogger::log('seminar_created', Seminar::class, $seminar->id, "Seminar {$seminar->title} created.");

        return back()->with('status', "Seminar '{$seminar->title}' created.");
    }

    public function exportSeminarParticipants(Request $request, Seminar $seminar): StreamedResponse
    {
        abort_unless($request->user()->hasPermission('seminars.manage'), 403);

        return response()->streamDownload(function () use ($seminar) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Registration ID', 'Name', 'Email', 'WhatsApp', 'Country', 'City', 'Category', 'Attendance Type', 'Questions']);
            $seminar->registrations()->each(function (SeminarRegistration $r) use ($out) {
                fputcsv($out, [$r->registration_code, $r->full_name, $r->email, $r->whatsapp_number, $r->country, $r->city, $r->professional_category, $r->attendance_type, $r->questions_comments]);
            });
            fclose($out);
        }, "seminar-{$seminar->id}-participants.csv", ['Content-Type' => 'text/csv']);
    }

    public function sendSeminarReminders(Request $request, Seminar $seminar, CommunicationService $comms): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('seminars.manage'), 403);

        $count = 0;
        foreach ($seminar->registrations()->where('reminder_sent', false)->get() as $reg) {
            $comms->sendEmail(
                $reg->email,
                "Reminder: {$seminar->title} on {$seminar->seminar_date->format('d M Y')}",
                "Dear {$reg->full_name},\n\nThis is a reminder for your upcoming CYM Legal Associates legal awareness seminar.\n\nRegistration ID: {$reg->registration_code}\nSeminar Title: {$seminar->title}\nDate & Time: {$seminar->seminar_date->format('d M Y')} at {$seminar->seminar_time}\nVenue / Link: {$seminar->venue}\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                $reg->full_name,
                'seminar_reminder',
                "seminar-reminder-{$reg->id}",
                $reg
            );
            $comms->sendWhatsApp(
                $reg->whatsapp_number,
                "CYM Seminar Reminder: {$seminar->title} on {$seminar->seminar_date->format('d M Y')} at {$seminar->seminar_time}. Reg ID: {$reg->registration_code}",
                $reg->full_name,
                'cym_seminar_reminder',
                "seminar-wa-reminder-{$reg->id}",
                $reg
            );
            $reg->update(['reminder_sent' => true]);
            $count++;
        }

        return back()->with('status', "Event reminders dispatched to {$count} participants.");
    }

    public function updateTemplate(Request $request, MessageTemplate $template): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('templates.manage'), 403);

        $validated = $request->validate([
            'email_subject' => ['nullable', 'string', 'max:255'],
            'email_body' => ['nullable', 'string', 'max:5000'],
            'whatsapp_template_name' => ['nullable', 'string', 'max:150'],
            'whatsapp_body' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $template->update(array_merge($validated, ['is_active' => $request->boolean('is_active', true)]));
        AuditLogger::log('template_updated', MessageTemplate::class, $template->id, "Message template {$template->key} updated.");

        return back()->with('status', "Template '{$template->name}' updated.");
    }
}
