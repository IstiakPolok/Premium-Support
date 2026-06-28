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
        $invoiceSetting = App\Models\InvoiceSetting::first();
    @endphp
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            /* background: #fff; */
            background: url('{{ asset('/media/invoice') . '/' . $invoiceSetting->banner }}') no-repeat center center fixed;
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
            <a style="" target="_blank" href="/">
                <img src="{{ asset('/media/invoice') . '/' . $invoiceSetting->logo }}" class="logo">
            </a>
        </div>

        @if ($customInvoice->payment_status == 1)
            <h1 class="text-center" style="margin-bottom: 3px;">
                {{-- PAYMENT --}}
                <span style="color: #ED1C24">PAYMENT PAID</span>
            </h1>
        @endif

        <h2 class="text-center" style="margin-bottom: 5px; margin-top: 5px;">
            Empowering Innovation, Connecting the World
        </h2>
        <h1 class="text-center" style="margin-bottom: 5px; margin-top: 10px;color: #ED1C24; text-transform: uppe1rcase;">
           Account Overview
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
                <td>Password</td>
                <td class="amount">{{ $customInvoice->password_confirmation ?? 'null' }}</td>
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
                <td>Register DATE</td>
                <td class="amount">{{ $customInvoice->created_at ?? 'null' }}</td>
            </tr>
        </table>
        {{-- {!! $customInvoice->item_details !!} --}}

        <br>

        <p class="footer">
            {{ $websiteInFo->website_name }} - Your source for high-quality digital products.
            <br>
            Official Website -
            <strong style="">
                <a style="text-decoration:none; color: #ED1C24" href="/"> {{ url('') }}</a>
            </strong>
            <br>
            Client Support -
            <span style="color: #ED1C24">{{ $websiteInFo->email }}</span>
            | <a href="tel:{{ config('psfm.contact.phone_href', '+966126969308') }}" data-psfm-event="call_click" data-psfm-cta="invoice_support_call"
                style="text-decoration: none;color: #ED1C24">{{ config('psfm.contact.phone_display', '+966 12 696 9308') }}</a>
            <br>24/7 Customer Service
            <br>
            Thank you for choosing {{ $websiteInFo->website_name }}!
        </p>
    </div>
</body>

</html>
