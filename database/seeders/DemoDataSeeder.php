<?php

namespace Database\Seeders;

use App\Models\Advocate;
use App\Models\Appointment;
use App\Models\Blog;
use App\Models\Campaign;
use App\Models\CaseAssignment;
use App\Models\CaseUpdate;
use App\Models\Client;
use App\Models\ConsentRecord;
use App\Models\Enquiry;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LegalCase;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Seminar;
use App\Models\Task;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@cymlegalassociates.com'],
            [
                'name' => 'CYM Super Admin',
                'phone' => '+91 98000 00001',
                'whatsapp_number' => '+919800000001',
                'preferred_language' => 'en',
                'password' => Hash::make('Admin@12345'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->roles()->sync([Role::where('slug', 'super_admin')->value('id')]);

        $advocateUser = User::firstOrCreate(
            ['email' => 'advocate@cymlegalassociates.com'],
            [
                'name' => 'Adv. Chirag Desai',
                'phone' => '+91 98000 00002',
                'whatsapp_number' => '+919800000002',
                'preferred_language' => 'en',
                'password' => Hash::make('Lawyer@12345'),
                'email_verified_at' => now(),
            ]
        );
        $advocateUser->roles()->sync([
            Role::where('slug', 'senior_advocate')->value('id'),
            Role::where('slug', 'registered_lawyer')->value('id'),
        ]);

        $advocate = Advocate::firstOrCreate(
            ['email' => 'advocate@cymlegalassociates.com'],
            [
                'user_id' => $advocateUser->id,
                'registration_number' => 'CYM-ADV-2026-0001',
                'full_name' => 'Adv. Chirag Desai',
                'designation' => 'Managing Partner & Senior Advocate',
                'whatsapp_number' => '+919800000002',
                'educational_qualification' => 'B.Com, LL.B., LL.M.',
                'law_degree' => 'LLM',
                'university_name' => 'Gujarat University',
                'graduation_year' => 2011,
                'bar_council_enrollment_number' => 'G/1425/2011',
                'state_bar_council' => 'Bar Council of Gujarat',
                'state' => 'Gujarat',
                'city' => 'Ahmedabad',
                'professional_address' => 'Navrangpura Legal Chambers, Ahmedabad, Gujarat',
                'years_of_experience' => 15,
                'primary_practice_area' => 'NRI Legal Assistance',
                'secondary_practice_areas' => ['Property Law', 'Immigration Law', 'Civil Law'],
                'languages_known' => 'English, Hindi',
                'previous_experience' => 'High Court of Gujarat litigation, NRI property & documentation advisory, European immigration coordination.',
                'professional_profile' => 'Senior advocate leading cross-border property, family, and immigration documentation coordination.',
                'collaboration_types' => ['Legal Case Handling', 'Court Representation', 'NRI Legal Assistance', 'Online Legal Consultation'],
                'status' => 'approved',
                'is_featured_on_website' => true,
                'is_public_in_directory' => true,
                'verified_by' => $superAdmin->id,
                'verified_at' => now(),
            ]
        );

        Advocate::firstOrCreate(
            ['email' => 'meera.patel@cymlegalassociates.com'],
            [
                'registration_number' => 'CYM-ADV-2026-0002',
                'full_name' => 'Adv. Meera Patel',
                'designation' => 'Senior Immigration & Family Law Consultant',
                'whatsapp_number' => '+919800000003',
                'educational_qualification' => 'B.A., LL.B., Diploma in International Migration Law',
                'law_degree' => 'LLB',
                'university_name' => 'Maharaja Sayajirao University of Baroda',
                'graduation_year' => 2014,
                'bar_council_enrollment_number' => 'G/2198/2014',
                'state_bar_council' => 'Bar Council of Gujarat',
                'state' => 'Gujarat',
                'city' => 'Vadodara',
                'professional_address' => 'Alkapuri Legal Suite, Vadodara, Gujarat',
                'years_of_experience' => 12,
                'primary_practice_area' => 'Immigration Law',
                'secondary_practice_areas' => ['Family Law', 'Documentation & Notary Coordination'],
                'languages_known' => 'English, Hindi',
                'professional_profile' => 'Advises families and professionals on Portugal, UK, USA, Canada, and Australia documentation.',
                'collaboration_types' => ['Immigration Documentation', 'Client Consultation', 'Documentation'],
                'status' => 'approved',
                'is_featured_on_website' => true,
                'is_public_in_directory' => true,
                'verified_by' => $superAdmin->id,
                'verified_at' => now(),
            ]
        );

        $clientUser = User::firstOrCreate(
            ['email' => 'client@cymlegalassociates.com'],
            [
                'name' => 'Rajeshbhai Shah',
                'phone' => '+91 98000 00004',
                'whatsapp_number' => '+919800000004',
                'preferred_language' => 'en',
                'password' => Hash::make('Client@12345'),
                'email_verified_at' => now(),
            ]
        );
        $clientUser->roles()->sync([Role::where('slug', 'client')->value('id')]);

        $client = Client::firstOrCreate(
            ['client_code' => 'CYM-CL-2026-0001'],
            [
                'user_id' => $clientUser->id,
                'full_name' => 'Rajeshbhai Shah',
                'email' => 'client@cymlegalassociates.com',
                'whatsapp_number' => '+919800000004',
                'country' => 'Portugal',
                'state' => 'Lisbon',
                'city' => 'Lisbon',
                'address' => 'Av. da Liberdade, Lisbon (Origin: Surat, Gujarat)',
                'category' => 'NRI',
                'preferred_language' => 'en',
                'privacy_consent' => true,
                'marketing_consent' => true,
                'whatsapp_consent' => true,
            ]
        );

        ConsentRecord::firstOrCreate(
            ['client_id' => $client->id, 'consent_type' => 'marketing_email'],
            [
                'email' => $client->email,
                'whatsapp_number' => $client->whatsapp_number,
                'granted' => true,
                'source' => 'seed',
                'granted_at' => now(),
            ]
        );

        $enquiry = Enquiry::firstOrCreate(
            ['enquiry_code' => 'CYM-ENQ-2026-0001'],
            [
                'client_id' => $client->id,
                'assigned_to' => $advocateUser->id,
                'full_name' => 'Rajeshbhai Shah',
                'email' => 'client@cymlegalassociates.com',
                'whatsapp_number' => '+919800000004',
                'country' => 'Portugal',
                'state' => 'Gujarat',
                'city' => 'Surat',
                'service_required' => 'NRI Legal Assistance',
                'enquiry_category' => 'Property & Documentation',
                'description' => 'Need ancestral agricultural land title verification, revenue mutation check, and apostille Power of Attorney coordination from Portugal.',
                'preferred_contact_method' => 'WhatsApp',
                'preferred_language' => 'en',
                'privacy_consent' => true,
                'marketing_consent' => true,
                'status' => 'converted',
                'priority' => 'high',
                'ai_category' => 'NRI Property & Documentation',
                'ai_department' => 'NRI Legal & Revenue Department',
                'ai_priority' => 'high',
                'converted_at' => now(),
            ]
        );

        Lead::firstOrCreate(
            ['lead_code' => 'CYM-LD-2026-0001'],
            [
                'enquiry_id' => $enquiry->id,
                'assigned_to' => $advocateUser->id,
                'full_name' => 'Rajeshbhai Shah',
                'email' => 'client@cymlegalassociates.com',
                'whatsapp_number' => '+919800000004',
                'country' => 'Portugal',
                'state' => 'Gujarat',
                'city' => 'Surat',
                'service_interest' => 'NRI Legal Assistance',
                'source' => 'website',
                'stage' => 'converted',
                'priority' => 'high',
            ]
        );

        $case = LegalCase::firstOrCreate(
            ['case_id' => 'CYM-CASE-2026-0001'],
            [
                'client_id' => $client->id,
                'enquiry_id' => $enquiry->id,
                'assigned_advocate_id' => $advocate->id,
                'case_number' => 'REV/SRT/2026/114',
                'title' => 'NRI Ancestral Property Title & Revenue Mutation',
                'case_category' => 'Property & Revenue Matters',
                'court_authority' => 'Mamlatdar & Revenue Authority, Surat',
                'state' => 'Gujarat',
                'city' => 'Surat',
                'case_registration_date' => now()->subDays(10)->toDateString(),
                'current_status' => 'hearing_scheduled',
                'next_hearing_date' => now()->addDays(12)->toDateString(),
                'important_deadlines' => 'Submit apostilled POA and 7/12 extract prior to next hearing.',
                'internal_notes' => 'CONFIDENTIAL: Verify original sale deed index-II copy before submitting to Mamlatdar office.',
                'case_summary' => 'Verification of 7/12 extracts, Index-II records, and NRI POA attestation.',
            ]
        );

        CaseAssignment::firstOrCreate(
            ['case_id' => $case->id, 'advocate_id' => $advocate->id],
            [
                'user_id' => $advocateUser->id,
                'assignment_role' => 'lead_advocate',
                'is_active' => true,
                'assigned_at' => now()->subDays(10),
            ]
        );

        if ($case->updates()->count() === 0) {
            CaseUpdate::create([
                'case_id' => $case->id,
                'updated_by' => $advocateUser->id,
                'update_datetime' => now()->subDays(5),
                'previous_status' => 'open',
                'new_status' => 'active',
                'work_completed' => 'Collected certified 7/12 and 8A revenue extracts from Taluka office and initiated title chain verification.',
                'next_action' => 'Prepare draft Power of Attorney for Portugal apostille.',
                'next_hearing_date' => now()->addDays(12)->toDateString(),
                'is_client_visible' => true,
                'email_delivery_status' => 'sent',
                'whatsapp_delivery_status' => 'simulated',
            ]);
        }

        Appointment::firstOrCreate(
            ['appointment_code' => 'CYM-APT-2026-0001'],
            [
                'client_id' => $client->id,
                'advocate_id' => $advocate->id,
                'case_id' => $case->id,
                'created_by' => $superAdmin->id,
                'title' => 'POA & Revenue Document Review Call',
                'appointment_type' => 'Online Video Consultation',
                'scheduled_at' => now()->addDays(3)->setTime(16, 0),
                'duration_minutes' => 45,
                'meeting_link' => 'https://meet.cymlegalassociates.com/poa-review',
                'status' => 'scheduled',
            ]
        );

        Task::firstOrCreate(
            ['case_id' => $case->id, 'title' => 'Verify Index-II Certified Copy'],
            [
                'assigned_to' => $advocateUser->id,
                'created_by' => $superAdmin->id,
                'description' => 'Cross-check Sub-Registrar Index-II entry from 1998.',
                'priority' => 'high',
                'status' => 'in_progress',
                'due_date' => now()->addDays(5)->toDateString(),
            ]
        );

        $invoice = Invoice::firstOrCreate(
            ['invoice_number' => 'CYM-INV-2026-0001'],
            [
                'client_id' => $client->id,
                'case_id' => $case->id,
                'created_by' => $superAdmin->id,
                'title' => 'NRI Title Verification & Documentation Retainer',
                'subtotal' => 25000,
                'tax_amount' => 4500,
                'total_amount' => 29500,
                'currency' => 'INR',
                'issue_date' => now()->subDays(7)->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'status' => 'paid',
            ]
        );

        Payment::firstOrCreate(
            ['payment_reference' => 'CYM-PAY-2026-0001'],
            [
                'invoice_id' => $invoice->id,
                'client_id' => $client->id,
                'recorded_by' => $superAdmin->id,
                'amount' => 29500,
                'currency' => 'INR',
                'payment_method' => 'Bank Transfer',
                'transaction_id' => 'NEFT88441200',
                'payment_date' => now()->subDays(6)->toDateString(),
                'status' => 'completed',
            ]
        );

        Seminar::firstOrCreate(
            ['slug' => 'nri-property-and-portugal-immigration-seminar'],
            [
                'title' => 'NRI Property Protection & Portugal / European Immigration Legal Awareness',
                'topic' => 'NRI Legal Rights, POA Attestation & European Residency Documentation',
                'description' => 'An interactive legal awareness session covering ancestral property safeguards, revenue record checks, apostille documentation, and lawful European/Portugal immigration pathways.',
                'seminar_date' => now()->addDays(14)->toDateString(),
                'seminar_time' => '11:00 AM IST',
                'venue' => 'CYM Legal Auditorium, Ahmedabad & Live Online Zoom',
                'mode' => 'Hybrid',
                'speaker_name' => 'Adv. Chirag Desai & Adv. Meera Patel',
                'speaker_designation' => 'Senior Advocates & Immigration Documentation Leads',
                'speaker_experience' => '15+ Years Combined Legal Practice',
                'registration_fee' => 0,
                'max_participants' => 200,
                'registration_deadline' => now()->addDays(13)->toDateString(),
                'registration_status' => 'open',
                'schedule_type' => 'monthly_saturday',
                'monthly_saturday_ordinal' => 2,
                'created_by' => $superAdmin->id,
            ]
        );

        Campaign::firstOrCreate(
            ['campaign_code' => 'CYM-CMP-2026-0001'],
            [
                'name' => 'Weekly Legal Awareness - NRI Property & Documentation Checklist',
                'preset_key' => 'legal_awareness_campaign',
                'description' => 'Weekly awareness bulletin on verifying 7/12 extracts and safe Power of Attorney practices for NRI families.',
                'target_audience' => 'all_consented',
                'language' => 'en',
                'channels' => ['email', 'whatsapp', 'website'],
                'email_subject' => 'Weekly Legal Awareness: Protecting Ancestral Property for NRIs',
                'email_message' => 'Learn the essential checklist for land record verification, apostille Power of Attorney, and legal representation across India.',
                'whatsapp_message' => 'CYM Weekly Legal Awareness: Protect your family property with verified 7/12 & POA checks. Attend our upcoming Saturday seminar!',
                'status' => 'sent',
                'sent_at' => now()->subDays(2),
                'created_by' => $superAdmin->id,
                'approved_by' => $superAdmin->id,
                'approved_at' => now()->subDays(2),
                'total_recipients' => 1,
                'sent_count' => 1,
                'delivered_count' => 1,
            ]
        );

        Blog::firstOrCreate(
            ['slug' => 'nri-power-of-attorney-apostille-guide'],
            [
                'title' => 'Complete Guide to NRI Power of Attorney & Apostille Attestation',
                'title_gu' => null,
                'category' => 'Legal Updates',
                'excerpt' => 'Key documentation steps for Indians residing in Portugal, UK, USA, Canada, and Australia to manage legal and property matters in India.',
                'content' => "Managing property, banking, or court representation in India from abroad requires a properly drafted and attested Power of Attorney (POA). Depending on whether your country of residence is a Hague Apostille Convention member (such as Portugal, UK, USA, or Australia), the POA must be notarized, apostilled or embassy-attested, and adjudicated in India within the statutory timeframe.\n\nCYM Legal Associates coordinates drafting, verification, and local advocate representation across Indian states.",
                'content_gu' => null,
                'meta_title' => 'NRI Power of Attorney & Apostille Guide | CYM Legal Associates',
                'meta_description' => 'Step-by-step documentation guide for NRI Power of Attorney, Apostille, and property verification.',
                'is_published' => true,
                'author_id' => $advocateUser->id,
                'published_at' => now()->subDays(3),
            ]
        );

        Testimonial::firstOrCreate(
            ['client_name' => 'Rajeshbhai Shah', 'service_category' => 'NRI Legal Assistance'],
            [
                'client_location' => 'Lisbon, Portugal',
                'quote' => 'CYM Legal Associates provided transparent daily case updates and helped verify our family revenue records smoothly without repeated international travel.',
                'quote_gu' => null,
                'rating' => 5,
                'client_consent_given' => true,
                'is_case_study' => true,
                'is_published' => true,
            ]
        );
    }
}
