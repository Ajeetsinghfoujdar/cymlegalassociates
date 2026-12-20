<?php

namespace App\Services;

use App\Models\EmailLog;
use App\Models\MessageTemplate;
use App\Models\SiteSetting;
use App\Models\WhatsappLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CommunicationService
{
    public static function firmWhatsappUrl(?string $prefilledText = null): string
    {
        $digits = preg_replace('/[^0-9]/', '', SiteSetting::firmWhatsapp());
        if ($digits === '') {
            return '';
        }

        $url = 'https://wa.me/' . $digits;
        if ($prefilledText !== null && trim($prefilledText) !== '') {
            $url .= '?text=' . rawurlencode(trim($prefilledText));
        }

        return $url;
    }

    public function renderTemplate(string $templateKey, array $variables = [], string $channel = 'email'): array
    {
        $template = MessageTemplate::where('key', $templateKey)->where('is_active', true)->first();

        $variables = array_merge([
            'whatsapp_url' => static::firmWhatsappUrl(),
            'firm_phone' => SiteSetting::firmPhone(),
            'firm_email' => SiteSetting::firmEmail(),
            'firm_name' => config('cyd.name', 'CYM Legal Associates'),
            'website_url' => url('/'),
            'contact_url' => route('contact'),
            'enquiry_url' => route('enquiry.create'),
            'client_login_url' => route('signin'),
            'lawyer_login_url' => route('signin'),
            'signup_url' => route('signup'),
        ], $variables);

        $replace = function (?string $text) use ($variables): string {
            if (! $text) {
                return '';
            }
            foreach ($variables as $key => $value) {
                $text = str_replace('{{' . $key . '}}', (string) ($value ?? ''), $text);
            }
            return $text;
        };

        if (! $template) {
            return [
                'subject' => $variables['subject'] ?? 'CYM Legal Associates Notification',
                'email_body' => $variables['message'] ?? '',
                'whatsapp_template' => null,
                'whatsapp_body' => $variables['message'] ?? '',
            ];
        }

        return [
            'subject' => $replace($template->email_subject),
            'email_body' => $replace($template->email_body),
            'whatsapp_template' => $template->whatsapp_template_name,
            'whatsapp_body' => $replace($template->whatsapp_body),
        ];
    }

    public function renderBrandedEmailHtml(string $subject, string $body): string
    {
        $darkLogo = SiteSetting::getValue('firm_logo_dark');
        $lightLogo = SiteSetting::getValue('firm_logo_light');
        $logoUrl = SiteSetting::mediaUrl($darkLogo ?: $lightLogo);
        if ($logoUrl && ! str_starts_with($logoUrl, 'http://') && ! str_starts_with($logoUrl, 'https://')) {
            $logoUrl = url($logoUrl);
        } elseif (! $logoUrl && file_exists(public_path('apple-touch-icon.png'))) {
            $logoUrl = asset('apple-touch-icon.png');
        }

        $rawBlocks = array_values(array_filter(
            preg_split("/\r\n\r\n|\n\n/", trim($body)) ?: [$body],
            fn ($p) => trim($p) !== ''
        ));
        if (empty($rawBlocks)) {
            $rawBlocks = [$body];
        }

        $formatInlineLinks = static function (string $line): string {
            $escaped = e($line);

            return (string) preg_replace_callback(
                '/(https?:\/\/[^\s<]+)/i',
                static fn (array $m) => '<a href="' . $m[1] . '" target="_blank" style="color:#0f172a;font-weight:600;text-decoration:underline;word-break:break-all;">' . $m[1] . '</a>',
                $escaped
            );
        };

        $blocks = [];
        foreach ($rawBlocks as $block) {
            $lines = array_values(array_filter(
                preg_split("/\r\n|\n/", trim($block)) ?: [$block],
                fn ($l) => trim($l) !== ''
            ));

            $kvPairs = [];
            $allLinesAreKv = count($lines) >= 2;
            foreach ($lines as $line) {
                if (preg_match('/^([A-Za-z0-9 \/\.\(\)#&-]{2,42}):\s+(.+)$/', trim($line), $m) && ! preg_match('/^https?$/i', $m[1])) {
                    $kvPairs[] = [
                        'label' => trim($m[1]),
                        'value_html' => $formatInlineLinks(trim($m[2])),
                    ];
                } else {
                    $allLinesAreKv = false;
                    break;
                }
            }

            if ($allLinesAreKv && ! empty($kvPairs)) {
                $blocks[] = [
                    'type' => 'summary',
                    'rows' => $kvPairs,
                ];
            } else {
                $linesHtml = array_map($formatInlineLinks, $lines);
                $blocks[] = [
                    'type' => 'text',
                    'html' => implode('<br>', $linesHtml),
                ];
            }
        }

        $firmWhatsapp = SiteSetting::firmWhatsapp();
        $firmPhone = SiteSetting::firmPhone();
        $phoneHref = preg_replace('/[^0-9+]/', '', $firmPhone);

        return view('emails.cym-branded', [
            'subjectLine' => $subject,
            'blocks' => $blocks,
            'paragraphs' => $rawBlocks,
            'logoUrl' => $logoUrl,
            'whatsappUrl' => static::firmWhatsappUrl('Hello CYM Legal Associates, I would like to connect regarding my email.'),
            'whatsappRawUrl' => static::firmWhatsappUrl(),
            'firmWhatsapp' => $firmWhatsapp,
            'firmPhone' => $firmPhone,
            'phoneHref' => $phoneHref,
            'firmEmail' => SiteSetting::firmEmail(),
            'websiteUrl' => url('/'),
            'contactUrl' => route('contact'),
            'enquiryUrl' => route('enquiry.create'),
            'signInUrl' => route('signin'),
            'signUpUrl' => route('signup'),
            'office1' => SiteSetting::firmAddress(),
            'office2' => SiteSetting::firmAddress2(),
            'socialLinks' => SiteSetting::socialLinks(),
        ])->render();
    }

    public function sendEmail(
        string $toEmail,
        string $subject,
        string $body,
        ?string $recipientName = null,
        ?string $templateKey = null,
        ?string $dedupKey = null,
        ?Model $related = null
    ): EmailLog {
        if ($dedupKey && EmailLog::where('dedup_key', $dedupKey)->where('status', 'sent')->exists()) {
            return EmailLog::where('dedup_key', $dedupKey)->first();
        }

        $status = 'sent';
        $error = null;

        try {
            $fromAddress = config('mail.from.address');
            if (! is_string($fromAddress) || trim($fromAddress) === '' || $fromAddress === 'hello@example.com') {
                $fromAddress = SiteSetting::firmEmail();
            }
            $fromName = config('cyd.name', 'CYM Legal Associates');
            $htmlBody = $this->renderBrandedEmailHtml($subject, $body);

            Mail::html($htmlBody, function ($message) use ($toEmail, $recipientName, $subject, $fromAddress, $fromName) {
                if (is_string($fromAddress) && trim($fromAddress) !== '') {
                    $message->from(trim($fromAddress), $fromName);
                }
                $message->to($toEmail, $recipientName)->subject($subject);
            });
        } catch (Throwable $e) {
            $status = 'logged_only';
            $error = $e->getMessage();
        }

        return EmailLog::create([
            'recipient_email' => $toEmail,
            'recipient_name' => $recipientName,
            'subject' => $subject,
            'body' => $body,
            'template_key' => $templateKey,
            'dedup_key' => $dedupKey,
            'status' => $status,
            'error_message' => $error,
            'related_type' => $related ? get_class($related) : null,
            'related_id' => $related?->getKey(),
            'sent_at' => now(),
        ]);
    }

    public function sendWhatsApp(
        string $toNumber,
        string $messageBody,
        ?string $recipientName = null,
        ?string $templateName = null,
        ?string $dedupKey = null,
        ?Model $related = null
    ): WhatsappLog {
        if ($dedupKey && WhatsappLog::where('dedup_key', $dedupKey)->whereIn('status', ['sent', 'delivered', 'simulated'])->exists()) {
            return WhatsappLog::where('dedup_key', $dedupKey)->first();
        }

        $normalized = preg_replace('/[^0-9]/', '', $toNumber);
        $enabled = (bool) config('services.whatsapp.enabled');
        $phoneId = config('services.whatsapp.phone_number_id');
        $token = config('services.whatsapp.access_token');

        $status = 'simulated';
        $providerId = null;
        $error = null;

        if ($enabled && $phoneId && $token && $normalized) {
            try {
                $response = Http::withToken($token)
                    ->post(rtrim(config('services.whatsapp.api_url'), '/') . "/{$phoneId}/messages", [
                        'messaging_product' => 'whatsapp',
                        'to' => $normalized,
                        'type' => 'text',
                        'text' => ['body' => $messageBody],
                    ]);

                if ($response->successful()) {
                    $status = 'sent';
                    $providerId = $response->json('messages.0.id');
                } else {
                    $status = 'failed';
                    $error = $response->body();
                }
            } catch (Throwable $e) {
                $status = 'failed';
                $error = $e->getMessage();
            }
        }

        return WhatsappLog::create([
            'recipient_number' => $toNumber,
            'recipient_name' => $recipientName,
            'template_name' => $templateName,
            'message_body' => $messageBody,
            'dedup_key' => $dedupKey,
            'provider_message_id' => $providerId,
            'status' => $status,
            'error_message' => $error,
            'related_type' => $related ? get_class($related) : null,
            'related_id' => $related?->getKey(),
            'sent_at' => now(),
        ]);
    }
}
