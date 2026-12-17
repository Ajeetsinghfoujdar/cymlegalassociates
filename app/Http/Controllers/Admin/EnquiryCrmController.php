<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advocate;
use App\Models\Client;
use App\Models\Enquiry;
use App\Models\Lead;
use App\Models\LegalCase;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EnquiryCrmController extends Controller
{
    public function enquiries(Request $request): View
    {
        abort_unless($request->user()->hasPermission('enquiries.manage'), 403);

        $enquiries = Enquiry::with(['assignedUser', 'client'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->input('q') . '%';
                $q->where(fn ($sub) => $sub->where('enquiry_code', 'like', $s)
                    ->orWhere('full_name', 'like', $s)
                    ->orWhere('email', 'like', $s)
                    ->orWhere('service_required', 'like', $s));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->input('priority')))
            ->when($request->input('open_state') === 'unopened', fn ($q) => $q->unopened())
            ->when($request->input('open_state') === 'opened', fn ($q) => $q->opened())
            ->orderBy($request->input('sort', 'created_at'), $request->input('dir', 'desc') === 'asc' ? 'asc' : 'desc')
            ->paginate(15)
            ->withQueryString();

        $staffUsers = User::whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['client', 'registered_lawyer']))->get();
        $unopenedCount = Enquiry::unopenedCount();
        $totalEnquiriesCount = Enquiry::count();

        return view('admin.enquiries', compact('enquiries', 'staffUsers', 'unopenedCount', 'totalEnquiriesCount'));
    }

    public function openEnquiry(Request $request, Enquiry $enquiry): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->hasPermission('enquiries.manage'), 403);

        $enquiry->markOpened();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'enquiry_id' => $enquiry->id,
                'unopened_count' => Enquiry::unopenedCount(),
                'opened_at' => $enquiry->opened_at?->toIso8601String(),
            ]);
        }

        return back()->with('status', "Enquiry {$enquiry->enquiry_code} marked as opened.");
    }

    public function updateEnquiry(Request $request, Enquiry $enquiry): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('enquiries.manage'), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:new,in_review,contacted,qualified,converted,closed'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        if ($validated['status'] !== 'new' && Enquiry::hasOpenedColumn() && ! $enquiry->opened_at) {
            $validated['opened_at'] = now();
        }

        $enquiry->update($validated);
        AuditLogger::log('enquiry_updated', Enquiry::class, $enquiry->id, "Enquiry {$enquiry->enquiry_code} updated.");

        return back()->with('status', "Enquiry {$enquiry->enquiry_code} updated.");
    }

    public function convertEnquiry(Request $request, Enquiry $enquiry): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('enquiries.manage') && $request->user()->hasPermission('clients.manage'), 403);

        if ($enquiry->client_id) {
            return back()->with('status', 'Enquiry is already converted to a Client.');
        }

        $case = DB::transaction(function () use ($enquiry) {
            $user = User::firstOrCreate(
                ['email' => $enquiry->email],
                [
                    'name' => $enquiry->full_name,
                    'phone' => $enquiry->alternative_contact_number,
                    'whatsapp_number' => $enquiry->whatsapp_number,
                    'preferred_language' => $enquiry->preferred_language,
                    'password' => Hash::make(Str::random(12)),
                    'email_verified_at' => now(),
                ]
            );
            $clientRoleId = Role::where('slug', 'client')->value('id');
            if ($clientRoleId) {
                $user->roles()->syncWithoutDetaching([$clientRoleId]);
            }

            $client = Client::firstOrCreate(
                ['email' => $enquiry->email],
                [
                    'user_id' => $user->id,
                    'client_code' => 'CYM-CL-' . date('Y') . '-' . str_pad((string) (Client::max('id') + 1), 4, '0', STR_PAD_LEFT),
                    'full_name' => $enquiry->full_name,
                    'whatsapp_number' => $enquiry->whatsapp_number,
                    'alternative_contact_number' => $enquiry->alternative_contact_number,
                    'country' => $enquiry->country,
                    'state' => $enquiry->state,
                    'city' => $enquiry->city,
                    'address' => $enquiry->complete_address,
                    'category' => str_contains($enquiry->service_required, 'NRI') ? 'NRI' : 'General',
                    'preferred_language' => $enquiry->preferred_language,
                    'privacy_consent' => $enquiry->privacy_consent,
                    'marketing_consent' => $enquiry->marketing_consent,
                    'whatsapp_consent' => $enquiry->privacy_consent,
                ]
            );

            $advocateId = Advocate::where('status', 'approved')->value('id');
            $case = LegalCase::create([
                'case_id' => 'CYM-CASE-' . date('Y') . '-' . str_pad((string) (LegalCase::max('id') + 1), 4, '0', STR_PAD_LEFT),
                'client_id' => $client->id,
                'enquiry_id' => $enquiry->id,
                'assigned_advocate_id' => $advocateId,
                'title' => $enquiry->service_required . ' - ' . $enquiry->full_name,
                'case_category' => $enquiry->service_required,
                'state' => $enquiry->state,
                'city' => $enquiry->city,
                'case_registration_date' => now()->toDateString(),
                'current_status' => 'open',
                'case_summary' => $enquiry->description,
            ]);

            $convertPayload = [
                'client_id' => $client->id,
                'status' => 'converted',
                'converted_at' => now(),
            ];
            if (Enquiry::hasOpenedColumn() && ! $enquiry->opened_at) {
                $convertPayload['opened_at'] = now();
            }
            $enquiry->update($convertPayload);

            Lead::where('enquiry_id', $enquiry->id)->update(['stage' => 'converted']);

            return $case;
        });

        AuditLogger::log('enquiry_converted', LegalCase::class, $case->id, "Enquiry {$enquiry->enquiry_code} converted to Case {$case->case_id}.");

        return redirect()->route('admin.cases.show', $case)->with('status', "Enquiry converted into Client and Case {$case->case_id}.");
    }

    public function leads(Request $request): View
    {
        abort_unless($request->user()->hasPermission('leads.manage'), 403);

        $leads = Lead::with(['enquiry', 'assignedUser'])
            ->when($request->filled('q'), fn ($q) => $q->where('full_name', 'like', '%' . $request->input('q') . '%')
                ->orWhere('email', 'like', '%' . $request->input('q') . '%')
                ->orWhere('lead_code', 'like', '%' . $request->input('q') . '%'))
            ->when($request->filled('stage'), fn ($q) => $q->where('stage', $request->input('stage')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.leads', compact('leads'));
    }

    public function updateLead(Request $request, Lead $lead): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('leads.manage'), 403);

        $validated = $request->validate([
            'stage' => ['required', 'in:new,contacted,qualified,proposal_sent,converted,lost'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $lead->update(array_merge($validated, ['last_contacted_at' => now()]));

        return back()->with('status', "Lead {$lead->lead_code} updated.");
    }
}
