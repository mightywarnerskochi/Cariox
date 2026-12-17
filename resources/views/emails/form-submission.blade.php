@php
    $s = $submission;
    $phoneDigits = preg_replace('/[^0-9+]/', '', (string) $s->phone);
    $details = array_filter([
        'Email' => $s->email,
        'Phone' => $s->phone,
        'Company' => $s->company,
        'Product / Service' => $s->product_name,
    ], fn ($v) => filled($v));
    $received = optional($s->created_at)->format('d M Y, h:i A');
    $font = "font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;";
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>New {{ $formLabel }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f8; {{ $font }}">

    {{-- Inbox preview text --}}
    <div style="display: none; max-height: 0; overflow: hidden; opacity: 0;">
        {{ $s->name }}{{ $s->product_name ? ' · ' . $s->product_name : '' }}{{ $s->message ? ' — ' . \Illuminate\Support\Str::limit($s->message, 90) : '' }}
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f3f4f8" style="background-color: #f3f4f8;">
        <tr>
            <td align="center" style="padding: 32px 12px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 24px rgba(30, 41, 59, 0.08);">

                    {{-- Brand gradient bar --}}
                    <tr>
                        <td height="6" bgcolor="#F14448" style="height: 6px; line-height: 6px; font-size: 0; background-color: #F14448; background-image: linear-gradient(90deg, #FEB109 0%, #F14448 52.4%, #5B47C9 100%);">&nbsp;</td>
                    </tr>

                    {{-- Logo --}}
                    <tr>
                        <td align="center" style="padding: 28px 32px 8px;">
                            @if ($logoPath)
                                <img src="{{ $message->embed($logoPath) }}" alt="{{ $companyName }}" width="170" style="display: block; width: 170px; max-width: 170px; height: auto; border: 0;">
                            @else
                                <span style="font-size: 24px; font-weight: 700; color: #1e293b; {{ $font }}">{{ $companyName }}</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Heading --}}
                    <tr>
                        <td align="center" style="padding: 16px 32px 4px;">
                            <span style="display: inline-block; padding: 5px 14px; border-radius: 999px; background-color: #efedfb; color: #5B47C9; font-size: 12px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; {{ $font }}">{{ $formLabel }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding: 12px 32px 0;">
                            <h1 style="margin: 0; font-size: 22px; line-height: 30px; font-weight: 700; color: #1e293b; {{ $font }}">{{ $s->name }} sent you a new enquiry</h1>
                            @if ($received)
                                <p style="margin: 6px 0 0; font-size: 13px; color: #94a3b8; {{ $font }}">{{ $received }}</p>
                            @endif
                        </td>
                    </tr>

                    {{-- Details --}}
                    <tr>
                        <td style="padding: 28px 32px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border: 1px solid #e8eaf0; border-radius: 10px; border-collapse: separate; overflow: hidden;">
                                <tr>
                                    <td colspan="2" style="padding: 12px 18px; background-color: #f8f9fc; border-bottom: 1px solid #e8eaf0; font-size: 12px; font-weight: 700; color: #64748b; letter-spacing: 0.6px; text-transform: uppercase; {{ $font }}">Customer details</td>
                                </tr>
                                <tr>
                                    <td width="38%" style="padding: 12px 18px; font-size: 14px; color: #64748b; border-bottom: 1px solid #f1f2f6; vertical-align: top; {{ $font }}">Name</td>
                                    <td style="padding: 12px 18px; font-size: 14px; color: #1e293b; font-weight: 600; border-bottom: 1px solid #f1f2f6; word-break: break-word; {{ $font }}">{{ $s->name }}</td>
                                </tr>
                                @foreach ($details as $label => $value)
                                    <tr>
                                        <td width="38%" style="padding: 12px 18px; font-size: 14px; color: #64748b; {{ $loop->last ? '' : 'border-bottom: 1px solid #f1f2f6;' }} vertical-align: top; {{ $font }}">{{ $label }}</td>
                                        <td style="padding: 12px 18px; font-size: 14px; color: #1e293b; {{ $loop->last ? '' : 'border-bottom: 1px solid #f1f2f6;' }} word-break: break-word; {{ $font }}">
                                            @if ($label === 'Email')
                                                <a href="mailto:{{ $value }}" style="color: #5B47C9; text-decoration: none;">{{ $value }}</a>
                                            @elseif ($label === 'Phone' && $phoneDigits)
                                                <a href="tel:{{ $phoneDigits }}" style="color: #5B47C9; text-decoration: none;">{{ $value }}</a>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>

                    {{-- Message --}}
                    @if (filled($s->message))
                        <tr>
                            <td style="padding: 20px 32px 0;">
                                <p style="margin: 0 0 8px; font-size: 12px; font-weight: 700; color: #64748b; letter-spacing: 0.6px; text-transform: uppercase; {{ $font }}">Message</p>
                                <div style="padding: 16px 18px; background-color: #faf9ff; border-left: 4px solid #5B47C9; border-radius: 6px; font-size: 15px; line-height: 23px; color: #334155; white-space: pre-line; word-break: break-word; {{ $font }}">{{ $s->message }}</div>
                            </td>
                        </tr>
                    @endif

                    {{-- Actions --}}
                    <tr>
                        <td align="center" style="padding: 28px 32px 8px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    @if (filter_var($s->email, FILTER_VALIDATE_EMAIL))
                                        <td style="padding: 4px;">
                                            <a href="mailto:{{ $s->email }}?subject={{ rawurlencode('Re: Your enquiry to ' . $companyName) }}" style="display: inline-block; padding: 12px 22px; border-radius: 8px; background-color: #5B47C9; color: #ffffff; font-size: 14px; font-weight: 600; text-decoration: none; {{ $font }}">Reply to {{ \Illuminate\Support\Str::before($s->name, ' ') ?: 'customer' }}</a>
                                        </td>
                                    @endif
                                    @if ($phoneDigits)
                                        <td style="padding: 4px;">
                                            <a href="tel:{{ $phoneDigits }}" style="display: inline-block; padding: 11px 21px; border-radius: 8px; border: 1px solid #d6d3f0; background-color: #ffffff; color: #5B47C9; font-size: 14px; font-weight: 600; text-decoration: none; {{ $font }}">Call</a>
                                        </td>
                                    @endif
                                    @if ($adminUrl)
                                        <td style="padding: 4px;">
                                            <a href="{{ $adminUrl }}" style="display: inline-block; padding: 11px 21px; border-radius: 8px; border: 1px solid #d6d3f0; background-color: #ffffff; color: #5B47C9; font-size: 14px; font-weight: 600; text-decoration: none; {{ $font }}">View in admin</a>
                                        </td>
                                    @endif
                                </tr>
                            </table>
                        </td>
                    </tr>

                    @if (filled($s->page_url))
                        <tr>
                            <td align="center" style="padding: 8px 32px 0; font-size: 12px; color: #94a3b8; word-break: break-all; {{ $font }}">
                                Sent from <a href="{{ $s->page_url }}" style="color: #94a3b8; text-decoration: underline;">{{ $s->page_url }}</a>
                            </td>
                        </tr>
                    @endif

                    {{-- Footer --}}
                    <tr>
                        <td style="padding: 28px 32px 0;">
                            <div style="height: 1px; line-height: 1px; font-size: 0; background-color: #eef0f4;">&nbsp;</div>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding: 20px 32px 28px; font-size: 12px; line-height: 19px; color: #94a3b8; {{ $font }}">
                            <strong style="color: #64748b;">{{ $companyName }}</strong>
                            @if ($settings?->official_email || $settings?->official_phone)
                                <br>
                                {{ $settings->official_email }}{{ $settings->official_email && $settings->official_phone ? '  ·  ' : '' }}{{ $settings->official_phone }}
                            @endif
                            <br>
                            You're receiving this because your address is set under Site Information → Form Notification Email(s).
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>
</html>
