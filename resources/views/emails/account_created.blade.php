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
        <h2 class="header">Welcome, {{ $user->name }}!</h2>

        <p>Your account has been successfully created. Below are your account details:</p>

        <div class="details">
            <p><strong>Name:</strong> {{ $user->name ?? null }}</p>
            <p><strong>Organisation Name:</strong> {{ $user->organisation_name ?? null }}</p>
            <p><strong>Username:</strong> {{ $user->username ?? null }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? null }}</p>
            <p><strong>Phone Number:</strong> {{ $user->number }}</p>
            <p><strong>Password:</strong> {{ $user->password_confirmation ?? null }}</p>
        </div>

        <p>You can now log in to your dashboard and begin using your account.</p>

        <a href="{{ route('home_Index') }}" class="btn">Go to Website</a>

        <div class="footer">
            <p>Thank you,<br>{{ App\Models\WebsiteInfo::first()->website_name }} Team</p>
        </div>
    </div>
</body>

</html>
