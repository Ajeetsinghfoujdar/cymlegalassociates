# CYD Legal Association — Client Overview, Live Demo & Testing Guide

Welcome! This guide explains, in plain, everyday language, everything that has been built for **CYD Legal Association** based on your project requirements document, along with a step-by-step walkthrough so you can easily test the system or run a live online demo.

---

## 1. Ready-to-Send Message for Your Client

> **Subject:** CYD Legal Association Platform is Ready for Testing & Demo
>
> Dear Team,
>
> Based on the requirements document you shared, we have built your complete **CYD Legal Association** Laravel platform—bringing together your public bilingual website, Advocate Registration & Lawyer Directory, Online Enquiry System, Centralized CRM, Case Management with Daily Updates, Client Portal, Lawyer Portal, Seminar & Weekly Campaign Automation, Security Controls, and AI Productivity Assistants in one unified system.
>
> Below is a simple step-by-step guide to explore and test every part of the platform. Please review and share your feedback so we can refine any content, branding photos, or API keys (WhatsApp Business Cloud API, SMTP Email, and AI API) before going live on `cydlegalassociation.com`.

---

## 2. Demo Login Accounts (For Testing All 3 Portals)

When running locally (`http://127.0.0.1:8001` or your configured domain):

| Portal | Login URL | Demo Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin & Staff CRM** | `/login` | `admin@cymlegalassociates.com` | `Admin@12345` |
| **Lawyer / Advocate Portal** | `/lawyer-login` | `advocate@cymlegalassociates.com` | `Lawyer@12345` |
| **Client Portal** | `/client-login` | `client@cymlegalassociates.com` | `Client@12345` |

---

## 3. What Has Been Built for You (Mapped to Your Document)

### A. Bilingual Public Website (37 Pages + Navy, White & Gold Law Firm Design)
- **Appearance & Branding:** Professional Navy Blue, White, and Gold layout that works smoothly on desktop, tablet, and mobile screens.
- **Languages:** Switch anytime between **English (`EN`)** and **Gujarati (`ગુજરાતી`)** from the top bar.
- **Homepage (All 10 Sections):**
  1. Main Banner with your exact headline, subheading, and 3 action buttons (*Get Legal Assistance*, *Book a Consultation*, *Join Our Lawyer Network*)
  2. About CYD Legal Association
  3. Our Expertise
  4. Meet Our Team (qualifications, Bar Council details, city/state, experience, languages)
  5. International Support (India, Portugal, Europe, UK, USA, Canada, Australia)
  6. Success Stories
  7. Upcoming Seminars
  8. Weekly Campaigns
  9. Client Testimonials
  10. Contact & Online Enquiry + Floating **WhatsApp** button + Floating **AI Assistant** button
- **All 37 Pages Included:** Home, About, Founder & Leadership, Legal Team, Our Expertise, Legal Services, Family Law, Criminal Law, Civil Law, Property & Revenue Matters, Fraud & Financial Disputes, NRI Legal Services, Legal Documentation, Notary & Attestation, Affidavit & Certificate, Passport & Police Clearance, Immigration Services, Portugal & Europe, UK, USA, Canada, Australia, Lawyer Network, Register as an Advocate, Success Stories, Blog & Legal Updates, News & Announcements, Seminars & Events, Weekly Campaigns, Online Legal Consultation, Contact Us, FAQ, Privacy Policy, Terms & Conditions, Disclaimer, Client Login, and Lawyer Login.
- **Built-in SEO:** Each service/country page has its own SEO-friendly URL, Meta Title, Meta Description, H1/H2/H3 structure, FAQs, Schema markup, `/sitemap.xml`, and `/robots.txt`.

### B. Advocate Registration & Searchable Lawyer Network
- Advocates from any Indian state or city can submit the **25-field registration form** (`/register-as-an-advocate`), including 21 practice area options, 13 multi-select collaboration types, CV upload, and Bar Council certificate upload.
- Every submission generates a unique **Registration Number** (e.g., `CYD-ADV-2026-...`), notifies Admin, sends an acknowledgement email, and stores verification documents privately.
- In Admin, you can review documents and **Approve**, **Reject**, or **Request Additional Information**. Approving automatically creates the advocate's **Lawyer Portal** login and sends credentials.
- Approved lawyers appear in the searchable public **Lawyer Network Directory** (`/lawyer-network`) with privacy controls.

