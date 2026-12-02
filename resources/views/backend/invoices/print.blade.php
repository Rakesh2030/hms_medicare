<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_no }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 14px;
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

        td,
        th {
            padding: 6px;
            vertical-align: top;
            text-align: left;
        }

        .items th,
        .items td {
            border: 1px solid #bbb;
        }

        .items th {
            background: #f2f2f2;
        }

        .r {
            text-align: right;
        }

        .totals td {
            border: none;
        }

        .meta td {
            padding: 3px 6px;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border: 1px solid #222;
            font-size: 12px;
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
        <div>INVOICE</div>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Invoice No:</strong> {{ $invoice->invoice_no }}</td>
            <td class="r"><strong>Date:</strong> {{ $invoice->invoice_date->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td><strong>Patient:</strong> {{ $invoice->patient->full_name }}</td>
            <td class="r"><strong>MRN:</strong> {{ $invoice->patient->mrn }}</td>
        </tr>
        <tr>
            <td><strong>Phone:</strong> {{ $invoice->patient->phone }}</td>
            <td class="r"><span class="badge">{{ strtoupper($invoice->status) }}</span></td>
        </tr>
    </table>

    <br>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th class="r">Qty</th>
                <th class="r">Unit Price</th>
                <th class="r">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->description }}</td>
                    <td class="r">{{ $item->quantity }}</td>
                    <td class="r">{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="r">{{ number_format((float) $item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <table class="totals" style="width: 50%; margin-left: auto;">
        <tr>
            <td>Subtotal</td>
            <td class="r">&#8377;{{ number_format((float) $invoice->subtotal, 2) }}</td>
        </tr>
        @if ((float) $invoice->discount_amount > 0)
            <tr>
                <td>Discount</td>
                <td class="r">- &#8377;{{ number_format((float) $invoice->discount_amount, 2) }}</td>
            </tr>
        @endif
        @if ((float) $invoice->tax_amount > 0)
            <tr>
                <td>Tax ({{ rtrim(rtrim(number_format((float) $invoice->tax_percent, 2), '0'), '.') }}%)</td>
                <td class="r">&#8377;{{ number_format((float) $invoice->tax_amount, 2) }}</td>
            </tr>
        @endif
        <tr>
            <td><strong>Total</strong></td>
            <td class="r"><strong>&#8377;{{ number_format((float) $invoice->total_amount, 2) }}</strong></td>
        </tr>
        <tr>
            <td>Paid</td>
            <td class="r">&#8377;{{ number_format((float) $invoice->paid_amount, 2) }}</td>
        </tr>
        <tr>
            <td><strong>Balance Due</strong></td>
            <td class="r"><strong>&#8377;{{ number_format($invoice->balance, 2) }}</strong></td>
        </tr>
    </table>

    @if ($invoice->payments->isNotEmpty())
        <h4>Payments Received</h4>
        <table class="items">
            <thead>
                <tr>
                    <th>Receipt</th>
                    <th>Date</th>
                    <th>Method</th>
                    <th class="r">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->receipt_no }}</td>
                        <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td class="r">{{ number_format((float) $payment->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($invoice->notes)
        <p><strong>Notes:</strong> {{ $invoice->notes }}</p>
    @endif

    <p style="margin-top: 50px; text-align: center; color: #666;">This is a computer generated invoice.</p>

</body>

</html>
