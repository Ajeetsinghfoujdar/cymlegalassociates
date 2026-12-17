# CYM Legal Associates — Laravel Platform (cymlegalassociates.com)

Full-stack Laravel 10 Website, CRM, Legal Case Management, Client & Lawyer Portals, Seminar & Weekly Campaign Automation, WhatsApp/Email Integration, SEO Control Panel, and Safeguarded AI Assistants (English).

## Requirements & Environment
- PHP 8.1+ (`8.1.25` verified)
- Composer 2.x
- MySQL / MariaDB (`DB_DATABASE=modilaravel` configured in `.env`)
- Node.js & npm (Vite + Tailwind CSS)

## Setup Instructions
1. Start **MySQL** in XAMPP (or your MySQL server) and ensure database `modilaravel` exists.
2. Run database migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
3. Create storage symlink (already configured if `public/storage` exists):
   ```bash
   php artisan storage:link
   ```
4. Build frontend assets (already built to `public/build`):
   ```bash
   npm run build
   ```
5. Start the Laravel server:
   ```bash
   php artisan serve
   ```

## Seeded Portal Accounts
- **Super Admin (`/login`):** `admin@cymlegalassociates.com` / `Admin@12345`
- **Senior Advocate / Lawyer Portal (`/lawyer-login`):** `advocate@cymlegalassociates.com` / `Lawyer@12345`
- **Client Portal (`/client-login`):** `client@cymlegalassociates.com` / `Client@12345`

## Key Features Implemented (Per Specification)
- **Bilingual Public Website (English & Gujarati):** 37 SEO-friendly pages, 10-section homepage, Navy/White/Gold theme, floating WhatsApp button, `/sitemap.xml`, `/robots.txt`, JSON-LD Schema.
- **Advocate Registration & Directory:** 25-field registration form, 21 practice areas, 13 multi-select collaboration types, private verification document storage, approve/reject/request-info workflow with automatic portal credentials.
- **Client Online Enquiry & Central CRM:** 16-field enquiry form, automatic Enquiry ID, AI classification, CRM Lead sync, Email & WhatsApp acknowledgements, one-click conversion to Client & Case.
- **Case Management & Chronological Daily Updates:** Unique Case IDs, immutable chronological updates, strict isolation of confidential internal notes, automatic Email & consented WhatsApp notifications with delivery logs.
- **Client Portal & Lawyer Portal:** Role-scoped dashboards, private document download/upload, invoices & payments, tasks, appointments, work history.
- **Seminars & Weekly Campaigns:** Weekly/monthly-Saturday seminar scheduling, registration IDs, CSV participant export, reminders, 10 one-click campaign presets, consent-only targeting, unsubscribe links, admin approval gate.
- **AI Integration & Safeguards:** Website Chatbot (EN/GU), Enquiry Classification, Document Assistant, Permission-Scoped CRM Assistant, Content Assistant, `ai_interaction_logs`, and strict safeguards against autonomous legal advice or visa guarantees.
- **Security & RBAC:** 11 roles with configurable permissions matrix, TOTP 2FA (`/two-factor/setup`), private disk document streaming, audit logs, login activity monitoring, GDPR/DPDP anonymization, and scheduled `php artisan cyd:backup`.