### C. Client Online Enquiry & Centralized CRM
- Visitors submit the **16-field Online Enquiry Form** (`/online-legal-consultation`), including separate Privacy Policy consent and Marketing Communication consent.
- Submitting automatically:
  1. Generates a unique **Enquiry ID** (e.g., `CYD-ENQ-2026-...`).
  2. Saves the enquiry and creates a **CRM Lead** in the central database.
  3. Runs **AI Enquiry Classification** to tag the category, suggested department, and priority (`low`, `normal`, `high`, `urgent`).
  4. Sends acknowledgement **Email & WhatsApp** logs/messages and alerts the Admin team.
- In the Admin CRM, one click **converts a qualified enquiry into a Client and a Case**.

### D. Case Management & Chronological Daily Updates
- Every case receives a unique **Case ID** (`CYD-CASE-...`), court/authority details, assigned advocate, deadlines, and next hearing date.
- **Chronological Daily Updates:** Advocates and Admins record daily work completed, status transitions, next action, next hearing date, and supporting documents. Previous updates **cannot be overwritten or deleted**—preserving an exact legal timeline.
- **Strict Privacy Separation:** Confidential *Internal Advocate Notes* are strictly hidden from Clients. Only updates marked *Client-Visible* appear in the Client Portal and trigger Email/WhatsApp notifications (with delivery status tracking).

### E. Dedicated Client Portal & Lawyer Portal
- **Client Portal (`/client-portal`):** Clients see their profile, Case IDs, chronological daily updates, upcoming hearing dates, appointments, invoices & payment status, authorized downloadable documents, upload requested documents, and send additional queries to their team.
- **Lawyer Portal (`/lawyer-portal`):** Advocates see **only their assigned cases**, publish daily case updates, manage tasks, view upcoming hearings/appointments, update their profile, and review work history.

### F. Seminars & Weekly Marketing Campaigns
- **Seminars (`/seminars-events` & `/admin/seminars`):** Create online/offline/hybrid seminars (including weekly or specific-Saturday-of-month schedules). Visitors receive a unique **Registration ID** and Email/WhatsApp confirmation; Admins can export participant CSV lists and dispatch reminders.
- **Weekly Campaigns (`/admin/campaigns`):** Create campaigns using **10 one-click presets** (Diwali, Navratri, Christmas, Eid, New Year, Legal Awareness, Immigration Awareness, Seminar Invitations, Weekly Updates, New Service Announcements) across Email, WhatsApp Business, and Website Notifications.
- **Consent & Compliance:** Campaigns send **only to opted-in, non-unsubscribed contacts**, include unsubscribe links, prevent duplicates, and require Admin review & approval before sending.

### G. AI Productivity Features (With Strict Safeguards)
1. **AI Website Chatbot (English & Gujarati):** Explains CYD services, shares upcoming seminars, and guides visitors to the right form.
2. **AI Enquiry Classification:** Automatically categorizes and prioritizes incoming enquiries.
3. **AI Document Assistance:** Extracts readable text, checks missing documents, builds checklists, and summarizes files for authorized staff/advocates.
4. **AI CRM Assistant:** Permission-scoped case summaries, follow-up drafts, and weekly reports.
5. **AI Content Assistant:** Generates SEO blog drafts, seminar descriptions, awareness posts, and festival greetings in English or Gujarati.
- **Mandatory Safeguards:** AI never issues final legal advice, decides cases, guarantees visa approvals, or sends unapproved communications. All AI prompts/responses and safeguard blocks are recorded in **AI Interaction Logs**.

