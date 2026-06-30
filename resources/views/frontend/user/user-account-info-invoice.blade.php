<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @php
        $logo = App\Models\Logo::first();
        $currency = App\Models\Currency::first();
        $websiteInFo = App\Models\WebsiteInfo::first();
        $invoiceLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl($logo);
        $portalDisplayName = $websiteInFo->website_name ?? 'Premium Support Facility Management Company Ltd';
        $portalContactEmail = config('psfm.contact.email', $websiteInFo->email ?? 'info@premium-sa.com');
        $portalBackground = \App\Support\PsfmMedia::websiteHeroImage();
    @endphp
    <title>PSFM Portal Account Overview</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            /* background: #fff; */
            background: #ffffff url('{{ $portalBackground }}') no-repeat center center fixed;
            background-size: cover;
        }

        .invoice-container {
            margin: auto;
        }

        .text-center {
            text-align: center;
        }

        .logo {
            height: 60px;
            display: block;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #cac1f8;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #ED1C24;
            color: #fff
        }

        .detailsProject {
            line-height: 22px !important
        }

        .amount {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 12px;
        }

        .purchase-table tr td {
            padding: 8px 10px !important;
            font-size: 13px !important;
        }

        .invoice-details-table tr td {
            padding: 7px 10px !important;
            font-size: 12px !important;
            line-height: 21px !important;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="center">
            <a style="" href="/">
                <img src="{{ $invoiceLogoUrl }}" class="logo" alt="PSFM portal account logo">
            </a>
        </div>

        @if (($customInvoice->payment_status ?? null) == 1)
            <h1 class="text-center" style="margin-bottom: 3px;">
                {{-- PAYMENT --}}
                <span style="color: #ED1C24">PAYMENT PAID</span>
            </h1>
        @endif

        <h2 class="text-center" style="margin-bottom: 5px; margin-top: 5px;">
            Premium Support Facility Management Company Ltd
        </h2>
        <h1 class="text-center" style="margin-bottom: 5px; margin-top: 10px;color: #ED1C24; text-transform: uppe1rcase;">
           Portal Account Overview
        </h1>


        <table class="purchase-table" style="margin-top: 10px;">
            <tr>
                <th style="width: 30%">Account</th>
                <th style="width: 70%" class="amount">Details</th>
            </tr>

            <tr>
                <td>Name</td>
                <td class="amount">{{ $customInvoice->name ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Username</td>
                <td class="amount">{{ $customInvoice->username ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td class="amount">{{ $customInvoice->email ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Country</td>
                <td class="amount">{{ $customInvoice->country ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Address</td>
                <td class="amount">{{ $customInvoice->address ?? 'null' }}</td>
            </tr>
            <tr>
                <td>State</td>
                <td class="amount">{{ $customInvoice->state ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Post Code</td>
                <td class="amount">{{ $customInvoice->zipcode ?? 'null' }}</td>
            </tr>
            <tr>
                <td>City</td>
                <td class="amount">{{ $customInvoice->city ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Refer Code</td>
                <td class="amount">{{ $customInvoice->refer_code ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Account Status</td>
                <td class="amount">{{ $customInvoice->status ?? 'null' }}</td>
            </tr>
            <tr>
                <td>Registration Date</td>
                <td class="amount">{{ $customInvoice->created_at ?? 'null' }}</td>
            </tr>
        </table>
        {{-- {!! $customInvoice->item_details !!} --}}

        <br>

        <p class="footer">
            {{ $portalDisplayName }} - Professional facility management, manpower, cleaning, maintenance, and operational support in Saudi Arabia.
            <br>
            Official Website -
            <strong style="">
                <a style="text-decoration:none; color: #ED1C24" href="/"> {{ url('') }}</a>
            </strong>
            <br>
            Client Support -
            <span style="color: #ED1C24">{{ $portalContactEmail }}</span>
            | <a href="tel:{{ config('psfm.contact.phone_href', '+966126969308') }}" data-psfm-event="call_click" data-psfm-cta="invoice_support_call"
                style="text-decoration: none;color: #ED1C24">{{ config('psfm.contact.phone_display', '+966 12 696 9308') }}</a>
            <br>
            Thank you for choosing {{ $portalDisplayName }}.
        </p>
    </div>
</body>

</html>
