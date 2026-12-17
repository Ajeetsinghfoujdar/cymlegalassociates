<?php

namespace App\Http\Controllers;

use App\Models\ConsentRecord;
use App\Models\Enquiry;
use App\Models\Lead;
use App\Models\ServiceCategory;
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

class EnquiryController extends Controller
{
    public function create(Request $request): View
    {
        $slug = $request->routeIs('contact') ? 'contact-us' : 'online-legal-consultation';
        $page = WebsitePage::where('slug', $slug)->first()
            ?? WebsitePage::where('slug', 'online-legal-consultation')->first();

        $categoryNames = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->pluck('name')
            ->all();
        $services = array_values(array_unique(array_merge($categoryNames, config('cyd.enquiry_services', []))));

        return view('public.enquiry-create', [
            'page' => $page,
            'services' => $services,
        ]);
    }

    public function store(Request $request, CommunicationService $comms): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'alternative_contact_number' => ['nullable', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'complete_address' => ['nullable', 'string', 'max:1000'],
            'service_required' => ['required', 'string', 'max:150'],
            'enquiry_category' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'preferred_contact_method' => ['required', 'in:WhatsApp,Email,Phone'],
            'preferred_language' => ['nullable', 'in:en'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            'privacy_consent' => ['accepted'],
            'marketing_consent' => ['nullable', 'boolean'],
            'source_page' => ['nullable', 'string', 'max:255'],
        ]);

        $enquiry = DB::transaction(function () use ($request, $validated) {
            $code = 'CYM-ENQ-' . date('Y') . '-' . str_pad((string) (Enquiry::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $docPath = $request->hasFile('document')
                ? $request->file('document')->store('enquiries/documents', 'private')
                : null;

            $enquiry = Enquiry::create([
                'enquiry_code' => $code,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'alternative_contact_number' => $validated['alternative_contact_number'] ?? null,
                'country' => $validated['country'],
                'state' => $validated['state'],
                'city' => $validated['city'],
                'complete_address' => $validated['complete_address'] ?? null,
                'service_required' => $validated['service_required'],
                'enquiry_category' => $validated['enquiry_category'],
                'description' => $validated['description'],
                'preferred_contact_method' => $validated['preferred_contact_method'],
                'preferred_language' => 'en',
                'document_path' => $docPath,
                'privacy_consent' => true,
                'marketing_consent' => $request->boolean('marketing_consent'),
                'status' => 'new',
                'source_page' => $validated['source_page'] ?? url()->previous(),
            ]);

            Lead::create([
                'enquiry_id' => $enquiry->id,
                'lead_code' => 'CYM-LD-' . date('Y') . '-' . str_pad((string) (Lead::max('id') + 1), 4, '0', STR_PAD_LEFT),
                'full_name' => $enquiry->full_name,
                'email' => $enquiry->email,
                'phone' => $enquiry->alternative_contact_number,
                'whatsapp_number' => $enquiry->whatsapp_number,
                'country' => $enquiry->country,
                'state' => $enquiry->state,
                'city' => $enquiry->city,
                'service_interest' => $enquiry->service_required,
                'source' => 'website_enquiry',
                'stage' => 'new',
            ]);

            ConsentRecord::create([
                'email' => $enquiry->email,
                'whatsapp_number' => $enquiry->whatsapp_number,
                'consent_type' => 'privacy_policy',
                'granted' => true,
                'source' => 'enquiry_form',
                'ip_address' => $request->ip(),
                'granted_at' => now(),
            ]);

            if ($enquiry->marketing_consent) {
                ConsentRecord::create([
                    'email' => $enquiry->email,
                    'whatsapp_number' => $enquiry->whatsapp_number,
                    'consent_type' => 'marketing_email',
                    'granted' => true,
                    'source' => 'enquiry_form',
                    'ip_address' => $request->ip(),
                    'granted_at' => now(),
                ]);
            }

            return $enquiry;
        });

        // Notify administrators
        $admins = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['super_admin', 'administrator', 'crm_manager']))->get();
        Notification::send($admins, new SystemAlertNotification(
            'New Legal Enquiry',
            "{$enquiry->enquiry_code}: {$enquiry->full_name} ({$enquiry->service_required})",
            route('admin.enquiries.index')
        ));

        // Send Email & WhatsApp acknowledgements to client
        $rendered = $comms->renderTemplate('enquiry_acknowledgement', [
            'full_name' => $enquiry->full_name,
            'enquiry_code' => $enquiry->enquiry_code,
            'service_required' => $enquiry->service_required,
            'enquiry_category' => $enquiry->enquiry_category,
            'preferred_contact_method' => $enquiry->preferred_contact_method,
        ]);

        $comms->sendEmail(
            $enquiry->email,
            $rendered['subject'],
            $rendered['email_body'],
            $enquiry->full_name,
            'enquiry_acknowledgement',
            "enquiry-email-{$enquiry->id}",
            $enquiry
        );

        // Also send full notification Email to Admin
        $adminEmail = SiteSetting::firmEmail();
        $waClientDigits = preg_replace('/[^0-9]/', '', (string) $enquiry->whatsapp_number);
        $adminBody = "New Enquiry Submitted on CYM Legal Associates\n\n"
            . "Enquiry ID: {$enquiry->enquiry_code}\n"
            . "Client Name: {$enquiry->full_name}\n"
            . "Client Email: {$enquiry->email}\n"
            . "WhatsApp / Phone: {$enquiry->whatsapp_number}\n"
            . "Location: {$enquiry->city}, {$enquiry->state} ({$enquiry->country})\n"
            . "Parent Service / Area: {$enquiry->service_required}\n"
            . "Sub Category / Subject: {$enquiry->enquiry_category}\n"
            . "Preferred Contact: {$enquiry->preferred_contact_method}\n\n"
            . "Client Message:\n{$enquiry->description}\n\n"
            . ($waClientDigits ? "Direct Client WhatsApp: https://wa.me/{$waClientDigits}\n" : '')
            . 'Manage in CRM: ' . route('admin.enquiries.index');

        $comms->sendEmail(
            $adminEmail,
            "New Legal Enquiry ({$enquiry->enquiry_code}) - {$enquiry->service_required}",
            $adminBody,
            'CYM Legal Associates Admin',
            'admin_enquiry_alert',
            "enquiry-admin-email-{$enquiry->id}",
            $enquiry
        );

        $comms->sendWhatsApp(
            $enquiry->whatsapp_number,
            $rendered['whatsapp_body'],
            $enquiry->full_name,
            $rendered['whatsapp_template'],
            "enquiry-wa-{$enquiry->id}",
            $enquiry
        );

        AuditLogger::log('enquiry_created', Enquiry::class, $enquiry->id, "Enquiry {$enquiry->enquiry_code} saved in CRM.");

        return back()->with('status', "Thank you! Your Enquiry ID is {$enquiry->enquiry_code}. Confirmation has been sent to your email and WhatsApp.");
    }
}
