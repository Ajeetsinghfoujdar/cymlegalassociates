<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f4f6;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;-webkit-font-smoothing:antialiased;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f3f4f6;padding:28px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="640" cellspacing="0" cellpadding="0" style="max-width:640px;width:100%;background-color:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 6px 24px rgba(15,23,42,0.08);">
                <!-- Gold Top Bar -->
                <tr>
                    <td style="height:5px;background:linear-gradient(90deg,#b48617 0%,#e7c866 50%,#b48617 100%);background-color:#c9a227;font-size:1px;line-height:1px;">&nbsp;</td>
                </tr>

                <!-- Navy Executive Header with Official Logo -->
                <tr>
                    <td style="background-color:#0f172a;padding:22px 28px;border-bottom:3px solid #c9a227;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                                <td align="left" valign="middle" style="padding-right:12px;">
                                    @if(!empty($logoUrl))
                                        <a href="{{ $websiteUrl ?? url('/') }}" target="_blank" style="text-decoration:none;display:inline-block;">
                                            <img src="{{ $logoUrl }}" alt="CYM Legal Associates — Chavda • Yagnik • Modi" style="max-height:62px;max-width:230px;width:auto;height:auto;display:block;border:0;">
                                        </a>
                                    @else
                                        <a href="{{ $websiteUrl ?? url('/') }}" target="_blank" style="text-decoration:none;">
                                            <div style="font-size:24px;font-weight:700;color:#ffffff;letter-spacing:2px;font-family:Georgia,serif;">C | Y | M</div>
                                            <div style="font-size:10px;letter-spacing:2.4px;color:#e7c866;margin-top:3px;font-weight:600;">LEGAL ASSOCIATES</div>
                                        </a>
                                    @endif
                                </td>
                                <td align="right" valign="middle">
                                    <div style="font-size:10px;letter-spacing:1.6px;text-transform:uppercase;color:#e7c866;font-weight:700;">
                                        CHAVDA • YAGNIK • MODI
                                    </div>
                                    <div style="font-size:11px;color:#cbd5e1;margin-top:4px;">
                                        <a href="{{ $websiteUrl ?? url('/') }}" target="_blank" style="color:#cbd5e1;text-decoration:none;">{{ parse_url($websiteUrl ?? url('/'), PHP_URL_HOST) ?: 'cymlegalassociates.com' }}</a>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Subject Heading Banner -->
                <tr>
                    <td style="padding:26px 28px 14px 28px;border-bottom:1px solid #f1f5f9;">
                        <div style="display:inline-block;background-color:#faf8f3;border:1px solid #e7dec6;color:#9a7414;font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;padding:4px 10px;border-radius:999px;margin-bottom:10px;">
                            Official Communication
                        </div>
                        <h1 style="margin:0;font-size:20px;line-height:1.35;color:#0f172a;font-weight:700;">
                            {{ $subjectLine }}
                        </h1>
                    </td>
                </tr>

                <!-- Formatted Body & Executive Summary Cards -->
                <tr>
                    <td style="padding:20px 28px 12px 28px;font-size:14.5px;line-height:1.7;color:#334155;">
                        @if(!empty($blocks))
                            @foreach($blocks as $block)
                                @if(($block['type'] ?? 'text') === 'summary')
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:8px 0 18px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-left:4px solid #c9a227;border-radius:8px;overflow:hidden;">
                                        @foreach($block['rows'] as $row)
                                            <tr>
                                                <td width="38%" valign="top" style="padding:9px 14px;border-bottom:1px solid #e2e8f0;font-size:12.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.4px;background-color:#f1f5f9;">
                                                    {{ $row['label'] }}
                                                </td>
                                                <td width="62%" valign="top" style="padding:9px 14px;border-bottom:1px solid #e2e8f0;font-size:13.5px;font-weight:600;color:#0f172a;">
                                                    {!! $row['value_html'] !!}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <p style="margin:0 0 14px 0;">{!! $block['html'] !!}</p>
                                @endif
                            @endforeach
                        @else
                            @foreach($paragraphs as $paragraph)
                                <p style="margin:0 0 14px 0;">{!! nl2br(e($paragraph)) !!}</p>
                            @endforeach
                        @endif
                    </td>
                </tr>

                <!-- Complete Direct Contact & All Quick Links Section -->
                <tr>
                    <td style="padding:6px 28px 26px 28px;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#faf8f3;border:1px solid #e7dec6;border-radius:12px;">
                            <tr>
                                <td style="padding:20px 22px;">
                                    <div style="font-size:13px;font-weight:700;color:#0f172a;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:6px;">
                                        Direct Contact &amp; Quick Portal Links
                                    </div>
                                    <p style="margin:0 0 16px 0;font-size:13px;color:#475569;line-height:1.55;">
                                        Connect immediately with CYM Legal Associates via WhatsApp, phone, email, or our secure online portals below:
                                    </p>

                                    @if(!empty($whatsappUrl))
                                        <table role="presentation" cellspacing="0" cellpadding="0" style="margin-bottom:16px;">
                                            <tr>
                                                <td style="padding-right:10px;padding-bottom:8px;">
                                                    <a href="{{ $whatsappUrl }}" target="_blank" style="display:inline-block;background-color:#16a34a;color:#ffffff;text-decoration:none;font-weight:700;font-size:13.5px;padding:11px 20px;border-radius:8px;">
                                                        Chat with Us on WhatsApp →
                                                    </a>
                                                </td>
                                                <td style="padding-bottom:8px;">
                                                    <a href="{{ $enquiryUrl ?? url('/enquiry') }}" target="_blank" style="display:inline-block;background-color:#0f172a;color:#e7c866;text-decoration:none;font-weight:700;font-size:13.5px;padding:11px 20px;border-radius:8px;">
                                                        Submit Online Enquiry
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    @endif

                                    <!-- All Contact URLs Table -->
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#ffffff;border:1px solid #e7dec6;border-radius:8px;font-size:12.5px;line-height:1.55;">
                                        @if(!empty($whatsappRawUrl ?: $whatsappUrl))
                                            <tr>
                                                <td width="34%" style="padding:8px 12px;border-bottom:1px solid #f1ece0;font-weight:700;color:#0f172a;">WhatsApp URL</td>
                                                <td style="padding:8px 12px;border-bottom:1px solid #f1ece0;">
                                                    <a href="{{ $whatsappUrl }}" target="_blank" style="color:#15803d;font-weight:600;text-decoration:underline;word-break:break-all;">{{ $whatsappRawUrl ?: $whatsappUrl }}</a>
                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td width="34%" style="padding:8px 12px;border-bottom:1px solid #f1ece0;font-weight:700;color:#0f172a;">Phone / Helpline</td>
                                            <td style="padding:8px 12px;border-bottom:1px solid #f1ece0;">
                                                <a href="tel:{{ $phoneHref ?? preg_replace('/[^0-9+]/', '', $firmPhone) }}" style="color:#0f172a;font-weight:600;text-decoration:none;">{{ $firmPhone }}</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="34%" style="padding:8px 12px;border-bottom:1px solid #f1ece0;font-weight:700;color:#0f172a;">Official Email</td>
                                            <td style="padding:8px 12px;border-bottom:1px solid #f1ece0;">
                                                <a href="mailto:{{ $firmEmail }}" style="color:#0f172a;font-weight:600;text-decoration:underline;word-break:break-all;">{{ $firmEmail }}</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="34%" style="padding:8px 12px;border-bottom:1px solid #f1ece0;font-weight:700;color:#0f172a;">Website URL</td>
                                            <td style="padding:8px 12px;border-bottom:1px solid #f1ece0;">
                                                <a href="{{ $websiteUrl ?? url('/') }}" target="_blank" style="color:#0f172a;font-weight:600;text-decoration:underline;word-break:break-all;">{{ $websiteUrl ?? url('/') }}</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="34%" style="padding:8px 12px;border-bottom:1px solid #f1ece0;font-weight:700;color:#0f172a;">Contact Page URL</td>
                                            <td style="padding:8px 12px;border-bottom:1px solid #f1ece0;">
                                                <a href="{{ $contactUrl ?? url('/contact-us') }}" target="_blank" style="color:#0f172a;font-weight:600;text-decoration:underline;word-break:break-all;">{{ $contactUrl ?? url('/contact-us') }}</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="34%" style="padding:8px 12px;border-bottom:1px solid #f1ece0;font-weight:700;color:#0f172a;">Consultation URL</td>
                                            <td style="padding:8px 12px;border-bottom:1px solid #f1ece0;">
                                                <a href="{{ $enquiryUrl ?? url('/enquiry') }}" target="_blank" style="color:#0f172a;font-weight:600;text-decoration:underline;word-break:break-all;">{{ $enquiryUrl ?? url('/enquiry') }}</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="34%" style="padding:8px 12px;border-bottom:1px solid #f1ece0;font-weight:700;color:#0f172a;">Client Portal Login</td>
                                            <td style="padding:8px 12px;border-bottom:1px solid #f1ece0;">
                                                <a href="{{ $clientLoginUrl ?? url('/client-login') }}" target="_blank" style="color:#0f172a;font-weight:600;text-decoration:underline;word-break:break-all;">{{ $clientLoginUrl ?? url('/client-login') }}</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="34%" style="padding:8px 12px;font-weight:700;color:#0f172a;">Advocate Portal Login</td>
                                            <td style="padding:8px 12px;">
                                                <a href="{{ $lawyerLoginUrl ?? url('/lawyer-login') }}" target="_blank" style="color:#0f172a;font-weight:600;text-decoration:underline;word-break:break-all;">{{ $lawyerLoginUrl ?? url('/lawyer-login') }}</a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Executive Navy Footer -->
                <tr>
                    <td style="background-color:#0f172a;color:#cbd5e1;padding:22px 28px;font-size:12px;line-height:1.65;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="padding-bottom:10px;border-bottom:1px solid #1e293b;">
                                    <div style="color:#ffffff;font-weight:700;font-size:13.5px;">
                                        CYM Legal Associates — Chavda • Yagnik • Modi
                                    </div>
                                    <div style="color:#e7c866;font-size:11px;margin-top:2px;">
                                        Domestic Legal Assistance • NRI Documentation • International Immigration Coordination
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding-top:10px;color:#94a3b8;font-size:11.5px;">
                                    <strong style="color:#e7c866;">Office 1:</strong> {{ $office1 }}
                                    @if(!empty($office2))
                                        <br><strong style="color:#e7c866;">Office 2:</strong> {{ $office2 }}
                                    @endif
                                </td>
                            </tr>
                            @if(!empty($socialLinks))
                                <tr>
                                    <td style="padding-top:10px;font-size:11.5px;">
                                        <span style="color:#cbd5e1;font-weight:600;">Follow Us:</span>
                                        @foreach($socialLinks as $network => $socialUrl)
                                            &nbsp;<a href="{{ $socialUrl }}" target="_blank" style="color:#e7c866;text-decoration:underline;text-transform:capitalize;">{{ $network }}</a>@if(!$loop->last)&nbsp;•@endif
                                        @endforeach
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <td style="padding-top:12px;font-size:10.5px;color:#64748b;line-height:1.5;">
                                    Confidentiality Notice: This automated message is issued by CYM Legal Associates for the intended recipient only. Please do not share confidential portal credentials or legal case references with unauthorized parties.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
