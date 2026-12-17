<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\LegalCase;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class ClientPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $client = $user->client;

        $cases = $client
            ? $client->cases()->with(['assignedAdvocate', 'clientVisibleUpdates'])->latest()->get()
            : collect();
        $appointments = $client ? $client->appointments()->with('advocate')->orderBy('scheduled_at')->get() : collect();
        $notifications = $user->notifications()->latest()->limit(10)->get();

        return view('portals.client.dashboard', compact('user', 'client', 'cases', 'appointments', 'notifications'));
    }

    public function showCase(Request $request, LegalCase $case): View
    {
        $client = $request->user()->client;
        abort_unless($client && $case->client_id === $client->id, 403);

        $case->load(['assignedAdvocate', 'clientVisibleUpdates.updater', 'documents' => fn ($q) => $q->where('is_client_visible', true)]);

        return view('portals.client.case-show', compact('case', 'client'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $client = $user->client;
        abort_unless($client, 403);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'alternative_contact_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'marketing_consent' => ['nullable', 'boolean'],
            'whatsapp_consent' => ['nullable', 'boolean'],
        ]);

        $client->update([
            'full_name' => $validated['full_name'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'alternative_contact_number' => $validated['alternative_contact_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'preferred_language' => 'en',
            'marketing_consent' => $request->boolean('marketing_consent'),
            'whatsapp_consent' => $request->boolean('whatsapp_consent'),
            'is_unsubscribed' => ! $request->boolean('marketing_consent'),
        ]);

        $user->update([
            'name' => $validated['full_name'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'preferred_language' => 'en',
        ]);

        return back()->with('status', 'Profile and communication preferences updated.');
    }

    public function submitQuery(Request $request): RedirectResponse
    {
        $user = $request->user();
        $client = $user->client;
        abort_unless($client, 403);

        $validated = $request->validate([
            'service_required' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
        ]);

        $enquiry = Enquiry::create([
            'enquiry_code' => 'CYM-ENQ-' . date('Y') . '-' . str_pad((string) (Enquiry::max('id') + 1), 4, '0', STR_PAD_LEFT),
            'client_id' => $client->id,
            'full_name' => $client->full_name,
            'email' => $client->email,
            'whatsapp_number' => $client->whatsapp_number,
            'country' => $client->country,
            'state' => $client->state ?? 'Gujarat',
            'city' => $client->city ?? 'Ahmedabad',
            'service_required' => $validated['service_required'],
            'enquiry_category' => 'Client Portal Additional Query',
            'description' => $validated['description'],
            'preferred_contact_method' => 'WhatsApp',
            'preferred_language' => $client->preferred_language,
            'privacy_consent' => true,
            'status' => 'new',
            'source_page' => 'client_portal',
        ]);

        $admins = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['super_admin', 'administrator', 'crm_manager']))->get();
        Notification::send($admins, new SystemAlertNotification(
            'Client Additional Query',
            "{$client->full_name} ({$enquiry->enquiry_code}) submitted a query: {$validated['service_required']}",
            route('admin.enquiries.index')
        ));

        AuditLogger::log('client_query_submitted', Enquiry::class, $enquiry->id, "Client {$client->client_code} submitted additional query.");

        return back()->with('status', "Your query ({$enquiry->enquiry_code}) has been sent to your assigned team.");
    }
}
