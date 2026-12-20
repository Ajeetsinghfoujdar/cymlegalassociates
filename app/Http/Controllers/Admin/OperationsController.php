<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advocate;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\ConsentRecord;
use App\Models\LegalCase;
use App\Models\Role;
use App\Models\Task;
use App\Services\AuditLogger;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function clients(Request $request): View
    {
        abort_unless($request->user()->hasPermission('clients.manage'), 403);

        $scope = $request->input('scope', 'converted');
        if (! in_array($scope, ['pending', 'converted', 'all'], true)) {
            $scope = 'converted';
        }

        $clients = Client::withCount('cases')
            ->with(['enquiries' => fn ($q) => $q->latest('id'), 'user'])
            ->when($scope === 'pending', fn ($q) => $q->pendingApproval())
            ->when($scope === 'converted', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereHas('enquiries', fn ($e) => $e->where('status', 'converted')->orWhereNotNull('converted_at'))
                        ->orWhereHas('cases');

                    if (Client::hasApprovalColumn()) {
                        $sub->orWhere(function ($approvedSub) {
                            $approvedSub->where('approval_status', 'approved')->whereNotNull('approved_at');
                        });
                    }
                });
            })
            ->when($request->filled('q'), fn ($q) => $q->where(function ($sub) use ($request) {
                $s = '%' . $request->input('q') . '%';
                $sub->where('full_name', 'like', $s)
                    ->orWhere('email', 'like', $s)
                    ->orWhere('client_code', 'like', $s);
            }))
            ->when($scope === 'all' && Client::hasApprovalColumn(), fn ($q) => $q->orderByRaw("CASE WHEN approval_status = 'pending' THEN 0 ELSE 1 END"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingApprovalCount = Client::pendingApprovalCount();
        $convertedCount = Client::where(function ($q) {
            $q->whereHas('enquiries', fn ($e) => $e->where('status', 'converted')->orWhereNotNull('converted_at'))
                ->orWhereHas('cases');

            if (Client::hasApprovalColumn()) {
                $q->orWhere(function ($approvedSub) {
                    $approvedSub->where('approval_status', 'approved')->whereNotNull('approved_at');
                });
            }
        })->count();
        $totalClientsCount = Client::count();

        return view('admin.clients', compact(
            'clients',
            'scope',
            'pendingApprovalCount',
            'convertedCount',
            'totalClientsCount'
        ));
    }

    public function approveClient(Request $request, Client $client, CommunicationService $comms): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('clients.manage'), 403);

        $client->update([
            'approval_status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        if ($client->user) {
            $client->user->update(['is_active' => true]);
            $clientRoleId = Role::where('slug', 'client')->value('id');
            if ($clientRoleId) {
                $client->user->roles()->syncWithoutDetaching([$clientRoleId]);
            }
        }

        $rendered = $comms->renderTemplate('client_approved', [
            'full_name' => $client->full_name,
            'client_code' => $client->client_code,
        ]);

        $comms->sendEmail(
            $client->email,
            $rendered['subject'],
            $rendered['email_body'],
            $client->full_name,
            'client_approved',
            "client-approved-{$client->id}",
            $client
        );

        AuditLogger::log('client_approved', Client::class, $client->id, "Client {$client->client_code} approved by {$request->user()->email}.");

        return back()->with('status', "Client {$client->full_name} ({$client->client_code}) has been approved and can now log in.");
    }

    public function rejectClient(Request $request, Client $client, CommunicationService $comms): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('clients.manage'), 403);

        $client->update([
            'approval_status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => null,
        ]);

        if ($client->user) {
            $client->user->update(['is_active' => false]);
        }

        $comms->sendEmail(
            $client->email,
            "Client Registration Update ({$client->client_code}) - CYM Legal Associates",
            "Dear {$client->full_name},\n\nThank you for your interest in CYM Legal Associates. At this time, your Client Portal registration ({$client->client_code}) could not be approved automatically.\n\nPlease contact our desk for further assistance.\n\nRegards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
            $client->full_name,
            'client_rejected',
            "client-rejected-{$client->id}",
            $client
        );

        AuditLogger::log('client_rejected', Client::class, $client->id, "Client {$client->client_code} declined by {$request->user()->email}.");

        return back()->with('status', "Client {$client->full_name} ({$client->client_code}) has been declined and login remains blocked.");
    }

    public function storeClient(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('clients.manage'), 403);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'preferred_language' => ['nullable', 'in:en'],
        ]);

        $client = Client::create(array_merge($validated, [
            'client_code' => 'CYM-CL-' . date('Y') . '-' . str_pad((string) (Client::max('id') + 1), 4, '0', STR_PAD_LEFT),
            'preferred_language' => 'en',
            'privacy_consent' => true,
            'marketing_consent' => $request->boolean('marketing_consent'),
            'whatsapp_consent' => $request->boolean('whatsapp_consent', true),
        ]));

        AuditLogger::log('client_created', Client::class, $client->id, "Client {$client->client_code} created.");

        return back()->with('status', "Client {$client->client_code} created.");
    }

    public function deleteClientData(Request $request, Client $client): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('consent.manage'), 403);

        ConsentRecord::create([
            'client_id' => $client->id,
            'email' => $client->email,
            'consent_type' => 'data_erasure_request',
            'granted' => false,
            'source' => 'admin_gdpr_dpdp',
            'revoked_at' => now(),
        ]);

        $code = $client->client_code;
        $client->update([
            'full_name' => 'Anonymized Client (' . $code . ')',
            'email' => 'anonymized+' . $client->id . '@cymlegalassociates.com',
            'whatsapp_number' => 'REDACTED',
            'alternative_contact_number' => null,
            'address' => null,
            'marketing_consent' => false,
            'whatsapp_consent' => false,
            'is_unsubscribed' => true,
        ]);

        AuditLogger::log('client_data_anonymized', Client::class, $client->id, "GDPR/DPDP erasure applied to {$code}.");

        return back()->with('status', "Client {$code} personal data anonymized per data retention policy.");
    }

    public function destroyClient(Request $request, Client $client): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('clients.manage'), 403);

        $code = $client->client_code;
        $name = $client->full_name;
        $clientId = $client->id;

        DB::transaction(function () use ($request, $client) {
            $linkedUser = $client->user;

            $client->enquiries()->update(['client_id' => null]);
            $client->appointments()->update(['client_id' => null]);
            $client->consentRecords()->update(['client_id' => null]);
            $client->delete();

            if ($linkedUser && $linkedUser->id !== $request->user()->id && ! $linkedUser->isAdminStaff() && ! $linkedUser->advocate) {
                $linkedUser->roles()->detach();
                $linkedUser->delete();
            }
        });

        AuditLogger::log('client_deleted', Client::class, $clientId, "Client {$code} ({$name}) permanently deleted by {$request->user()->email}.");

        return back()->with('status', "Client {$name} ({$code}) has been permanently deleted.");
    }

    public function appointments(Request $request): View
    {
        abort_unless($request->user()->hasPermission('appointments.manage'), 403);

        $appointments = Appointment::with(['client', 'advocate', 'legalCase'])
            ->orderByDesc('scheduled_at')
            ->paginate(15);
        $clients = Client::orderBy('full_name')->get();
        $advocates = Advocate::where('status', 'approved')->orderBy('full_name')->get();
        $cases = LegalCase::latest()->limit(50)->get();

        return view('admin.appointments', compact('appointments', 'clients', 'advocates', 'cases'));
    }

    public function storeAppointment(Request $request, CommunicationService $comms): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('appointments.manage'), 403);

        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'advocate_id' => ['nullable', 'exists:advocates,id'],
            'case_id' => ['nullable', 'exists:cases,id'],
            'title' => ['required', 'string', 'max:255'],
            'appointment_type' => ['required', 'string', 'max:100'],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:240'],
            'meeting_link' => ['nullable', 'url', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment = Appointment::create(array_merge($validated, [
            'appointment_code' => 'CYM-APT-' . date('Y') . '-' . strtoupper(Str::random(5)),
            'created_by' => $request->user()->id,
            'status' => 'scheduled',
        ]));

        if ($request->boolean('send_reminder') && $appointment->client) {
            $rendered = $comms->renderTemplate('appointment_reminder', [
                'client_name' => $appointment->client->full_name,
                'appointment_code' => $appointment->appointment_code,
                'title' => $appointment->title,
                'scheduled_at' => $appointment->scheduled_at->format('d M Y, h:i A'),
            ]);
            $comms->sendEmail($appointment->client->email, $rendered['subject'], $rendered['email_body'], $appointment->client->full_name, 'appointment_reminder', "apt-email-{$appointment->id}", $appointment);
            if ($appointment->client->whatsapp_consent) {
                $comms->sendWhatsApp($appointment->client->whatsapp_number, $rendered['whatsapp_body'], $appointment->client->full_name, $rendered['whatsapp_template'], "apt-wa-{$appointment->id}", $appointment);
            }
            $appointment->update(['reminder_sent' => true]);
        }

        return back()->with('status', "Appointment {$appointment->appointment_code} scheduled.");
    }

    public function tasks(Request $request): View
    {
        abort_unless($request->user()->hasPermission('tasks.manage'), 403);

        $tasks = Task::with(['legalCase', 'assignedUser'])->latest()->paginate(15);
        $cases = LegalCase::latest()->limit(50)->get();
        $staff = \App\Models\User::where('is_active', true)->orderBy('name')->get();

        return view('admin.tasks', compact('tasks', 'cases', 'staff'));
    }

    public function storeTask(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('tasks.manage'), 403);

        $validated = $request->validate([
            'case_id' => ['nullable', 'exists:cases,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'due_date' => ['nullable', 'date'],
        ]);

        Task::create(array_merge($validated, [
            'created_by' => $request->user()->id,
            'status' => 'pending',
        ]));

        return back()->with('status', 'Task created.');
    }

    public function updateTaskStatus(Request $request, Task $task): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('tasks.manage'), 403);

        $validated = $request->validate(['status' => ['required', 'in:pending,in_progress,completed']]);
        $task->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        return back()->with('status', 'Task status updated.');
    }
}
