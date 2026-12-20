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
                'email_body' => "Dear {{full_name}},\n\nThank you for contacting CYM Legal Associates. Your legal consultation request has been registered cleanly in our central desk.\n\nEnquiry Reference ID: {{enquiry_code}}\nService Area: {{service_required}}\nCategory / Subject: {{enquiry_category}}\nPreferred Contact: {{preferred_contact_method}}\nWhatsApp Support: {{whatsapp_url}}\n\nOur authorized legal coordinator is reviewing your submission and will connect with you shortly.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => 'cym_enquiry_ack',
                'whatsapp_body' => 'Hello {{full_name}}, thank you for contacting CYM Legal Associates. Your Enquiry ID is {{enquiry_code}} for {{service_required}}. Our team will contact you shortly.',
            ],
            [
                'key' => 'advocate_registration_ack',
                'name' => 'Advocate Registration Acknowledgement',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'CYM Legal Associates - Advocate Registration Received ({{registration_number}})',
                'email_body' => "Dear {{full_name}},\n\nThank you for applying to join the CYM Legal Associates Global Lawyer Network. Your profile has been logged for verification.\n\nRegistration Number: {{registration_number}}\nVerification Status: Pending Review\nAdvocate Portal URL: {{lawyer_login_url}}\nWhatsApp Desk: {{whatsapp_url}}\n\nOur admin team will verify your Bar Council credentials and notify you once your portal account is activated.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => 'cym_advocate_ack',
                'whatsapp_body' => 'Dear {{full_name}}, your CYM Legal Associates Registration ({{registration_number}}) has been received and is under verification.',
            ],
            [
                'key' => 'advocate_approved',
                'name' => 'Advocate Approval & Credentials',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'CYM Legal Associates - Advocate Profile Approved ({{registration_number}})',
                'email_body' => "Dear {{full_name}},\n\nCongratulations! Your application to the CYM Legal Associates Lawyer Network has been verified and approved.\n\nRegistration Number: {{registration_number}}\nLawyer Portal Login: {{login_url}}\nRegistered Email: {{email}}\nTemporary Password: {{temporary_password}}\nWhatsApp Desk: {{whatsapp_url}}\n\nPlease sign in and update your password immediately after your first login.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => 'cym_advocate_approved',
                'whatsapp_body' => 'Congratulations {{full_name}}! Your CYM Legal Associates profile ({{registration_number}}) is approved. Check your email for Lawyer Portal login details.',
            ],
            [
                'key' => 'client_signup_pending',
                'name' => 'Client Registration Received (Pending Approval)',
                'channel' => 'email',
                'language' => 'en',
                'email_subject' => 'Client Registration Received - Pending Admin Approval ({{client_code}})',
                'email_body' => "Dear {{full_name}},\n\nThank you for registering for the CYM Legal Associates Client Portal. Your registration has been submitted for administrative verification.\n\nClient Code: {{client_code}}\nApproval Status: Pending Admin Approval\nClient Portal Login: {{client_login_url}}\nWhatsApp Desk: {{whatsapp_url}}\n\nYou will receive an email confirmation as soon as our admin team activates your portal access.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => null,
                'whatsapp_body' => 'Hello {{full_name}}, your CYM Client Portal registration ({{client_code}}) is pending admin approval.',
            ],
            [
                'key' => 'client_approved',
                'name' => 'Client Account Approved',
                'channel' => 'email',
                'language' => 'en',
                'email_subject' => 'Client Portal Approved ({{client_code}}) - CYM Legal Associates',
                'email_body' => "Dear {{full_name}},\n\nGreat news! Your CYM Legal Associates Client Portal registration has been approved by our admin desk.\n\nClient Code: {{client_code}}\nApproval Status: Approved (Active)\nClient Portal Login: {{client_login_url}}\nWhatsApp Desk: {{whatsapp_url}}\n\nYou can now sign in anytime using your registered email and password to view case updates and documents.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => null,
                'whatsapp_body' => 'Congratulations {{full_name}}! Your CYM Client Portal account ({{client_code}}) is approved.',
            ],
            [
                'key' => 'case_daily_update',
                'name' => 'Client-Visible Daily Case Update',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'Case Update for {{case_id}} - {{new_status}}',
                'email_body' => "Dear {{client_name}},\n\nA chronological progress update has been published for your legal matter.\n\nCase Reference ID: {{case_id}}\nMatter Title: {{title}}\nStatus Progression: {{previous_status}} -> {{new_status}}\nWork Completed: {{work_completed}}\nNext Action: {{next_action}}\nNext Hearing Date: {{next_hearing_date}}\nClient Portal Login: {{client_login_url}}\nWhatsApp Desk: {{whatsapp_url}}\n\nLog in to your Client Portal to review complete history and authorized case documents.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => 'cym_case_update',
                'whatsapp_body' => 'CYM Legal Associates Case Update ({{case_id}}): Status is now {{new_status}}. Next Hearing: {{next_hearing_date}}. Please log in to your Client Portal for details.',
            ],
            [
                'key' => 'seminar_confirmation',
                'name' => 'Seminar Registration Confirmation',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'Seminar Registration Confirmed - {{seminar_title}} ({{registration_code}})',
                'email_body' => "Dear {{full_name}},\n\nYour seat is confirmed for our upcoming legal awareness seminar.\n\nRegistration ID: {{registration_code}}\nSeminar Title: {{seminar_title}}\nDate & Time: {{seminar_date}} at {{seminar_time}}\nAttendance Mode: {{mode}}\nVenue / Access: {{venue}}\nWhatsApp Support: {{whatsapp_url}}\n\nWe look forward to welcoming you at the session.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => 'cym_seminar_confirm',
                'whatsapp_body' => 'Confirmed! Your registration ID for {{seminar_title}} ({{seminar_date}}) is {{registration_code}}. Thank you for joining CYM Legal Associates.',
            ],
            [
                'key' => 'appointment_reminder',
                'name' => 'Appointment Reminder',
                'channel' => 'both',
                'language' => 'en',
                'email_subject' => 'Appointment Reminder - {{appointment_code}}',
                'email_body' => "Dear {{client_name}},\n\nThis is a reminder for your upcoming scheduled consultation with CYM Legal Associates.\n\nAppointment Code: {{appointment_code}}\nConsultation Title: {{title}}\nScheduled Date & Time: {{scheduled_at}}\nClient Portal URL: {{client_login_url}}\nWhatsApp Desk: {{whatsapp_url}}\n\nTo confirm or request a reschedule, please contact our team via WhatsApp or the contact links below.\n\nWarm regards,\nCYM Legal Associates (Chavda • Yagnik • Modi)",
                'whatsapp_template_name' => 'cym_appointment_reminder',
                'whatsapp_body' => 'Reminder: Your CYM Legal Associates appointment ({{appointment_code}}) is scheduled for {{scheduled_at}}.',
            ],
        ];

        foreach ($templates as $tpl) {
            MessageTemplate::updateOrCreate(['key' => $tpl['key']], $tpl);
        }
    }
}
