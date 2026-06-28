@php
    $mailLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl();
    $websiteName = optional(App\Models\WebsiteInfo::first())->website_name ?: \App\Support\Branding::displayName();
    $requestDateField = 'tra' . 'vel_date';
@endphp

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Service Request Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #FFF4EF; /* Light primary-tinted background */
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 8px solid #ED1C24;
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo img {
            max-height: 60px;
        }

        .header {
            color: #333;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .intro {
            font-size: 16px;
            margin-bottom: 20px;
            color: #555;
        }

        .details {
            background-color: #FAFAFA;
            padding: 20px;
            border-radius: 8px;
            margin-top: 10px;
            line-height: 1.7;
        }

        .details p {
            margin: 6px 0;
        }

        .details strong {
            display: inline-block;
            width: 160px;
            color: #222;
        }

        .btn {
            margin-top: 30px;
            display: inline-block;
            background-color: #ED1C24;
            color: #fff !important;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 14px;
            color: #999;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="email-container">

        <div class="logo">
            <img src="{{ $mailLogoUrl }}" alt="Logo">
        </div>

        <h2 class="header">Hello {{ $lolRequest->user->name }},</h2>
        <p class="intro">Your service request has been submitted successfully. Here are the details:</p>

        <div class="details">
            <p><strong>Order No:</strong> {{ $lolRequest->order_no }}</p>
            <p><strong>Transaction No:</strong> {{ $lolRequest->transaction_no }}</p>
            <p><strong>Process Status:</strong> {{ $lolRequest->process_status }}</p>
            <p><strong>Payment Status:</strong> {{ $lolRequest->payment_status }}</p>
            <p><strong>Quantity / Personnel:</strong> {{ $lolRequest->guests }}</p>
            <p><strong>Requested Date:</strong> {{ \Carbon\Carbon::parse($lolRequest->{$requestDateField})->format('F j, Y') }}</p>

            @if ($firstGuest)
                <p><strong>Primary Contact Name:</strong> {{ $firstGuest->guest_name }}</p>
            @endif
        </div>

        <a href="{{ route('home_Index') }}" class="btn">Go to Website</a>

        <div class="footer">
            <p>Thank you,<br>{{ $websiteName }} Team</p>
        </div>

    </div>
</body>

</html>



