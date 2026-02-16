{{-- views/emails/custom.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }

        .email-header {
            text-align: center;
            padding: 30px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .email-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .email-content {
            padding: 30px 20px;
        }

        .email-content img {
            max-width: 100%;
            height: auto;
        }

        .email-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .email-content table td,
        .email-content table th {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .email-content table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .email-content a {
            color: #667eea;
            text-decoration: none;
        }

        .email-content a:hover {
            text-decoration: underline;
        }

        .email-footer {
            text-align: center;
            padding: 20px;
            background-color: #f8f9fa;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 14px;
        }

        .email-footer p {
            margin: 5px 0;
        }

        @media only screen and (max-width: 600px) {
            .email-wrapper {
                width: 100% !important;
            }

            .email-content {
                padding: 20px 15px !important;
            }

            .email-header {
                padding: 20px 15px !important;
            }
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-header">
            <h2>{{ config('mail.from.name') }}</h2>
        </div>

        <div class="email-content">
            @if ($recipientName)
                <p>Hello {{ $recipientName }},</p>
            @else
                <p>Hello,</p>
            @endif

            <div>
                {!! $bodyContent !!}
            </div>
        </div>

        <div class="email-footer">
            <p style="margin: 5px 0; font-weight: 600;">This email was sent via {{ config('app.name') }}</p>
            <p style="margin: 5px 0; font-size: 12px; color: #94a3b8;">
                © {{ date('Y') }} {{ config('mail.from.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>