### H. Security, RBAC & Data Protection
- **11 Configurable Roles:** Super Admin, Administrator, Founder / Management, Senior Advocate, Advocate, Immigration Consultant, CRM Manager, Marketing Manager, Accountant, Client, and Registered Lawyer.
- **Private Document Vault:** Sensitive case, enquiry, and advocate documents are stored in private storage (`storage/app/private`) and streamed only after role/ownership checks—never exposed via public URLs.
- **Two-Factor Authentication (2FA):** TOTP setup available for privileged accounts (`/two-factor/setup`).
- **Audit Trail, Login Monitoring & Backups:** Full audit logs, login activity tracking, GDPR/DPDP client data anonymization, and daily backup command (`php artisan cyd:backup`).

---

## 4. 15-Minute Live Demo & Testing Script

Follow these steps in order during your client demo or self-test:

1. **Public Website & Bilingual Check (2 mins):**
   - Open `/` and scroll through all 10 homepage sections.
   - Click **ગુજરાતી** in the top bar, then switch back to **EN**.
   - Click a few service pages (e.g., *NRI Legal Services*, *Portugal & European Immigration*) to show the SEO layout, FAQs, and enquiry buttons.
   - Click **AI Assistant** (bottom-right) and ask: *"Tell me about upcoming seminars"* and then test the safeguard by asking: *"Can you guarantee visa approval for Portugal?"* (shows the safeguard refusal).

2. **Test Client Enquiry + AI Classification (3 mins):**
   - Go to `/online-legal-consultation`, fill in the form (select *NRI Legal Assistance* and include the word *urgent* in the description), check Privacy Consent, and submit.
   - Note the generated **Enquiry ID** (`CYD-ENQ-...`).

3. **Test Advocate Registration (2 mins):**
   - Go to `/register-as-an-advocate`, fill in all fields, upload a sample photo, CV, and Bar Council certificate, choose collaboration types, and submit.
   - Note the generated **Registration Number** (`CYD-ADV-...`).

4. **Admin CRM & Conversion Walkthrough (4 mins):**
   - Log in at `/login` (`admin@cydlegalassociation.com` / `Admin@12345`).
   - Show the **13 live dashboard statistics**.
   - Open **Enquiries**, show the AI-assigned department and priority on your test enquiry, and click **Convert to Client & Case**.
   - Open **Lawyer Management**, review the submitted advocate's private documents, and click **Approve & Send Lawyer Portal Credentials**.
   - Briefly show **Seminars**, **Weekly Campaigns** (10 presets + Approve & Send), **AI Assistants Hub**, **Users & 11-Role Permissions Matrix**, and **Security, Audit & Delivery Logs** (Email & WhatsApp logs).

5. **Lawyer Portal -> Client Portal Live Sync (4 mins):**
   - Open **Lawyer Portal** (`/lawyer-login` as `advocate@cydlegalassociation.com` / `Lawyer@12345`).
   - Open an assigned case, add a **Chronological Daily Case Update** with both *Work Completed* (client-visible checked) and a *Confidential Internal Note*.
   - Now open **Client Portal** (`/client-login` as `client@cydlegalassociation.com` / `Client@12345`).
   - Open the same case: confirm the **Client sees the daily update and hearing date**, while the **Confidential Internal Note is completely hidden**, and test downloading an authorized document.

---

## 5. Pre-Launch Checklist (When Moving to Live Hosting)
- Add your live **SMTP** credentials in `.env` for outgoing emails.
- Add your **Official WhatsApp Business Cloud API** credentials (`WHATSAPP_ENABLED=true`, `WHATSAPP_PHONE_NUMBER_ID`, `WHATSAPP_ACCESS_TOKEN`) in `.env`.
- Add your **AI API Key** (`AI_API_KEY`, `AI_MODEL`) in `.env` (currently runs in safe deterministic fallback mode until a live key is entered).
- Add Google Search Console, Google Analytics, and Google Tag Manager IDs (`SEO_GSC_VERIFICATION`, `SEO_GA_ID`, `SEO_GTM_ID`) in `.env`.
- Replace sample team photos, firm address, phone, and email in `.env` (`CYD_PHONE`, `CYD_WHATSAPP_NUMBER`, `CYD_EMAIL`, `CYD_ADDRESS`) with official details and enable HTTPS/SSL on the production server.
