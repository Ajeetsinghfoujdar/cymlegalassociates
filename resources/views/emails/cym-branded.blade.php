<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f6;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f4f6;padding:28px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="620" cellspacing="0" cellpadding="0" style="max-width:620px;width:100%;background-color:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 4px 18px rgba(15,23,42,0.06);">
                <!-- Navy & Gold Header with Firm Logo -->
                <tr>
                    <td style="background-color:#0f172a;padding:24px 28px;border-bottom:4px solid #c9a227;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                                <td align="left" valign="middle">
                                    @if(!empty($logoUrl))
                                        <img src="{{ $logoUrl }}" alt="CYM Legal Associates" style="max-height:54px;width:auto;display:block;border-radius:6px;">
                                    @else
                                        <div style="font-size:22px;font-weight:700;color:#ffffff;letter-spacing:1.5px;">C | Y | M</div>
                                        <div style="font-size:10px;letter-spacing:2.2px;color:#e7c866;margin-top:2px;">LEGAL ASSOCIATES</div>
                                    @endif
                                </td>
                                <td align="right" valign="middle" style="font-size:11px;letter-spacing:1.4px;text-transform:uppercase;color:#e7c866;font-weight:600;">
                                    CHAVDA • YAGNIK • MODI
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Subject Banner -->
                <tr>
                    <td style="padding:26px 28px 10px 28px;">
                        <h1 style="margin:0;font-size:20px;line-height:1.35;color:#0f172a;font-weight:700;">
                            {{ $subjectLine }}
                        </h1>
                    </td>
                </tr>

                <!-- Message Body -->
                <tr>
                    <td style="padding:10px 28px 24px 28px;font-size:15px;line-height:1.7;color:#334155;">
                        @foreach($paragraphs as $paragraph)
                            <p style="margin:0 0 14px 0;">{!! nl2br(e($paragraph)) !!}</p>
                        @endforeach
                    </td>
                </tr>

                <!-- WhatsApp & Direct Contact Box -->
                <tr>
                    <td style="padding:0 28px 26px 28px;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#faf8f3;border:1px solid #e7dec6;border-radius:10px;">
                            <tr>
                                <td style="padding:18px 20px;">
                                    <div style="font-size:13px;font-weight:700;color:#0f172a;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:8px;">
                                        Need Immediate Assistance?
                                    </div>
                                    <p style="margin:0 0 14px 0;font-size:13px;color:#475569;line-height:1.55;">
                                        Connect directly with our legal coordination desk on WhatsApp or call us for case tracking and appointments.
                                    </p>
                                    @if(!empty($whatsappUrl))
                                        <a href="{{ $whatsappUrl }}" target="_blank" style="display:inline-block;background-color:#16a34a;color:#ffffff;text-decoration:none;font-weight:600;font-size:14px;padding:11px 22px;border-radius:8px;">
                                            Chat with Us on WhatsApp
                                        </a>
                                        <div style="margin-top:10px;font-size:12px;color:#64748b;">
                                            WhatsApp Link: <a href="{{ $whatsappUrl }}" target="_blank" style="color:#0f172a;text-decoration:underline;">{{ $whatsappUrl }}</a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background-color:#0f172a;color:#cbd5e1;padding:20px 28px;font-size:12px;line-height:1.6;">
                        <div style="color:#ffffff;font-weight:700;font-size:13px;margin-bottom:6px;">
                            CYM Legal Associates — Chavda • Yagnik • Modi
                        </div>
                        <div>
                            Tel: {{ $firmPhone }} &nbsp;|&nbsp; Email: <a href="mailto:{{ $firmEmail }}" style="color:#e7c866;text-decoration:none;">{{ $firmEmail }}</a> &nbsp;|&nbsp; Web: <a href="{{ url('/') }}" style="color:#e7c866;text-decoration:none;">{{ url('/') }}</a>
                        </div>
                        <div style="margin-top:6px;color:#94a3b8;">
                            <strong>Office 1:</strong> {{ $office1 }}
                            @if(!empty($office2))
                                <br><strong>Office 2:</strong> {{ $office2 }}
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
