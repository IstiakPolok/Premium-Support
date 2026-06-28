<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Account Created</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .header {
            /* text-align: center; */
            color: #000000;
        }

        .details {
            margin-top: 20px;
            line-height: 1.6;
        }

        .details strong {
            display: inline-block;
            width: 120px;
        }

        .btn {
            margin-top: 30px;
            display: inline-block;
            background-color: #000000;
            color: #fff !important;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
        }

        .footer {
            margin-top: 30px;
            font-size: 14px;
            color: #888;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <h2 class="header">Hello {{ $lolRequest->user->name }},</h2>

        <p>Your LOL Request (Order No: SGJTT{{ $lolRequest->order_no }}) has been approved.</p>
        <p>We’ve attached your documents below:</p>

        <ul>
            <li>Guest PDF</li>
            <li>Itinerary PDF</li>
            <li>Undertaking Form</li>
            <li>Money Receipt</li>
        </ul>

        <a href="{{ route('home_Index') }}" class="btn">Go to Website</a>

        <div class="footer">
            <p>Thank you,<br>{{ App\Models\WebsiteInfo::first()->website_name }} Team</p>
        </div>
    </div>
</body>

</html>
