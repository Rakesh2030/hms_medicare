<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Receipt {{ $payment->receipt_no }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 14px;
            max-width: 700px;
        }

        h1 {
            margin: 0;
            font-size: 22px;
        }

        .head {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 7px 6px;
            border-bottom: 1px solid #ddd;
        }

        td:first-child {
            width: 35%;
            font-weight: bold;
        }

        .amount {
            font-size: 20px;
            font-weight: bold;
        }

        .sign {
            margin-top: 60px;
            text-align: right;
        }

        .sign span {
            border-top: 1px solid #222;
            padding-top: 4px;
            display: inline-block;
            width: 200px;
            text-align: center;
        }

        .no-print {
            text-align: right;
            margin-bottom: 10px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="no-print"><button onclick="window.print()">Print</button></div>

    <div class="head">
        <h1>{{ config('app.name') }}</h1>
        <div>PAYMENT RECEIPT</div>
    </div>

    <table>
        <tr>
            <td>Receipt No.</td>
            <td>{{ $payment->receipt_no }}</td>
        </tr>
        <tr>
            <td>Date</td>
            <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td>Received From</td>
            <td>{{ $payment->invoice->patient->full_name }} (MRN: {{ $payment->invoice->patient->mrn }})</td>
        </tr>
        <tr>
            <td>Against Invoice</td>
            <td>{{ $payment->invoice->invoice_no }}</td>
        </tr>
        <tr>
            <td>Payment Method</td>
            <td>{{ $payment->payment_method }}@if ($payment->reference_no)
                    &mdash; Ref: {{ $payment->reference_no }}
                @endif
            </td>
        </tr>
        <tr>
            <td>Amount Received</td>
            <td class="amount">&#8377;{{ number_format((float) $payment->amount, 2) }}</td>
        </tr>
        <tr>
            <td>Current Invoice Balance</td>
            <td>&#8377;{{ number_format($payment->invoice->balance, 2) }}</td>
        </tr>
    </table>

    <div class="sign">
        <span>Received by: {{ $payment->receivedBy?->name ?? 'N/A' }}</span>
    </div>

</body>

</html>
