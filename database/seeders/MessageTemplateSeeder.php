<?php

namespace Database\Seeders;

use App\Models\MessageTemplate;
use Illuminate\Database\Seeder;

class MessageTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'key' => 'enquiry_acknowledgement',
                'name' => 'Enquiry Acknowledgement',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'CYM Legal Associates - Enquiry Received ({{enquiry_code}})',
                'email_body' => "Dear {{full_name}},\n\nThank you for contacting CYM Legal Associates regarding {{service_required}}. Your unique Enquiry ID is {{enquiry_code}}.\n\nOur authorized coordinator will review your enquiry and reach out via {{preferred_contact_method}}.\n\nRegards,\nCYM Legal Associates",
                'whatsapp_template_name' => 'cym_enquiry_ack',
                'whatsapp_body' => 'Hello {{full_name}}, thank you for contacting CYM Legal Associates. Your Enquiry ID is {{enquiry_code}} for {{service_required}}. Our team will contact you shortly.',
            ],
            [
                'key' => 'advocate_registration_ack',
                'name' => 'Advocate Registration Acknowledgement',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'CYM Legal Associates - Advocate Registration Received ({{registration_number}})',
                'email_body' => "Dear {{full_name}},\n\nYour registration with the CYM Lawyer Network has been received. Your Registration Number is {{registration_number}}.\n\nOur verification team will review your Bar Council credentials and documents shortly.\n\nRegards,\nCYM Legal Associates",
                'whatsapp_template_name' => 'cym_advocate_ack',
                'whatsapp_body' => 'Dear {{full_name}}, your CYM Advocate Registration ({{registration_number}}) has been received and is under verification.',
            ],
            [
                'key' => 'advocate_approved',
                'name' => 'Advocate Approval & Credentials',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'CYM Legal Associates - Advocate Profile Approved ({{registration_number}})',
                'email_body' => "Dear {{full_name}},\n\nCongratulations! Your CYM Legal Associates advocate registration ({{registration_number}}) has been approved.\n\nLawyer Portal Login: {{login_url}}\nEmail: {{email}}\nTemporary Password: {{temporary_password}}\n\nPlease change your password after signing in.",
                'whatsapp_template_name' => 'cym_advocate_approved',
                'whatsapp_body' => 'Congratulations {{full_name}}! Your CYM Advocate profile ({{registration_number}}) is approved. Check your email for Lawyer Portal login details.',
            ],
            [
                'key' => 'case_daily_update',
                'name' => 'Client-Visible Daily Case Update',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'Case Update for {{case_id}} - {{new_status}}',
                'email_body' => "Dear {{client_name}},\n\nA new update has been published for Case {{case_id}} ({{title}}):\nStatus: {{previous_status}} -> {{new_status}}\nWork Completed: {{work_completed}}\nNext Action: {{next_action}}\nNext Hearing Date: {{next_hearing_date}}\n\nLog in to the Client Portal to view full history and permitted documents.",
                'whatsapp_template_name' => 'cym_case_update',
                'whatsapp_body' => 'CYM Case Update ({{case_id}}): Status is now {{new_status}}. Next Hearing: {{next_hearing_date}}. Please log in to your Client Portal for details.',
            ],
            [
                'key' => 'seminar_confirmation',
                'name' => 'Seminar Registration Confirmation',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'Seminar Registration Confirmed - {{seminar_title}} ({{registration_code}})',
                'email_body' => "Dear {{full_name}},\n\nYour registration for \"{{seminar_title}}\" on {{seminar_date}} at {{seminar_time}} ({{mode}}) is confirmed.\nRegistration ID: {{registration_code}}\nVenue/Mode: {{venue}}\n\nRegards,\nCYM Legal Associates",
                'whatsapp_template_name' => 'cym_seminar_confirm',
                'whatsapp_body' => 'Confirmed! Your registration ID for {{seminar_title}} ({{seminar_date}}) is {{registration_code}}. Thank you for joining CYM Legal Associates.',
            ],
            [
                'key' => 'appointment_reminder',
                'name' => 'Appointment Reminder',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'Appointment Reminder - {{appointment_code}}',
                'email_body' => "Dear {{client_name}},\n\nThis is a reminder for your appointment ({{appointment_code}}): {{title}} scheduled on {{scheduled_at}}.\n\nRegards,\nCYM Legal Associates",
                'whatsapp_template_name' => 'cym_appointment_reminder',
                'whatsapp_body' => 'Reminder: Your CYM Legal Associates appointment ({{appointment_code}}) is scheduled for {{scheduled_at}}.',
            ],
        ];

        foreach ($templates as $tpl) {
            MessageTemplate::updateOrCreate(['key' => $tpl['key']], $tpl);
        }
    }
}
