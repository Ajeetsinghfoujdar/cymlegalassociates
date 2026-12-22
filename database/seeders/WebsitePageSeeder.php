<?php

namespace Database\Seeders;

use App\Models\HomeSlider;
use App\Models\MenuItem;
use App\Models\WebsitePage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class WebsitePageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['slug' => 'home', 'type' => 'core', 'title' => 'Home', 'schema' => 'LegalService'],
            ['slug' => 'about', 'type' => 'core', 'title' => 'About CYM Legal Associates', 'schema' => 'AboutPage'],
            ['slug' => 'founder-leadership', 'type' => 'core', 'title' => 'Our Founders & Leadership', 'schema' => 'AboutPage'],
            ['slug' => 'legal-team', 'type' => 'core', 'title' => 'Our Legal Team', 'schema' => 'Organization'],
            ['slug' => 'our-expertise', 'type' => 'core', 'title' => 'Our Expertise', 'schema' => 'LegalService'],
            ['slug' => 'legal-services', 'type' => 'service', 'title' => 'Legal Services', 'schema' => 'LegalService'],
            ['slug' => 'family-law', 'type' => 'service', 'title' => 'Family Law', 'schema' => 'LegalService'],
            ['slug' => 'criminal-law', 'type' => 'service', 'title' => 'Criminal Law', 'schema' => 'LegalService'],
            ['slug' => 'civil-law', 'type' => 'service', 'title' => 'Civil Law', 'schema' => 'LegalService'],
            ['slug' => 'property-revenue-matters', 'type' => 'service', 'title' => 'Property & Revenue Matters', 'schema' => 'LegalService'],
            ['slug' => 'fraud-financial-disputes', 'type' => 'service', 'title' => 'Fraud & Financial Disputes', 'schema' => 'LegalService'],
            ['slug' => 'nri-legal-services', 'type' => 'service', 'title' => 'NRI Legal Services', 'schema' => 'LegalService'],
            ['slug' => 'legal-documentation', 'type' => 'service', 'title' => 'Legal Documentation', 'schema' => 'LegalService'],
            ['slug' => 'notary-attestation-assistance', 'type' => 'service', 'title' => 'Notary & Attestation Assistance', 'schema' => 'LegalService'],
            ['slug' => 'affidavit-certificate-assistance', 'type' => 'service', 'title' => 'Affidavit & Certificate Assistance', 'schema' => 'LegalService'],
            ['slug' => 'passport-police-clearance-assistance', 'type' => 'service', 'title' => 'Passport & Police Clearance Assistance', 'schema' => 'LegalService'],
            ['slug' => 'immigration-services', 'type' => 'immigration', 'title' => 'Immigration Services', 'schema' => 'LegalService'],
            ['slug' => 'portugal-european-immigration', 'type' => 'immigration', 'title' => 'Portugal & European Immigration', 'schema' => 'LegalService'],
            ['slug' => 'uk-immigration-assistance', 'type' => 'immigration', 'title' => 'UK Immigration Assistance', 'schema' => 'LegalService'],
            ['slug' => 'usa-immigration-assistance', 'type' => 'immigration', 'title' => 'USA Immigration Assistance', 'schema' => 'LegalService'],
            ['slug' => 'canada-immigration-assistance', 'type' => 'immigration', 'title' => 'Canada Immigration Assistance', 'schema' => 'LegalService'],
            ['slug' => 'australia-immigration-assistance', 'type' => 'immigration', 'title' => 'Australia Immigration Assistance', 'schema' => 'LegalService'],
            ['slug' => 'lawyer-network', 'type' => 'core', 'title' => 'Lawyer Network', 'schema' => 'WebPage'],
            ['slug' => 'register-as-an-advocate', 'type' => 'core', 'title' => 'Register as an Advocate', 'schema' => 'WebPage'],
            ['slug' => 'success-stories', 'type' => 'core', 'title' => 'Success Stories / Case Studies', 'schema' => 'CollectionPage'],
            ['slug' => 'blog-legal-updates', 'type' => 'core', 'title' => 'Blog & Legal Updates', 'schema' => 'Blog'],
            ['slug' => 'news-announcements', 'type' => 'core', 'title' => 'News & Announcements', 'schema' => 'CollectionPage'],
            ['slug' => 'seminars-events', 'type' => 'core', 'title' => 'Seminars & Events', 'schema' => 'Event'],
            ['slug' => 'weekly-campaigns', 'type' => 'core', 'title' => 'Weekly Campaigns', 'schema' => 'WebPage'],
            ['slug' => 'online-legal-consultation', 'type' => 'core', 'title' => 'Online Legal Consultation', 'schema' => 'LegalService'],
            ['slug' => 'contact-us', 'type' => 'core', 'title' => 'Contact Us', 'schema' => 'ContactPage'],
            ['slug' => 'faq', 'type' => 'core', 'title' => 'FAQ', 'schema' => 'FAQPage'],
            ['slug' => 'privacy-policy', 'type' => 'legal_policy', 'title' => 'Privacy Policy', 'schema' => 'WebPage'],
            ['slug' => 'terms-conditions', 'type' => 'legal_policy', 'title' => 'Terms & Conditions', 'schema' => 'WebPage'],
            ['slug' => 'disclaimer', 'type' => 'legal_policy', 'title' => 'Disclaimer', 'schema' => 'WebPage'],
        ];

        foreach ($pages as $page) {
            $title = $page['title'];
            WebsitePage::updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'page_type' => $page['type'],
                    'title' => $title,
                    'title_gu' => null,
                    'h1_heading' => $title,
                    'h1_heading_gu' => null,
                    'subtitle' => "Trusted guidance and structured legal coordination for {$title} through CYM Legal Associates (Chavda • Yagnik • Modi).",
                    'subtitle_gu' => null,
                    'body_content' => "CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for {$title}. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.",
                    'body_content_gu' => null,
                    'faqs' => [
                        [
                            'question' => "How do I start an enquiry for {$title}?",
                            'answer' => 'Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.',
                        ],
                        [
                            'question' => 'Can I track my case progress online?',
                            'answer' => 'Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.',
                        ],
                    ],
                    'meta_title' => "{$title} | CYM Legal Associates",
                    'meta_description' => "Professional {$title} support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.",
                    'canonical_url' => url('/' . ($page['slug'] === 'home' ? '' : $page['slug'])),
                    'schema_type' => $page['schema'],
                    'image_alt_text' => "{$title} - CYM Legal Associates",
                    'is_published' => true,
                ]
            );
        }

        if (Schema::hasTable('home_sliders') && HomeSlider::count() === 0) {
            $defaultSlides = [
                [
                    'badge_text' => 'CYM LEGAL ASSOCIATES • CHAVDA • YAGNIK • MODI',
                    'title' => 'Your Trusted Partner for Legal Solutions & Global Immigration Support',
                    'subtitle' => 'Connecting People, Legal Professionals and International Opportunities Through Trusted Legal Assistance.',
                    'button_text' => 'Get Legal Assistance',
                    'button_url' => '/online-legal-consultation',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'badge_text' => 'DOMESTIC & NRI LITIGATION • DOCUMENTATION',
                    'title' => 'Structured Civil, Criminal, Family & Property Legal Representation',
                    'subtitle' => 'Transparent Case ID tracking, chronological daily case updates, and private client document management.',
                    'button_text' => 'Explore Legal Services',
                    'button_url' => '/legal-services',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'badge_text' => 'INDIA • PORTUGAL • EUROPE • UK • USA • CANADA • AUSTRALIA',
                    'title' => 'Cross-Border & International Immigration Documentation Support',
                    'subtitle' => 'Dedicated guidance for Portugal & European pathways, UK, USA, Canada, and Australia immigration documentation.',
                    'button_text' => 'Immigration Services',
                    'button_url' => '/immigration-services',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
            ];

            foreach ($defaultSlides as $slide) {
                HomeSlider::create($slide);
            }
        }

        if (Schema::hasTable('menu_items')) {
            $defaultMenus = [
                ['label' => 'Home', 'url' => '/', 'sort_order' => 1],
                ['label' => 'About Us', 'url' => '/about', 'sort_order' => 2],
                ['label' => 'Legal Services', 'url' => '/legal-services', 'sort_order' => 3],
                ['label' => 'Immigration', 'url' => '/immigration-services', 'sort_order' => 4],
                ['label' => 'Lawyer Network', 'url' => '/lawyer-network', 'sort_order' => 5],
                ['label' => 'Seminars', 'url' => '/seminars-events', 'sort_order' => 6],
                ['label' => 'Blog & Updates', 'url' => '/blog-legal-updates', 'sort_order' => 7],
                ['label' => 'Careers', 'url' => '/careers', 'sort_order' => 8],
            ];

            foreach ($defaultMenus as $menu) {
                $existingHeader = MenuItem::where('location', 'header')
                    ->where('url', $menu['url'])
                    ->first();

                if (! $existingHeader) {
                    MenuItem::create(array_merge($menu, [
                        'location' => 'header',
                        'open_in_new_tab' => false,
                        'is_active' => true,
                    ]));
                } elseif ($menu['url'] === '/careers' && $existingHeader->sort_order < 8) {
                    $existingHeader->update(['sort_order' => 8]);
                }
            }
        }

        if (Schema::hasTable('menu_items')) {
            $footerSections = [
                'footer_col_1' => [
                    ['label' => 'Family Law', 'url' => '/family-law'],
                    ['label' => 'Criminal Law', 'url' => '/criminal-law'],
                    ['label' => 'Civil Law', 'url' => '/civil-law'],
                    ['label' => 'Property & Revenue Matters', 'url' => '/property-revenue-matters'],
                    ['label' => 'Fraud & Financial Disputes', 'url' => '/fraud-financial-disputes'],
                    ['label' => 'NRI Legal Services', 'url' => '/nri-legal-services'],
                    ['label' => 'Legal Documentation & Notary', 'url' => '/legal-documentation'],
                ],
                'footer_col_2' => [
                    ['label' => 'Immigration Services Overview', 'url' => '/immigration-services'],
                    ['label' => 'Portugal & European Immigration', 'url' => '/portugal-european-immigration'],
                    ['label' => 'UK Immigration Assistance', 'url' => '/uk-immigration-assistance'],
                    ['label' => 'USA Immigration Assistance', 'url' => '/usa-immigration-assistance'],
                    ['label' => 'Canada Immigration Assistance', 'url' => '/canada-immigration-assistance'],
                    ['label' => 'Australia Immigration Assistance', 'url' => '/australia-immigration-assistance'],
                ],
                'footer_col_3' => [
                    ['label' => 'About Us', 'url' => '/about-us'],
                    ['label' => 'Founders & Leadership', 'url' => '/founder-leadership'],
                    ['label' => 'Industry Sectors', 'url' => '/sectors'],
                    ['label' => 'Register as an Advocate', 'url' => '/register-as-an-advocate'],
                    ['label' => 'Success Stories / Case Studies', 'url' => '/success-stories'],
                    ['label' => 'FAQ', 'url' => '/faq'],
                    ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
                    ['label' => 'Terms & Conditions', 'url' => '/terms-conditions'],
                    ['label' => 'Disclaimer', 'url' => '/disclaimer'],
                    ['label' => 'Careers', 'url' => '/careers'],
                    ['label' => 'Contact Us', 'url' => '/contact-us'],
                ],
            ];

            foreach ($footerSections as $loc => $items) {
                foreach ($items as $idx => $menu) {
                    if (! MenuItem::where('location', $loc)->where('url', $menu['url'])->exists()) {
                        MenuItem::create([
                            'location' => $loc,
                            'label' => $menu['label'],
                            'url' => $menu['url'],
                            'sort_order' => $idx + 1,
                            'open_in_new_tab' => false,
                            'is_active' => true,
                        ]);
                    }
                }
            }
        }
    }
}
