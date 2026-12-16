<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New enquiry</title>
</head>
<body style="margin: 0; padding: 24px; background: #f4f4f7; font-family: Arial, Helvetica, sans-serif; color: #1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden;">
        <tr>
            <td style="background: #4b2382; color: #ffffff; padding: 16px 24px; font-size: 18px; font-weight: bold;">
                New website enquiry
            </td>
        </tr>
        <tr>
            <td style="padding: 24px;">
                @php
                    $rows = [
                        'Name' => $submission->name,
                        'Email' => $submission->email,
                        'Phone' => $submission->phone,
                        'Company' => $submission->company,
                        'Product / Service' => $submission->product_name,
                        'Form' => $submission->page_source ? str_replace('_', ' ', $submission->page_source) : null,
                        'Page' => $submission->page_url,
                        'Received' => optional($submission->created_at)->format('d M Y, h:i A'),
                    ];
                @endphp
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px;">
                    @foreach ($rows as $label => $value)
                        @if (filled($value))
                            <tr>
                                <td style="padding: 6px 12px 6px 0; color: #64748b; white-space: nowrap; vertical-align: top; width: 140px;">{{ $label }}</td>
                                <td style="padding: 6px 0; word-break: break-word;">{{ $value }}</td>
                            </tr>
                        @endif
                    @endforeach
                </table>

                @if (filled($submission->message))
                    <div style="margin-top: 16px; padding: 12px 16px; background: #f8fafc; border-left: 3px solid #4b2382; font-size: 14px; white-space: pre-line;">{{ $submission->message }}</div>
                @endif

                <p style="margin: 24px 0 0; font-size: 12px; color: #94a3b8;">
                    Reply to this email to answer the customer directly. All submissions are also listed under Form Data in the admin panel.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
