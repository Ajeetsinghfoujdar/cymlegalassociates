<?php

namespace Tests\Feature;

use App\Models\Advocate;
use App\Models\Client;
use App\Models\Enquiry;
use App\Models\LegalCase;
use App\Models\Seminar;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CydPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_37_website_pages_and_seo_endpoints_render(): void
    {
        $routes = [
            '/', '/about', '/founder-leadership', '/legal-team', '/our-expertise',
            '/legal-services', '/family-law', '/criminal-law', '/civil-law',
            '/property-revenue-matters', '/fraud-financial-disputes', '/nri-legal-services',
            '/legal-documentation', '/notary-attestation-assistance',
            '/affidavit-certificate-assistance', '/passport-police-clearance-assistance',
            '/immigration-services', '/portugal-european-immigration',
            '/uk-immigration-assistance', '/usa-immigration-assistance',
            '/canada-immigration-assistance', '/australia-immigration-assistance',
            '/lawyer-network', '/register-as-an-advocate', '/success-stories',
            '/blog-legal-updates', '/news-announcements', '/seminars-events',
            '/online-legal-consultation', '/contact-us',
            '/faq', '/privacy-policy', '/terms-conditions', '/disclaimer',
            '/client-login', '/lawyer-login',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
        $this->get('/')->assertOk()->assertSee('CYM Legal Associates');
        $this->get('/')->assertDontSee('ગુજરાતી');
        $this->get('/language/gu')->assertNotFound();
        $this->get('/weekly-campaigns')->assertNotFound();
    }

    public function test_enquiry_submission_ai_classification_crm_and_conversion(): void
    {
        Storage::fake('private');

        $response = $this->post(route('enquiry.store'), [
            'full_name' => 'Kiranbhai Patel',
            'email' => 'kiran@example.com',
            'whatsapp_number' => '+919876543210',
            'country' => 'UK',
            'state' => 'Gujarat',
            'city' => 'Anand',
            'service_required' => 'NRI Legal Assistance',
            'enquiry_category' => 'Property Title',
            'description' => 'Urgent ancestral property dispute and court date coming up.',
            'preferred_contact_method' => 'WhatsApp',
            'preferred_language' => 'en',
            'document' => UploadedFile::fake()->create('deed.pdf', 100, 'application/pdf'),
            'privacy_consent' => '1',
            'marketing_consent' => '1',
        ]);

        $response->assertRedirect();
        $enquiry = Enquiry::where('email', 'kiran@example.com')->firstOrFail();
        $this->assertStringStartsWith('CYM-ENQ-', $enquiry->enquiry_code);
        $this->assertDatabaseHas('leads', ['enquiry_id' => $enquiry->id]);
        $this->assertDatabaseHas('email_logs', ['recipient_email' => 'kiran@example.com']);
        $this->assertDatabaseHas('whatsapp_logs', ['recipient_number' => '+919876543210']);

        $admin = User::where('email', 'admin@cymlegalassociates.com')->firstOrFail();
        $this->actingAs($admin)
            ->withSession(['two_factor_verified' => true])
            ->post(route('admin.enquiries.convert', $enquiry))
            ->assertRedirect();

        $this->assertDatabaseHas('clients', ['email' => 'kiran@example.com']);
        $this->assertDatabaseHas('cases', ['enquiry_id' => $enquiry->id]);
    }

    public function test_advocate_registration_and_admin_verification_workflow(): void
    {
        Storage::fake('public');

        $this->get(route('advocate.register'))
            ->assertOk()
            ->assertSee('Section 1 – Personal Information')
            ->assertSee('Date of Birth')
            ->assertSee('Profile Photo')
            ->assertSee('Section 2 – Professional Information')
            ->assertSee('Section 3 – Legal Expertise')
            ->assertSee('Section 4 – Professional Profile')
            ->assertSee('Section 5 – Declaration')
            ->assertDontSee('CV / Resume Upload')
            ->assertDontSee('University Name');

        $this->post(route('advocate.register.store'), [
            // Section 1 – Personal Information
            'full_name' => 'Adv. Priya Mehta',
            'email' => 'priya.adv@example.com',
            'whatsapp_number' => '+91 9898989898',
            'date_of_birth' => '1990-05-15',
            'country' => 'India',
            'city' => 'Surat',
            'profile_photo' => UploadedFile::fake()->image('priya.jpg'),
            // Section 2 – Professional Information
            'designation' => 'Advocate',
            'state_bar_council' => 'Bar Council of Gujarat',
            'bar_council_enrollment_number' => 'G/3344/2016',
            'enrolment_year' => 2016,
            'years_of_experience' => 10,
            // Section 3 – Legal Expertise
            'primary_practice_area' => 'Family Law',
            'sub_practice_area' => 'Matrimonial & Custody Matters',
            'specialisation' => 'NRI Family Disputes & High Court Litigation',
            'jurisdictions' => 'India, Gujarat',
            'languages_known' => 'English, Gujarati',
            // Section 4 – Professional Profile
            'firm_name' => 'Mehta Legal Chambers',
            'website_url' => 'mehtalegal.example.com',
            'linkedin_url' => 'linkedin.com/in/priya-mehta-adv',
            'collaboration_types' => ['Legal Case Handling', 'Client Consultation'],
            // Section 5 – Declaration
            'confirmed_accurate' => '1',
            'confirmed_authorised' => '1',
            'agreed_terms' => '1',
        ])->assertRedirect(route('advocate.register'));

        $advocate = Advocate::where('email', 'priya.adv@example.com')->firstOrFail();
        $this->assertEquals('pending', $advocate->status);
        $this->assertSame('1990-05-15', $advocate->date_of_birth?->format('Y-m-d'));
        $this->assertSame('India', $advocate->country);
        $this->assertSame(2016, (int) $advocate->enrolment_year);
        $this->assertSame('https://mehtalegal.example.com', $advocate->website_url);
        $this->assertTrue($advocate->confirmed_accurate);
        $this->assertTrue($advocate->confirmed_authorised);
        $this->assertTrue($advocate->agreed_terms);

        $admin = User::where('email', 'admin@cymlegalassociates.com')->firstOrFail();
        $this->actingAs($admin)
            ->withSession(['two_factor_verified' => true])
            ->post(route('admin.lawyers.verify', $advocate), [
                'action' => 'approve',
                'is_public_in_directory' => '1',
            ])
            ->assertRedirect();

        $advocate->refresh();
        $this->assertEquals('approved', $advocate->status);
        $this->assertNotNull($advocate->user_id);
        $this->get('/lawyer-network?state=India&city=Surat')->assertOk()->assertSee('Adv. Priya Mehta');
    }

    public function test_chronological_case_updates_and_internal_notes_isolation(): void
    {
        $advocateUser = User::where('email', 'advocate@cymlegalassociates.com')->firstOrFail();
        $clientUser = User::where('email', 'client@cymlegalassociates.com')->firstOrFail();
        $case = LegalCase::firstOrFail();

        $this->actingAs($advocateUser)
            ->withSession(['two_factor_verified' => true])
            ->post(route('cases.updates.store', $case), [
                'new_status' => 'active',
                'work_completed' => 'Verified Index-II extract and filed application.',
                'next_action' => 'Await hearing notice.',
                'next_hearing_date' => now()->addDays(20)->toDateString(),
                'is_client_visible' => '1',
                'internal_notes' => 'STRICTLY CONFIDENTIAL ADVOCATE STRATEGY NOTE',
            ])
            ->assertRedirect();

        $this->actingAs($clientUser)
            ->withSession(['two_factor_verified' => true])
            ->get(route('client.cases.show', $case))
            ->assertOk()
            ->assertSee('Verified Index-II extract and filed application.')
            ->assertDontSee('STRICTLY CONFIDENTIAL ADVOCATE STRATEGY NOTE');

        $update = $case->updates()->latest('id')->firstOrFail();
        $this->expectException(\LogicException::class);
        $update->delete();
    }

    public function test_seminars_campaigns_and_ai_modules_with_safeguards(): void
    {
        $seminar = Seminar::firstOrFail();
        $this->post(route('seminars.register', $seminar), [
            'full_name' => 'Devansh Joshi',
            'email' => 'devansh@example.com',
            'whatsapp_number' => '+919111111111',
            'country' => 'India',
            'city' => 'Ahmedabad',
            'professional_category' => 'NRI',
            'attendance_type' => 'Online',
        ])->assertRedirect();

        $this->assertDatabaseHas('seminar_registrations', ['email' => 'devansh@example.com']);

        // Confirm AI & Campaign routes removed
        $this->postJson('/ai/chatbot', ['message' => 'hello'])->assertNotFound();

        $admin = User::where('email', 'admin@cymlegalassociates.com')->firstOrFail();
        $this->actingAs($admin);
        $this->get('/admin/ai-workspace')->assertNotFound();
        $this->get('/admin/campaigns')->assertNotFound();
    }

    public function test_admin_crm_portals_exports_2fa_and_private_document_rbac(): void
    {
        Storage::fake('private');

        $admin = User::where('email', 'admin@cymlegalassociates.com')->firstOrFail();
        $clientUser = User::where('email', 'client@cymlegalassociates.com')->firstOrFail();
        $lawyerUser = User::where('email', 'advocate@cymlegalassociates.com')->firstOrFail();
        $case = LegalCase::firstOrFail();

        // Admin CRM pages all render cleanly
        $this->actingAs($admin)->withSession(['two_factor_verified' => true]);
        foreach ([
            route('admin.dashboard'),
            route('admin.enquiries.index'),
            route('admin.leads.index'),
            route('admin.clients.index'),
            route('admin.cases.index'),
            route('admin.cases.show', $case),
            route('admin.lawyers.index'),
            route('admin.appointments.index'),
            route('admin.tasks.index'),
            route('admin.seminars.index'),
            route('admin.reports'),
            route('admin.seo-cms.index'),
            route('admin.users-roles.index'),
            route('admin.security-logs.index'),
        ] as $adminUrl) {
            $this->get($adminUrl)->assertOk();
        }

        // Exports & Backup
        $this->get(route('admin.export', 'enquiries'))->assertOk();
        $this->get(route('admin.backup.export'))->assertOk();
        $this->artisan('cyd:backup')->assertSuccessful();

        // Private document RBAC: internal document hidden from client
        $this->post(route('cases.documents.store', $case), [
            'title' => 'Internal Legal Brief',
            'document' => UploadedFile::fake()->create('brief.pdf', 50, 'application/pdf'),
        ])->assertRedirect();

        $doc = \App\Models\CaseDocument::where('title', 'Internal Legal Brief')->firstOrFail();
        $this->actingAs($clientUser)
            ->withSession(['two_factor_verified' => true])
            ->get(route('cases.documents.download', $doc))
            ->assertForbidden();

        // Portals
        $this->actingAs($clientUser)->get(route('client.dashboard'))->assertOk();
        $this->actingAs($lawyerUser)->get(route('lawyer.dashboard'))->assertOk();

        // WordPress-style CMS editors for Pages & Blog Posts (with CKEditor rich HTML & sanitization)
        $aboutPage = \App\Models\WebsitePage::where('slug', 'about')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.seo-cms.pages.edit', $aboutPage))->assertOk()->assertSee('ClassicEditor', false);
        $this->actingAs($admin)
            ->patch(route('admin.seo-cms.pages.update', $aboutPage), [
                'h1_heading' => 'About CYM Legal Associates Updated',
                'body_content' => '<h2>Practice Scope</h2><p>Trusted <strong>legal</strong> help.</p><script>alert(1)</script>',
            ])->assertRedirect();

        $this->get('/about')->assertOk()
            ->assertSee('<strong>legal</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->get(route('admin.seo-cms.blogs.create'))->assertOk()->assertSee('ClassicEditor', false);
        $this->post(route('admin.seo-cms.blogs.store'), [
            'title' => 'New NRI Property Compliance Update',
            'category' => 'Legal Updates',
            'content' => '<p>Full <strong>legal update</strong> article body.</p>',
        ])->assertRedirect();
        $blog = \App\Models\Blog::where('title', 'New NRI Property Compliance Update')->firstOrFail();
        $this->get(route('admin.seo-cms.blogs.edit', $blog))->assertOk()->assertSee('ClassicEditor', false);
        $this->get(route('blog.show', $blog->slug))->assertOk()
            ->assertSee('<strong>legal update</strong>', false);

        // Admin Profile, Firm Contact Sync & Logo Upload
        Storage::fake('public');
        $this->get(route('admin.profile.edit'))->assertOk()->assertDontSee('Two-Factor Auth (2FA)');
        $this->post(route('admin.profile.update'), [
            'name' => 'CYM Super Admin',
            'email' => 'admin@cymlegalassociates.com',
            'phone' => '+91 7096222552',
            'whatsapp_number' => '+917096222552',
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('+91 7096222552')
            ->assertSee('wa.me/917096222552');
        $this->get('/about')->assertOk()->assertSee('+91 7096222552');

        $this->post(route('admin.profile.logo.update'), [
            'firm_logo_light' => UploadedFile::fake()->image('cym-logo.png', 400, 160),
        ])->assertRedirect();

        $logoPath = \App\Models\SiteSetting::getValue('firm_logo_light');
        $this->assertNotNull($logoPath);
        $this->get(route('login'))->assertOk()->assertSee('/media/' . $logoPath);
        $this->get('/media/' . $logoPath)->assertOk();

        // Footer Social Links: hidden when empty, visible as icon-only when configured
        $this->get('/')->assertOk()
            ->assertDontSee('aria-label="LinkedIn"', false)
            ->assertSee(route('website.page', 'family-law'), false);

        $this->actingAs($admin)->post(route('admin.profile.social.update'), [
            'social_linkedin' => 'https://linkedin.com/company/cym-legal',
            'social_youtube' => 'https://youtube.com/@cymlegal',
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('aria-label="LinkedIn"', false)
            ->assertSee('aria-label="YouTube"', false)
            ->assertDontSee('aria-label="Instagram"', false);

        // Home Page CMS body, Highlight Counters & Sliders reflect on frontend
        $homePage = \App\Models\WebsitePage::where('slug', 'home')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.seo-cms.pages.edit', $homePage))
            ->assertOk()
            ->assertSee('Homepage Highlight Counters');
        $this->actingAs($admin)->patch(route('admin.seo-cms.pages.update', $homePage), [
            'body_content' => '<p>Updated Home About Section From Backend</p>',
            'home_stat_values' => ['45+', '10 Jurisdictions', '100%', '24/7 Live'],
            'home_stat_labels' => ['Service Pages Live', 'Global Legal Desks', 'Confidential Vault', 'Case Updates'],
        ])->assertRedirect();
        $this->get('/')->assertOk()
            ->assertSee('45+')
            ->assertSee('10 Jurisdictions')
            ->assertSee('Global Legal Desks');
        $this->get(route('admin.sliders.index'))->assertOk();
        $this->post(route('admin.sliders.store'), [
            'title' => 'Global Legal Excellence 2026',
            'subtitle' => '4-column expertise & cross-border advocacy.',
            'button_text' => 'View More',
            'button_url' => '/legal-services',
            'is_active' => 1,
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('Updated Home About Section From Backend')
            ->assertSee('Global Legal Excellence 2026')
            ->assertDontSee('text-stone-300 mt-1">Legal &amp; Immigration', false);

        $this->get(route('lawyer.network'))->assertOk()->assertDontSee('CYD');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertDontSee('Signed in as')
            ->assertDontSee('Profile &amp; Logo', false);

        // Lawyer Management: Lawyer cannot self-edit (403); Admin can edit full advocate details
        $this->actingAs($lawyerUser)->post(route('lawyer.profile.update'), [
            'whatsapp_number' => '+919999999999',
        ])->assertForbidden();

        $advocate = \App\Models\Advocate::firstOrFail();
        $this->actingAs($admin)->patch(route('admin.lawyers.update', $advocate), [
            'full_name' => $advocate->full_name,
            'designation' => 'Managing Partner Advocate',
            'email' => $advocate->email,
            'whatsapp_number' => $advocate->whatsapp_number,
            'educational_qualification' => $advocate->educational_qualification,
            'law_degree' => $advocate->law_degree,
            'university_name' => $advocate->university_name,
            'graduation_year' => $advocate->graduation_year,
            'bar_council_enrollment_number' => $advocate->bar_council_enrollment_number,
            'state_bar_council' => $advocate->state_bar_council,
            'state' => $advocate->state,
            'city' => $advocate->city,
            'professional_address' => $advocate->professional_address,
            'years_of_experience' => 18,
            'primary_practice_area' => $advocate->primary_practice_area,
            'languages_known' => $advocate->languages_known,
            'status' => 'approved',
            'is_public_in_directory' => 1,
            'is_featured_on_website' => 1,
        ])->assertRedirect();

        $this->assertSame('Managing Partner Advocate', $advocate->fresh()->designation);

        // Appearance -> Menus (Add custom link / pages & Drag-and-Drop Reorder)
        $this->actingAs($admin)->get(route('admin.menus.index'))->assertOk();
        $this->post(route('admin.menus.custom'), [
            'label' => 'Contact Us Nav',
            'url' => '/contact-us',
        ])->assertRedirect();

        $allIds = \App\Models\MenuItem::orderBy('sort_order')->pluck('id')->all();
        $reversed = array_reverse($allIds);
        $this->postJson(route('admin.menus.reorder'), ['ordered_ids' => $reversed])->assertOk();

        $this->get('/')->assertOk()->assertSee('Contact Us Nav');
        $firstItem = \App\Models\MenuItem::orderBy('sort_order')->firstOrFail();
        $this->assertSame('Contact Us Nav', $firstItem->label);

        // Renamed menu URLs resolve cleanly without 404
        $this->get('/legal-expertise')->assertOk();
        $legalMenu = \App\Models\MenuItem::where('url', '/legal-services')->first();
        if ($legalMenu) {
            $this->patch(route('admin.menus.update', $legalMenu), [
                'label' => 'Legal expertise custom',
                'url' => '/legal-expertise-custom',
                'is_active' => 1,
            ])->assertRedirect();
            $this->get('/legal-expertise-custom')->assertOk();
            $this->get('/legal-services')->assertOk();
        }

        // Success Stories & Testimonials CMS CRUD (WordPress Post Style + CKEditor)
        $this->actingAs($admin)->get(route('admin.testimonials.index'))->assertOk();
        $this->get(route('admin.testimonials.create'))->assertOk()->assertSee('ClassicEditor', false);
        $this->post(route('admin.testimonials.store'), [
            'client_name' => 'Aarti Patel',
            'client_location' => 'Toronto, Canada',
            'service_category' => 'Canada Immigration',
            'quote' => '<p>Seamless documentation and <strong>transparent</strong> timelines.</p>',
            'rating' => 5,
            'is_case_study' => 1,
            'client_consent_given' => 1,
            'is_published' => 1,
        ])->assertRedirect();

        $story = \App\Models\Testimonial::where('client_name', 'Aarti Patel')->firstOrFail();
        $this->get(route('admin.testimonials.edit', $story))->assertOk()->assertSee('ClassicEditor', false);
        $this->patch(route('admin.testimonials.update', $story), [
            'client_name' => 'Aarti Patel Updated',
            'client_location' => 'Toronto, Canada',
            'service_category' => 'Canada Immigration',
            'quote' => '<p>Updated verified <strong>success story</strong> quote.</p>',
            'rating' => 5,
            'is_case_study' => 1,
            'client_consent_given' => 1,
            'is_published' => 1,
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('Aarti Patel Updated')->assertSee('<strong>success story</strong>', false);
        $this->get('/success-stories')->assertOk()->assertSee('<strong>success story</strong>', false);

        // Two Office Addresses (Defaults & Admin Update)
        $this->get('/')->assertOk()
            ->assertSee('348, Krupal Pathshala City Centre')
            ->assertSee('15/B Shaktinagar Society');

        $this->actingAs($admin)->post(route('admin.profile.contact.update'), [
            'firm_phone' => '+91 7096222552',
            'firm_whatsapp' => '+917096222552',
            'firm_email' => 'info@cymlegalassociates.com',
            'firm_address' => 'Updated Ashram Rd Chamber',
            'firm_address_2' => 'Updated Isanpur Branch Office',
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('Updated Ashram Rd Chamber')
            ->assertSee('Updated Isanpur Branch Office');
        $this->get('/about')->assertOk()
            ->assertSee('Updated Ashram Rd Chamber')
            ->assertSee('Updated Isanpur Branch Office');

        // Bar Council Disclaimer Popup & Backend Editor
        $this->get('/')->assertOk()
            ->assertSee('Disclaimer &amp; Confirmation', false)
            ->assertSee('Bar Council of India');

        $this->actingAs($admin)->post(route('admin.profile.disclaimer.update'), [
            'disclaimer_enabled' => 1,
            'disclaimer_title' => 'Bar Council Notice Updated',
            'disclaimer_content' => '<p>Updated <strong>confirmation</strong> notice text.</p>',
            'disclaimer_agree_text' => 'I ACCEPT',
            'disclaimer_disagree_text' => 'DECLINE',
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('Bar Council Notice Updated')
            ->assertSee('<strong>confirmation</strong>', false)
            ->assertSee('I ACCEPT');

        // Footer Separate Menu Sections & Editable Column Title
        $this->actingAs($admin)->post(route('admin.menus.footer-title'), [
            'location' => 'footer_col_1',
            'section_title' => 'Core Legal Practice',
        ])->assertRedirect();

        $this->post(route('admin.menus.custom'), [
            'location' => 'footer_col_1',
            'label' => 'Arbitration Practice',
            'url' => '/civil-law',
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('Core Legal Practice')
            ->assertSee('Arbitration Practice')
            ->assertSee('rel="icon"', false)
            ->assertSee('What Makes CYM Legal Associates Unique');

        // Founding Partners on /about + Editable Why Unique on /
        $this->get('/about')->assertOk()
            ->assertSee('Advocate Kiran Chavda')
            ->assertSee('Advocate Chintan Yagnik')
            ->assertSee('Advocate Dripalben Modi');

        $this->actingAs($admin)->patch(route('admin.seo-cms.pages.update', $homePage), [
            'unique_heading' => 'Why Clients Trust CYM',
            'unique_subheading' => 'Dedicated legal excellence with digital clarity.',
            'unique_titles' => ['Partner Guidance', 'Transparent Tracking'],
            'unique_descriptions' => ['Senior partner oversight.', 'Real-time case history.'],
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('Why Clients Trust CYM')
            ->assertSee('Partner Guidance');

        $this->actingAs($admin)->patch(route('admin.seo-cms.pages.update', $aboutPage), [
            'partner_names' => ['Advocate Kiran Chavda', 'Advocate Chintan Yagnik', 'Advocate Dripalben Modi'],
            'partner_designations' => ['Senior Founding Partner', 'Founding Partner', 'Founding Partner'],
            'partner_experiences' => ['18+ Years Experience', '15+ Years Experience', '13+ Years Experience'],
            'partner_descriptions' => ['High Court Civil & Revenue Specialist.', 'Criminal & Financial Defense.', 'NRI & Immigration Documentation.'],
        ])->assertRedirect();

        $this->get('/about')->assertOk()
            ->assertSee('18+ Years Experience')
            ->assertSee('High Court Civil &amp; Revenue Specialist.', false);
    }

    public function test_admin_sees_and_tracks_unopened_enquiry_count(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@cymlegalassociates.com')->firstOrFail();

        $baselineUnopened = Enquiry::unopenedCount();

        $enq1 = Enquiry::create([
            'enquiry_code' => 'CYM-ENQ-TEST-101',
            'full_name' => 'Ajeet Singh',
            'email' => 'ajeet.test@example.com',
            'whatsapp_number' => '+919460418537',
            'country' => 'India',
            'state' => 'Rajasthan',
            'city' => 'Kumher',
            'service_required' => 'Family Matter',
            'enquiry_category' => 'Legal Consultation',
            'description' => 'Need consultation regarding property & family settlement.',
            'preferred_contact_method' => 'whatsapp',
            'preferred_language' => 'en',
            'privacy_consent' => true,
            'status' => 'new',
            'priority' => 'normal',
        ]);

        $enq2 = Enquiry::create([
            'enquiry_code' => 'CYM-ENQ-TEST-102',
            'full_name' => 'Meera Desai',
            'email' => 'meera.test@example.com',
            'whatsapp_number' => '+919825011223',
            'country' => 'India',
            'state' => 'Gujarat',
            'city' => 'Ahmedabad',
            'service_required' => 'Civil Dispute',
            'enquiry_category' => 'Litigation',
            'description' => 'Need civil injunction guidance.',
            'preferred_contact_method' => 'email',
            'preferred_language' => 'en',
            'privacy_consent' => true,
            'status' => 'new',
            'priority' => 'high',
        ]);

        $expectedCount = $baselineUnopened + 2;

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Not Opened Enquiries')
            ->assertSee('id="sidebar-unopened-enquiries-badge"', false)
            ->assertSee('>' . $expectedCount . '<', false);

        $this->actingAs($admin)->get(route('admin.enquiries.index', ['open_state' => 'unopened']))
            ->assertOk()
            ->assertSee('CYM-ENQ-TEST-101')
            ->assertSee('CYM-ENQ-TEST-102')
            ->assertSee('Not Open');

        $this->actingAs($admin)->postJson(route('admin.enquiries.open', $enq1))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'enquiry_id' => $enq1->id,
                'unopened_count' => $expectedCount - 1,
            ]);

        $this->assertNotNull($enq1->fresh()->opened_at);
        $this->assertFalse($enq1->fresh()->isUnopened());

        $this->actingAs($admin)->get(route('admin.enquiries.index', ['open_state' => 'unopened']))
            ->assertOk()
            ->assertDontSee('CYM-ENQ-TEST-101')
            ->assertSee('CYM-ENQ-TEST-102');

        $this->actingAs($admin)->patch(route('admin.enquiries.update', $enq2), [
            'status' => 'in_review',
            'priority' => 'high',
        ])->assertRedirect();

        $this->assertNotNull($enq2->fresh()->opened_at);
        $this->assertSame($baselineUnopened, Enquiry::unopenedCount());
    }
}
