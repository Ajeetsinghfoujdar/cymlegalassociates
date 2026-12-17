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
            'facebook' => 'social_facebook',
            'instagram' => 'social_instagram',
            'youtube' => 'social_youtube',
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
        $defaults = [
            ['value' => '37+', 'label' => 'Dedicated Legal & Immigration Service Pages'],
            ['value' => '7 Jurisdictions', 'label' => 'India, Portugal, Europe, UK, USA, Canada, Australia'],
            ['value' => '100%', 'label' => 'Private Document Storage & Audit Logging'],
            ['value' => '24/7 Portal', 'label' => 'Client & Lawyer Case Tracking'],
        ];

        $raw = static::getValue('home_stats_json');
        if (! $raw) {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded) || count($decoded) === 0) {
            return $defaults;
        }

        return array_values(array_map(function ($item, $idx) use ($defaults) {
            $fallback = $defaults[$idx] ?? ['value' => '', 'label' => ''];
            return [
                'value' => trim((string) ($item['value'] ?? $fallback['value'])),
                'label' => trim((string) ($item['label'] ?? $fallback['label'])),
            ];
        }, $decoded, array_keys($decoded)));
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

        $raw = static::getValue('home_international_json');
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
            'countries' => ! empty($decoded['countries']) && is_array($decoded['countries']) ? $decoded['countries'] : $defaults['countries'],
        ];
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
}
