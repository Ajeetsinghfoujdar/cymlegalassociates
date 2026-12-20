<?php

namespace App\Models;

use App\Support\RichHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /** @var array<string, ?string> */
    protected static array $requestCache = [];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, static::$requestCache)) {
            return static::$requestCache[$key] ?? $default;
        }

        try {
            if (! Schema::hasTable('site_settings')) {
                return $default;
            }
            $value = static::where('key', $key)->value('value');
            static::$requestCache[$key] = $value;

            return $value ?? $default;
        } catch (Throwable) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::$requestCache[$key] = $value;
    }

    public static function clearCache(): void
    {
        static::$requestCache = [];
    }

    public static function firmPhone(): string
    {
        $val = trim((string) static::getValue('firm_phone', ''));
        return $val !== '' ? $val : (string) config('cyd.phone');
    }

    public static function firmWhatsapp(): string
    {
        $val = trim((string) static::getValue('firm_whatsapp', ''));
        return $val !== '' ? $val : (string) config('cyd.whatsapp_number');
    }

    public static function firmEmail(): string
    {
        $val = trim((string) static::getValue('firm_email', ''));
        return $val !== '' ? $val : (string) config('cyd.email');
    }

    public static function firmAddress(): string
    {
        $val = trim((string) static::getValue('firm_address', ''));
        return $val !== '' ? $val : (string) config('cyd.address');
    }

    public static function firmAddress2(): string
    {
        try {
            if (Schema::hasTable('site_settings') && static::where('key', 'firm_address_2')->exists()) {
                return trim((string) static::getValue('firm_address_2', ''));
            }
        } catch (Throwable) {
            // fallback to default config below
        }

        return (string) config('cyd.address_2');
    }

    public static function mediaUrl(?string $path): ?string
    {
        $clean = ltrim(trim((string) $path), '/');
        if ($clean === '' || ! Storage::disk('public')->exists($clean)) {
            return null;
        }

        return url('/media/' . $clean);
    }

    /**
     * @return array<string, string>
     */
    public static function socialLinks(): array
    {
        $platforms = [
            'linkedin' => 'social_linkedin',
            'instagram' => 'social_instagram',
            'facebook' => 'social_facebook',
            'youtube' => 'social_youtube',
            'x' => 'social_x',
            'threads' => 'social_threads',
            'telegram' => 'social_telegram',
        ];

        $links = [];
        foreach ($platforms as $key => $settingKey) {
            $url = trim((string) static::getValue($settingKey, ''));
            if ($url !== '') {
                $links[$key] = $url;
            }
        }

        return $links;
    }

    public static function defaultDisclaimerHtml(): string
    {
        return '<p>As per the rules of the Bar Council of India, we are not permitted to solicit work and advertise. By clicking on the “I AGREE” button below, you acknowledge the following:</p>'
            . '<ul>'
            . '<li>there has been no advertisement, personal communication, solicitation, invitation or inducement of any sort whatsoever from us or any of our members to solicit any work through this website;</li>'
            . '<li>you wish to gain more information about us for your own information and use;</li>'
            . '<li>the information about us is provided to you on your specific request and any information obtained or materials downloaded from this website is completely at your own volition and any transmission, receipt or use of this site does not create any lawyer-client relationship; and that</li>'
            . '<li>we are not liable for any consequence of any action taken by you relying on the material / information provided on this website.</li>'
            . '</ul>'
            . '<p>If you have any legal issues, you, in all cases, must seek independent legal advice.</p>'
            . '<p>We use cookies to enhance your experience. By continuing to visit this website you agree to our use of cookies.</p>';
    }

    /**
     * @return array{enabled: bool, title: string, raw_content: string, content_html: string, agree_text: string, disagree_text: string}
     */
    public static function disclaimerConfig(): array
    {
        $enabledRaw = static::getValue('disclaimer_enabled', '1');
        $title = trim((string) static::getValue('disclaimer_title', ''));
        $rawContent = trim((string) static::getValue('disclaimer_content', ''));
        $agreeText = trim((string) static::getValue('disclaimer_agree_text', ''));
        $disagreeText = trim((string) static::getValue('disclaimer_disagree_text', ''));

        $body = $rawContent !== '' ? $rawContent : static::defaultDisclaimerHtml();

        return [
            'enabled' => $enabledRaw !== '0',
            'title' => $title !== '' ? $title : 'Disclaimer & Confirmation',
            'raw_content' => $body,
            'content_html' => RichHtml::render($body),
            'agree_text' => $agreeText !== '' ? $agreeText : 'I AGREE',
            'disagree_text' => $disagreeText !== '' ? $disagreeText : 'I DISAGREE',
        ];
    }

    public static function footerColumnTitle(int $column): string
    {
        $defaults = [
            1 => 'Legal Practice Areas',
            2 => 'International Immigration',
            3 => 'Firm & Policies',
        ];

        $saved = trim((string) static::getValue("footer_col_{$column}_title", ''));

        return $saved !== '' ? $saved : ($defaults[$column] ?? "Section {$column}");
    }

    public static function homeAboutHeading(): string
    {
        $val = trim((string) static::getValue('home_about_heading', ''));

        return $val !== '' ? $val : 'About CYM Legal Associates';
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function homeStats(): array
    {
        $serviceCount = static::dynamicServiceCount();
        $intlCountries = static::homeInternationalSupport()['countries'] ?? [];
        $jurisdictionCount = count($intlCountries);
        $jurisdictionNames = implode(', ', array_map(fn ($c) => $c['name'], array_slice($intlCountries, 0, 10)));
        if ($jurisdictionCount > 10) {
            $jurisdictionNames .= ' & More';
        }

        $defaults = [
            ['value' => $serviceCount . '+', 'label' => 'Dedicated Legal & Immigration Services'],
            ['value' => $jurisdictionCount . ' Jurisdictions', 'label' => $jurisdictionNames ?: 'India, Portugal, Europe, UK, USA, Canada, Australia'],
            ['value' => '100%', 'label' => 'Private Document Storage & Audit Logging'],
            ['value' => '24/7 Portal', 'label' => 'Client & Lawyer Case Tracking'],
        ];

        $isLocked = static::getValue('home_stats_locked', '0') === '1';
        $raw = static::getValue('home_stats_json');
        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded) || count($decoded) === 0) {
            return $defaults;
        }

        return array_values(array_map(function ($item, $idx) use ($defaults, $isLocked) {
            $fallback = $defaults[$idx] ?? ['value' => '', 'label' => ''];
            if (! $isLocked && ($idx === 0 || $idx === 1)) {
                return $fallback;
            }
            return [
                'value' => trim((string) ($item['value'] ?? $fallback['value'])),
                'label' => trim((string) ($item['label'] ?? $fallback['label'])),
            ];
        }, $decoded, array_keys($decoded)));
    }

    public static function dynamicServiceCount(): int
    {
        $count = 0;
        if (Schema::hasTable('legal_services')) {
            $count += LegalService::where('is_active', true)->count();
        }
        if (Schema::hasTable('service_categories')) {
            $count += ServiceCategory::where('is_active', true)->count();
        }
        if (Schema::hasTable('sectors')) {
            $count += Sector::where('is_active', true)->count();
        }
        if (Schema::hasTable('website_pages')) {
            $count += WebsitePage::whereIn('page_type', ['service', 'immigration'])->where('is_published', true)->count();
        }

        return max(1, $count);
    }

    public static function resolveCountryCode(string $countryName): string
    {
        $key = strtolower(trim($countryName));
        $map = [
            'india' => 'in',
            'in' => 'in',
            'portugal' => 'pt',
            'pt' => 'pt',
            'europe' => 'eu',
            'eu' => 'eu',
            'european union' => 'eu',
            'uk' => 'gb',
            'gb' => 'gb',
            'united kingdom' => 'gb',
            'great britain' => 'gb',
            'england' => 'gb',
            'usa' => 'us',
            'us' => 'us',
            'united states' => 'us',
            'united states of america' => 'us',
            'canada' => 'ca',
            'ca' => 'ca',
            'australia' => 'au',
            'au' => 'au',
            'uae' => 'ae',
            'ae' => 'ae',
            'united arab emirates' => 'ae',
            'dubai' => 'ae',
            'singapore' => 'sg',
            'sg' => 'sg',
            'germany' => 'de',
            'de' => 'de',
            'france' => 'fr',
            'fr' => 'fr',
            'italy' => 'it',
            'it' => 'it',
            'spain' => 'es',
            'es' => 'es',
            'ireland' => 'ie',
            'ie' => 'ie',
            'new zealand' => 'nz',
            'nz' => 'nz',
            'netherlands' => 'nl',
            'nl' => 'nl',
            'switzerland' => 'ch',
            'ch' => 'ch',
            'japan' => 'jp',
            'jp' => 'jp',
            'malaysia' => 'my',
            'my' => 'my',
            'qatar' => 'qa',
            'qa' => 'qa',
            'saudi arabia' => 'sa',
            'sa' => 'sa',
            'oman' => 'om',
            'om' => 'om',
            'kuwait' => 'kw',
            'kw' => 'kw',
            'bahrain' => 'bh',
            'bh' => 'bh',
            'south africa' => 'za',
            'za' => 'za',
            'kenya' => 'ke',
            'ke' => 'ke',
        ];

        if (isset($map[$key])) {
            return $map[$key];
        }

        return strlen($key) === 2 ? $key : substr(preg_replace('/[^a-z]/', '', $key) ?: 'gl', 0, 2);
    }

    public static function faviconUrl(): string
    {
        $custom = static::mediaUrl(static::getValue('firm_favicon'));
        return $custom ?: asset('favicon.svg');
    }

    /**
     * @return array<int, array{name: string, designation: string, experience: string, description: string, photo_path: ?string}>
     */
    public static function foundingPartners(): array
    {
        $defaults = [
            [
                'name' => 'Advocate Kiran Chavda',
                'designation' => 'Founding Partner',
                'experience' => '15+ Years Experience',
                'description' => 'Specializing in Civil Litigation, Property & Revenue Matters, High Court Advocacy, and comprehensive land title due diligence across Gujarat.',
                'photo_path' => null,
            ],
            [
                'name' => 'Advocate Chintan Yagnik',
                'designation' => 'Founding Partner',
                'experience' => '14+ Years Experience',
                'description' => 'Focused on Criminal Defense, Fraud & Financial Disputes, Family & Matrimonial Law, and strategic trial & appellate representation.',
                'photo_path' => null,
            ],
            [
                'name' => 'Advocate Dripalben Modi',
                'designation' => 'Founding Partner',
                'experience' => '12+ Years Experience',
                'description' => 'Leading NRI Legal Coordination, Legal Drafting & Documentation, Notary & Attestation, and International Immigration Pathways.',
                'photo_path' => null,
            ],
        ];

        $raw = static::getValue('founding_partners_json');
        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded) || count($decoded) === 0) {
            return $defaults;
        }

        return array_values(array_map(function ($item, $idx) use ($defaults) {
            $fb = $defaults[$idx] ?? ['name' => '', 'designation' => 'Partner', 'experience' => '', 'description' => '', 'photo_path' => null];
            return [
                'name' => trim((string) ($item['name'] ?? $fb['name'])),
                'designation' => trim((string) ($item['designation'] ?? $fb['designation'])),
                'experience' => trim((string) ($item['experience'] ?? $fb['experience'])),
                'description' => trim((string) ($item['description'] ?? $fb['description'])),
                'photo_path' => $item['photo_path'] ?? $fb['photo_path'],
            ];
        }, $decoded, array_keys($decoded)));
    }

    /**
     * @return array{heading: string, subheading: string, points: array<int, array{title: string, description: string}>}
     */
    public static function homeUniqueSection(): array
    {
        $defaults = [
            'heading' => 'What Makes CYM Legal Associates Unique',
            'subheading' => 'Combining partner-led courtroom expertise with structured digital tracking and ethical international coordination.',
            'points' => [
                [
                    'title' => 'Partner-Led Legal Oversight',
                    'description' => 'Every matter benefits from senior advocacy across Chavda, Yagnik & Modi alongside Bar Council-verified specialists.',
                ],
                [
                    'title' => 'Real-Time Case ID & Daily Updates',
                    'description' => 'Track every enquiry, hearing date, and chronological progress log transparently inside your private client dashboard.',
                ],
                [
                    'title' => 'Seamless NRI & Global Bridge',
                    'description' => 'Dedicated cross-border representation and documentation across India, Portugal, Europe, UK, USA, Canada, and Australia.',
                ],
                [
                    'title' => 'Strict Confidentiality & Ethical Clarity',
                    'description' => 'Private encrypted document vaults, clear compliance with Bar Council standards, and honest realistic legal guidance.',
                ],
            ],
        ];

        $raw = static::getValue('home_unique_json');
        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return $defaults;
        }

        return [
            'heading' => trim((string) ($decoded['heading'] ?? '')) ?: $defaults['heading'],
            'subheading' => trim((string) ($decoded['subheading'] ?? '')) ?: $defaults['subheading'],
            'points' => ! empty($decoded['points']) && is_array($decoded['points']) ? $decoded['points'] : $defaults['points'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function pageSlugAliases(): array
    {
        $defaults = [
            'legal-expertise' => 'legal-services',
            'about-us' => 'about',
            'immigration' => 'immigration-services',
            'seminars' => 'seminars-events',
            'blog' => 'blog-legal-updates',
            'contact' => 'contact-us',
        ];

        $raw = static::getValue('page_slug_aliases_json');
        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, array_filter($decoded, 'is_string'));
    }

    public static function registerPageSlugAlias(string $newSlug, string $targetSlug): void
    {
        $newSlug = trim($newSlug, '/');
        $targetSlug = trim($targetSlug, '/');

        if ($newSlug === '' || $targetSlug === '' || $newSlug === $targetSlug) {
            return;
        }

        $aliases = static::pageSlugAliases();
        $aliases[$newSlug] = $targetSlug;
        static::setValue('page_slug_aliases_json', json_encode($aliases));
    }

    /**
     * @return array{heading: string, subheading: string, countries: array<int, array{name: string, slug: string, code: string}>}
     */
    public static function homeInternationalSupport(): array
    {
        $defaults = [
            'heading' => 'International Support',
            'subheading' => 'Cross-border legal documentation, NRI coordination, and compliant immigration assistance across key global jurisdictions.',
            'countries' => [
                ['name' => 'India', 'slug' => 'legal-services', 'code' => 'in'],
                ['name' => 'Portugal', 'slug' => 'portugal-european-immigration', 'code' => 'pt'],
                ['name' => 'Europe', 'slug' => 'portugal-european-immigration', 'code' => 'eu'],
                ['name' => 'UK', 'slug' => 'uk-immigration-assistance', 'code' => 'gb'],
                ['name' => 'USA', 'slug' => 'usa-immigration-assistance', 'code' => 'us'],
                ['name' => 'Canada', 'slug' => 'canada-immigration-assistance', 'code' => 'ca'],
                ['name' => 'Australia', 'slug' => 'australia-immigration-assistance', 'code' => 'au'],
            ],
        ];

        $resolved = $defaults;
        $raw = static::getValue('home_international_json');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $resolved = [
                    'heading' => trim((string) ($decoded['heading'] ?? '')) ?: $defaults['heading'],
                    'subheading' => trim((string) ($decoded['subheading'] ?? '')) ?: $defaults['subheading'],
                    'countries' => ! empty($decoded['countries']) && is_array($decoded['countries']) ? $decoded['countries'] : $defaults['countries'],
                ];
            }
        }

        // Automatically merge unique jurisdictions/countries from approved advocates
        if (Schema::hasTable('advocates')) {
            $countries = $resolved['countries'];
            $seenNames = [];
            $seenCodes = [];
            foreach ($countries as $existing) {
                $n = strtolower(trim((string) ($existing['name'] ?? '')));
                $c = strtolower(trim((string) ($existing['code'] ?? '')));
                if ($n !== '') {
                    $seenNames[$n] = true;
                }
                if ($c !== '') {
                    $seenCodes[$c] = true;
                }
            }

            $approvedAdvocates = Advocate::where('status', 'approved')->get(['country', 'jurisdictions']);
            foreach ($approvedAdvocates as $adv) {
                $candidates = [];
                $countryVal = trim((string) ($adv->country ?? ''));
                if ($countryVal !== '') {
                    $candidates[] = ['name' => $countryVal, 'strict' => false];
                }

                $jurParts = preg_split('/[,;|]+/', (string) ($adv->jurisdictions ?? '')) ?: [];
                foreach ($jurParts as $part) {
                    $cleanPart = trim(preg_replace('/\([^)]*\)/', '', $part) ?? '');
                    if ($cleanPart !== '') {
                        $candidates[] = ['name' => $cleanPart, 'strict' => true];
                    }
                }

                foreach ($candidates as $cand) {
                    $label = $cand['name'];
                    $lower = strtolower($label);
                    if (isset($seenNames[$lower])) {
                        continue;
                    }

                    // For free-text jurisdictions field, only auto-promote tokens that map to a known country
                    $knownCheck = static::resolveCountryCode($label);
                    if ($cand['strict']) {
                        $explicitMatch = in_array($lower, [
                            'india', 'portugal', 'europe', 'eu', 'european union', 'uk', 'united kingdom', 'great britain',
                            'usa', 'us', 'united states', 'canada', 'australia', 'uae', 'united arab emirates', 'dubai',
                            'singapore', 'germany', 'france', 'italy', 'spain', 'ireland', 'new zealand', 'netherlands',
                            'switzerland', 'japan', 'malaysia', 'qatar', 'saudi arabia', 'oman', 'kuwait', 'bahrain',
                            'south africa', 'kenya',
                        ], true);
                        if (! $explicitMatch) {
                            continue;
                        }
                    }

                    if ($knownCheck !== '' && isset($seenCodes[$knownCheck])) {
                        continue;
                    }

                    $seenNames[$lower] = true;
                    if ($knownCheck !== '') {
                        $seenCodes[$knownCheck] = true;
                    }

                    $countries[] = [
                        'name' => $label,
                        'code' => $knownCheck,
                        'slug' => 'lawyer-network?state=' . urlencode($label),
                    ];
                }
            }

            $resolved['countries'] = $countries;
        }

        return $resolved;
    }

    /**
     * @return array{heading: string, description: string, primary_btn_text: string, primary_btn_url: string, secondary_btn_text: string, secondary_btn_url: string}
     */
    public static function homeContactSection(): array
    {
        $defaults = [
            'heading' => 'Contact & Online Enquiry',
            'description' => 'Submit your legal or immigration enquiry online to receive an instant Enquiry ID, email & WhatsApp confirmation, and priority coordinator assignment.',
            'primary_btn_text' => 'Submit Online Enquiry',
            'primary_btn_url' => '/online-legal-consultation',
            'secondary_btn_text' => 'Advocate Registration',
            'secondary_btn_url' => '/register-as-an-advocate',
        ];

        $raw = static::getValue('home_contact_json');
        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return $defaults;
        }

        return [
            'heading' => trim((string) ($decoded['heading'] ?? '')) ?: $defaults['heading'],
            'description' => trim((string) ($decoded['description'] ?? '')) ?: $defaults['description'],
            'primary_btn_text' => trim((string) ($decoded['primary_btn_text'] ?? '')) ?: $defaults['primary_btn_text'],
            'primary_btn_url' => trim((string) ($decoded['primary_btn_url'] ?? '')) ?: $defaults['primary_btn_url'],
            'secondary_btn_text' => trim((string) ($decoded['secondary_btn_text'] ?? '')) ?: $defaults['secondary_btn_text'],
            'secondary_btn_url' => trim((string) ($decoded['secondary_btn_url'] ?? '')) ?: $defaults['secondary_btn_url'],
        ];
    }

    /**
     * All editable sections displayed on the public /about and /about-us page.
     *
     * @return array<string, mixed>
     */
    public static function aboutSections(): array
    {
        $defaults = [
            'who_eyebrow' => 'Who We Are',
            'who_heading' => 'One Firm. Unified Strategy. Partner-Led Representation.',
            'who_secondary_text' => 'Operating on a unified institutional framework, CYM Legal Associates brings together experienced trial advocates, legal documentation coordinators, NRI matter specialists, and international immigration advisors. We combine the depth and multi-sector breadth of an established practice with responsive, direct partner attention on every brief.',
            'management_eyebrow' => 'Governance & Oversight',
            'management_heading' => 'Management Structure',
            'management_body' => 'Our management structure comprises a collegial partnership led jointly by our Founding Partners. With a transparent and accountable management framework, CYM Legal Associates institutionalizes legal quality control, case supervision, and coordinated cross-border execution — maintaining one cohesive firm standard across every office and jurisdiction.',
            'unique_heading' => 'Why we are unique',
            'unique_body' => 'With a keen focus on legal research, preparation, and specialised practices, we keep in touch with the changing legal and regulatory environment in which our clients operate. We take pride in combining the expertise and diversity of experience of a structured practice with the personalised attention and responsiveness of a partner-led firm. Our advocates work seamlessly across practice areas and offices to assist our clients.',
            'unique_image_path' => null,
            'commitment_heading' => 'Our Commitment',
            'commitment_body' => 'Through our commitment to social responsibility and ethical advocacy, we serve individuals, families, and communities with principled legal guidance, transparent documentation, and fair representation. Our commitment extends to community awareness seminars, accessible NRI support, and assisting clients across national, state, and international legal frameworks.',
            'commitment_image_path' => null,
            'vision_heading' => 'We walk the talk',
            'vision_body' => 'CYM Legal Associates\' vision is to be a trusted benchmark for Indian and cross-border legal representation strengthened by our core values: integrity in everything we do, respect for every client matter, teamwork and collaboration across practice teams, and constant legal learning backed by structured Case ID tracking.',
            'vision_image_path' => null,
            'client_focus_heading' => 'Client Focus',
            'client_focus_body' => 'Our practice is organised into dedicated legal and international verticals supported by partner-led teams with deep domain knowledge across twenty industry sectors: Agriculture and Forestry, Banking and Financial Services, Capital Markets and Securities, Construction and Engineering, Defence and Internal Security, Education, Energy - Power & Hydrocarbons, Hospitality, Tourism & Retail, Insurance & Pension, Investment Funds & Assets Management, Life Sciences, Healthcare & Pharma, Manufacturing, Mines & Minerals, Non Governmental Sector, Real Estate, Services, Technology, Media & Sports, Telecommunications & Broadcasting, Transportation & Logistics, and Urban Infrastructure, Smart Cities and Public Procurement.',
            'pillars' => [
                ['title' => 'Litigation & Disputes', 'url' => '/legal-services', 'icon' => 'disputes'],
                ['title' => 'Advisory & Documentation', 'url' => '/our-expertise', 'icon' => 'corporate'],
                ['title' => 'NRI & Global Desk', 'url' => '/immigration-services', 'icon' => 'finance'],
                ['title' => 'Sectors', 'url' => '/sectors', 'icon' => 'sectors'],
            ],
            'partner_desk_enabled' => true,
            'partner_desk_heading' => 'Pan-India & International Legal Network',
            'partner_desk_body' => 'Alongside our Ahmedabad offices, CYM Legal Associates coordinates with Bar Council-verified advocates across India and dedicated immigration & NRI specialists serving clients in Portugal, Europe, UK, USA, Canada, and Australia — delivering unified, transparent representation through our secure client portal.',
        ];

        $raw = static::getValue('about_sections_json');
        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return $defaults;
        }

        $pillars = $defaults['pillars'];
        if (! empty($decoded['pillars']) && is_array($decoded['pillars'])) {
            $parsedPillars = [];
            foreach ($decoded['pillars'] as $idx => $p) {
                $fb = $defaults['pillars'][$idx] ?? ['title' => 'Practice Area', 'url' => '/legal-services', 'icon' => 'corporate'];
                $title = trim((string) ($p['title'] ?? ''));
                if ($title !== '') {
                    $parsedPillars[] = [
                        'title' => $title,
                        'url' => trim((string) ($p['url'] ?? '')) ?: $fb['url'],
                        'icon' => trim((string) ($p['icon'] ?? '')) ?: $fb['icon'],
                    ];
                }
            }
            if (! empty($parsedPillars)) {
                $pillars = $parsedPillars;
            }
        }

        return [
            'who_eyebrow' => trim((string) ($decoded['who_eyebrow'] ?? '')) ?: $defaults['who_eyebrow'],
            'who_heading' => trim((string) ($decoded['who_heading'] ?? '')) ?: $defaults['who_heading'],
            'who_secondary_text' => trim((string) ($decoded['who_secondary_text'] ?? '')) ?: $defaults['who_secondary_text'],
            'management_eyebrow' => trim((string) ($decoded['management_eyebrow'] ?? '')) ?: $defaults['management_eyebrow'],
            'management_heading' => trim((string) ($decoded['management_heading'] ?? '')) ?: $defaults['management_heading'],
            'management_body' => trim((string) ($decoded['management_body'] ?? '')) ?: $defaults['management_body'],
            'unique_heading' => trim((string) ($decoded['unique_heading'] ?? '')) ?: $defaults['unique_heading'],
            'unique_body' => trim((string) ($decoded['unique_body'] ?? '')) ?: $defaults['unique_body'],
            'unique_image_path' => $decoded['unique_image_path'] ?? $defaults['unique_image_path'],
            'commitment_heading' => trim((string) ($decoded['commitment_heading'] ?? '')) ?: $defaults['commitment_heading'],
            'commitment_body' => trim((string) ($decoded['commitment_body'] ?? '')) ?: $defaults['commitment_body'],
            'commitment_image_path' => $decoded['commitment_image_path'] ?? $defaults['commitment_image_path'],
            'vision_heading' => trim((string) ($decoded['vision_heading'] ?? '')) ?: $defaults['vision_heading'],
            'vision_body' => trim((string) ($decoded['vision_body'] ?? '')) ?: $defaults['vision_body'],
            'vision_image_path' => $decoded['vision_image_path'] ?? $defaults['vision_image_path'],
            'client_focus_heading' => trim((string) ($decoded['client_focus_heading'] ?? '')) ?: $defaults['client_focus_heading'],
            'client_focus_body' => trim((string) ($decoded['client_focus_body'] ?? '')) ?: $defaults['client_focus_body'],
            'pillars' => $pillars,
            'partner_desk_enabled' => array_key_exists('partner_desk_enabled', $decoded) ? (bool) $decoded['partner_desk_enabled'] : $defaults['partner_desk_enabled'],
            'partner_desk_heading' => trim((string) ($decoded['partner_desk_heading'] ?? '')) ?: $defaults['partner_desk_heading'],
            'partner_desk_body' => trim((string) ($decoded['partner_desk_body'] ?? '')) ?: $defaults['partner_desk_body'],
        ];
    }
}
