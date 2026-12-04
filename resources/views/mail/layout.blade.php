<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }}</title>
    <style>
        :root { --km-green: #0f3d2e; --km-ink: #171c1f; --km-muted: #6b7280; --km-border: #e5e7eb; --km-surface: #ffffff; --km-page: #f6f6f4; }
        body { margin: 0; background: var(--km-page); color: var(--km-ink); font-family: Arial, Helvetica, sans-serif; line-height: 1.6; }
        .email-shell { width: 100%; padding: 40px 16px; }
        .email-card { width: 600px; max-width: 100%; margin: 0 auto; overflow: hidden; border: 1px solid var(--km-border); border-radius: 12px; background: var(--km-surface); }
        .email-brand { padding: 24px 20px 18px; text-align: center; }
        .email-brand img { display: inline-block; max-width: 180px; height: 36px; }
        .email-bar { height: 5px; background: var(--km-green); }
        .email-body { padding: 36px 40px; color: #374151; font-size: 15px; }
        .email-body h1, .email-body h2, .email-body h3 { color: var(--km-ink); line-height: 1.3; }
        .email-footer { padding: 20px 16px 0; color: var(--km-muted); font-size: 12px; text-align: center; }
        .email-footer a { color: var(--km-muted); }
        @media only screen and (max-width: 620px) { .email-shell { padding: 20px 12px; } .email-body { padding: 28px 22px; } }
    </style>
</head>
<body>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr><td class="email-shell">
            <table class="email-card" role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr><td class="email-brand"><img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}"></td></tr>
                <tr><td class="email-bar"></td></tr>
                <tr><td class="email-body">{!! $body !!}</td></tr>
            </table>
            <p class="email-footer">&copy; {{ now()->year }} {{ $brand['name'] }}. All rights reserved.</p>
        </td></tr>
    </table>
</body>
</html>
