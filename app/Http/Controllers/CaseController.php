<?php

namespace App\Http\Controllers;

use App\Models\CaseDocument;
use App\Models\CaseUpdate;
use App\Models\LegalCase;
use App\Notifications\SystemAlertNotification;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CaseController extends Controller
{
    public function addDailyUpdate(Request $request, LegalCase $case, CommunicationService $comms): RedirectResponse
    {
        $user = $request->user();
        $this->authorizeCaseMutation($user, $case);

        $validated = $request->validate([
            'new_status' => ['required', 'string', 'max:80'],
            'work_completed' => ['required', 'string', 'max:4000'],
            'next_action' => ['nullable', 'string', 'max:2000'],
            'next_hearing_date' => ['nullable', 'date'],
            'is_client_visible' => ['nullable', 'boolean'],
            'internal_notes' => ['nullable', 'string', 'max:4000'],
            'supporting_documents' => ['nullable', 'array'],
            'supporting_documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
        ]);

        $update = DB::transaction(function () use ($request, $case, $user, $validated) {
            $docs = [];
            if ($request->hasFile('supporting_documents')) {
                foreach ($request->file('supporting_documents') as $file) {
                    $path = $file->store("cases/{$case->id}/updates", 'private');
                    $docs[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                    ];

                    CaseDocument::create([
                        'case_id' => $case->id,
                        'uploaded_by' => $user->id,
                        'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                        'document_category' => 'case_update_attachment',
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'mime_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'is_client_visible' => $request->boolean('is_client_visible'),
                    ]);
                }
            }

            $prevStatus = $case->current_status;
            $update = CaseUpdate::create([
                'case_id' => $case->id,
                'updated_by' => $user->id,
                'update_datetime' => now(),
                'previous_status' => $prevStatus,
                'new_status' => $validated['new_status'],
                'work_completed' => $validated['work_completed'],
                'next_action' => $validated['next_action'] ?? null,
                'next_hearing_date' => $validated['next_hearing_date'] ?? $case->next_hearing_date,
                'supporting_documents' => $docs,
                'is_client_visible' => $request->boolean('is_client_visible'),
                // Privileged/internal notes strictly separated from client visibility
                'internal_notes' => $user->hasPermission('case_updates.internal_notes')
                    ? ($validated['internal_notes'] ?? null)
                    : null,
            ]);

            $case->update([
                'current_status' => $validated['new_status'],
                'next_hearing_date' => $validated['next_hearing_date'] ?? $case->next_hearing_date,
            ]);

            return $update;
        });

        if ($update->is_client_visible && $case->client) {
            $client = $case->client;
            $rendered = $comms->renderTemplate('case_daily_update', [
                'client_name' => $client->full_name,
                'case_id' => $case->case_id,
                'title' => $case->title,
                'previous_status' => $update->previous_status,
                'new_status' => $update->new_status,
                'work_completed' => $update->work_completed,
                'next_action' => $update->next_action ?? 'As scheduled',
                'next_hearing_date' => $update->next_hearing_date?->format('d M Y') ?? 'TBD',
            ]);

            $emailLog = $comms->sendEmail(
                $client->email,
                $rendered['subject'],
                $rendered['email_body'],
                $client->full_name,
                'case_daily_update',
                "case-update-email-{$update->id}",
                $update
            );

            $waStatus = 'not_consented';
            if ($client->whatsapp_consent && ! $client->is_unsubscribed) {
                $waLog = $comms->sendWhatsApp(
                    $client->whatsapp_number,
                    $rendered['whatsapp_body'],
                    $client->full_name,
                    $rendered['whatsapp_template'],
                    "case-update-wa-{$update->id}",
                    $update
                );
                $waStatus = $waLog->status;
            }

            $update->update([
                'email_delivery_status' => $emailLog->status,
                'whatsapp_delivery_status' => $waStatus,
            ]);

            if ($client->user) {
                $client->user->notify(new SystemAlertNotification(
                    "Case Update: {$case->case_id}",
                    "Status updated to {$update->new_status}: {$update->work_completed}",
                    route('client.cases.show', $case)
                ));
            }
        }

        AuditLogger::log('case_update_published', CaseUpdate::class, $update->id, "Daily update added to case {$case->case_id}");

        return back()->with('status', 'Daily case update recorded chronologically.');
    }

    public function uploadDocument(Request $request, LegalCase $case): RedirectResponse
    {
        $user = $request->user();
        $isClientOwner = $user->client && $case->client_id === $user->client->id;
        if (! $isClientOwner) {
            $this->authorizeCaseMutation($user, $case);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_category' => ['nullable', 'string', 'max:100'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,txt', 'max:10240'],
            'is_client_visible' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('document');
        $path = $file->store("cases/{$case->id}/documents", 'private');

        $doc = CaseDocument::create([
            'case_id' => $case->id,
            'uploaded_by' => $user->id,
            'title' => $validated['title'],
            'document_category' => $validated['document_category'] ?? ($isClientOwner ? 'client_submission' : 'case_document'),
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'is_client_visible' => $isClientOwner ? true : $request->boolean('is_client_visible'),
            'is_client_requested' => $isClientOwner,
        ]);

        AuditLogger::log('case_document_uploaded', CaseDocument::class, $doc->id, "Private document uploaded for {$case->case_id}");

        return back()->with('status', 'Document securely stored in private storage.');
    }

    public function downloadDocument(Request $request, CaseDocument $document): StreamedResponse
    {
        $user = $request->user();
        $case = $document->legalCase;

        $allowed = false;
        if ($user->hasPermission('cases.manage') || $user->hasPermission('documents.view_private')) {
            if ($user->hasPermission('cases.manage')) {
                $allowed = true;
            } elseif ($user->advocate && $this->isAdvocateAssigned($user->advocate->id, $case)) {
                $allowed = true;
            }
        }
        if ($user->client && $case->client_id === $user->client->id && $document->is_client_visible) {
            $allowed = true;
        }

        abort_unless($allowed, 403, 'You are not authorized to download this document.');
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        AuditLogger::log('case_document_downloaded', CaseDocument::class, $document->id, "Downloaded {$document->original_name}");

        return Storage::disk('private')->download($document->file_path, $document->original_name);
    }

    private function authorizeCaseMutation($user, LegalCase $case): void
    {
        if ($user->hasPermission('cases.manage')) {
            return;
        }
        if ($user->advocate && $this->isAdvocateAssigned($user->advocate->id, $case) && $user->hasPermission('case_updates.publish')) {
            return;
        }
        abort(403, 'Not authorized to modify this case.');
    }

    private function isAdvocateAssigned(int $advocateId, LegalCase $case): bool
    {
        if ($case->assigned_advocate_id === $advocateId) {
            return true;
        }

        return $case->assignments()
            ->where('advocate_id', $advocateId)
            ->where('is_active', true)
            ->exists();
    }
}
