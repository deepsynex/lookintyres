{{-- Look In Tyres branded email (enquiry, dealer registration, account approved).
     Email-safe: tables + inline styles, brand red #DF0024, logo embedded (cid) when sent.
     Data: $preheader, $tag (top right), $eyebrow, $title, $subtitle, $rows [label => text | [text, url]],
           $messageLabel + $messageText (optional), $button [label, url] + $buttonNote (optional), $footer --}}
@php
    $red = '#DF0024';
    $ink = '#050B20';
    $body = '#3B3B3B';
    $rows ??= [];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background:#f2f2f4;font-family:Arial,Helvetica,sans-serif;color:{{ $body }};">
    <div style="display:none;max-height:0;overflow:hidden;">{{ $preheader ?? '' }}</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f2f2f4;">
        <tr>
            <td align="center" style="padding:28px 12px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.08);">
                    {{-- header --}}
                    <tr>
                        <td style="padding:22px 28px;background:#ffffff;border-bottom:4px solid {{ $red }};">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    {{-- logo embedded in the email (cid:) so it shows in every mail app; inline data in previews --}}
                                    <td><img src="{{ isset($message) ? $message->embed(public_path('images/logo.png')) : url('/images/logo.png') }}" alt="Look In Tyres" width="120" height="47" style="display:block;width:120px;height:auto;border:0;"></td>
                                    <td align="right" style="font-size:12px;color:#8a8a8a;">{{ $tag ?? '' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- title --}}
                    <tr>
                        <td style="padding:28px 28px 6px;background:#1a1a1a;">
                            <p style="margin:0;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#ffff00;font-weight:bold;">{{ $eyebrow ?? 'Look In Tyres' }}</p>
                            <h1 style="margin:8px 0 0;font-size:24px;line-height:1.3;color:#ffffff;">{{ $title }}</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 28px 26px;background:#1a1a1a;font-size:13px;color:#cdcdcd;">{{ $subtitle ?? '' }}</td>
                    </tr>

                    {{-- details --}}
                    @if ($rows)
                        <tr>
                            <td style="padding:26px 28px 6px;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:15px;">
                                    @foreach ($rows as $label => $value)
                                        @php [$text, $url] = is_array($value) ? $value : [$value, null]; @endphp
                                        <tr>
                                            <td style="padding:11px 0;border-bottom:1px solid #eeeeee;width:150px;color:#8a8a8a;font-size:13px;text-transform:uppercase;letter-spacing:1px;vertical-align:top;">{{ $label }}</td>
                                            <td style="padding:11px 0;border-bottom:1px solid #eeeeee;color:{{ $ink }};font-weight:bold;">
                                                @if ($url)
                                                    <a href="{{ $url }}" style="color:{{ $red }};text-decoration:none;">{{ $text }}</a>
                                                @else
                                                    {{ $text }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                    @endif

                    {{-- message --}}
                    @if (filled($messageText ?? null))
                        <tr>
                            <td style="padding:18px 28px 6px;">
                                <p style="margin:0 0 8px;color:#8a8a8a;font-size:13px;text-transform:uppercase;letter-spacing:1px;">{{ $messageLabel ?? 'Message' }}</p>
                                <div style="padding:16px 18px;background:#f7f7f8;border-left:4px solid {{ $red }};border-radius:8px;font-size:15px;line-height:1.6;color:{{ $ink }};white-space:pre-line;">{{ $messageText }}</div>
                            </td>
                        </tr>
                    @endif

                    {{-- button --}}
                    @if (! empty($button))
                        <tr>
                            <td align="left" style="padding:24px 28px 30px;">
                                <a href="{{ $button[1] }}" style="display:inline-block;padding:13px 26px;background:{{ $red }};color:#ffffff;text-decoration:none;border-radius:999px;font-weight:bold;font-size:15px;">{{ $button[0] }}</a>
                                @if (filled($buttonNote ?? null))
                                    <p style="margin:12px 0 0;font-size:12px;color:#8a8a8a;">{{ $buttonNote }}</p>
                                @endif
                            </td>
                        </tr>
                    @else
                        <tr><td style="height:20px;font-size:0;line-height:0;">&nbsp;</td></tr>
                    @endif

                    {{-- footer --}}
                    <tr>
                        <td style="padding:16px 28px;background:#000000;font-size:12px;color:#9a9a9a;">{{ $footer ?? 'Look In Tyres' }}</td>
                    </tr>
                    <tr><td style="height:6px;background:{{ $red }};font-size:0;line-height:0;">&nbsp;</td></tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
