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
    public function renderTemplate(string $templateKey, array $variables = [], string $channel = 'email'): array
    {
        $template = MessageTemplate::where('key', $templateKey)->where('is_active', true)->first();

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

            Mail::raw($body, function ($message) use ($toEmail, $recipientName, $subject, $fromAddress, $fromName) {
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
        $providerMessageId = null;
        $providerResponse = 'WhatsApp Cloud API credentials not enabled; logged in sandbox mode.';

        if ($enabled && $phoneId && $token) {
            try {
                $endpoint = rtrim((string) config('services.whatsapp.api_url'), '/') . "/{$phoneId}/messages";
                $payload = [
                    'messaging_product' => 'whatsapp',
                    'to' => $normalized,
                    'type' => 'text',
                    'text' => ['body' => $messageBody],
                ];

                $response = Http::withToken($token)->timeout(15)->post($endpoint, $payload);
                if ($response->successful()) {
                    $status = 'sent';
                    $providerMessageId = $response->json('messages.0.id');
                    $providerResponse = $response->body();
                } else {
                    $status = 'failed';
                    $providerResponse = $response->body();
                }
            } catch (Throwable $e) {
                $status = 'failed';
                $providerResponse = $e->getMessage();
            }
        }

        return WhatsappLog::create([
            'recipient_number' => $toNumber,
            'recipient_name' => $recipientName,
            'template_name' => $templateName,
            'message_body' => $messageBody,
            'dedup_key' => $dedupKey,
            'provider_message_id' => $providerMessageId,
            'status' => $status,
            'provider_response' => $providerResponse,
            'related_type' => $related ? get_class($related) : null,
            'related_id' => $related?->getKey(),
            'sent_at' => now(),
        ]);
    }
}
