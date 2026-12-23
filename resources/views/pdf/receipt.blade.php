@php
$ref = $payment->receipt_number ?? 'REC-' . str_pad($payment->id ?? $booking->id, 6, '0', STR_PAD_LEFT);
$date = fn ($d) => \Carbon\Carbon::parse($d)->format('d F Y');
$num = fn ($v) => number_format((float) $v, 2);
$deposit = (float) ($booking->security_deposit ?? 0);
$logo = public_path('assets/logo.png');
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment Receipt {{ $ref }}</title>
    <style>
        @font-face {
            font-family: 'Inter Tight';
            font-weight: 400;
            src: url('{{ public_path(' fonts/pdf/inter-tight-regular.ttf') }}') format('truetype');
        }

        @font-face {
            font-family: 'Inter Tight';
            font-weight: 700;
            src: url('{{ public_path(' fonts/pdf/inter-tight-bold.ttf') }}') format('truetype');
        }

        @page {
            size: A4 portrait;
            margin: 10mm 13mm;
        }

        body {
            margin: 0;
            font-family: 'Inter Tight', sans-serif;
            font-size: 10pt;
            line-height: 1.35;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            padding: 0;
            text-align: left;
            vertical-align: top;
        }

        .title {
            font-size: 18pt;
            font-weight: bold;
            text-align: right;
            margin-bottom: 10pt;
        }

        .status {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            padding-bottom: 5pt;
            border-bottom: 2px solid #000;
        }

        .meta td {
            padding: 4pt;
            border-bottom: 1px solid #000;
        }

        .meta .k {
            text-align: right;
            width: 50%;
        }

        .logo {
            max-width: 130pt;
            max-height: 130pt;
        }

        .wordmark {
            font-size: 22pt;
            font-weight: bold;
            margin-bottom: 4pt;
        }

        .wordmark span {
            color: #c90001;
        }

        .client {
            margin: 16pt 0;
            font-size: 9pt;
        }

        .items th {
            padding: 5pt 4pt;
            border-bottom: 1px solid #000;
        }

        .items td {
            padding: 6pt 4pt;
            border-bottom: 1px solid #000;
        }

        .items .n {
            text-align: right;
        }

        .items .t td {
            border-bottom: 0;
            text-align: right;
            font-weight: bold;
        }

        .thanks {
            margin-top: 24pt;
            text-align: center;
            font-size: 8pt;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td style="width:65%; padding-top:36pt">
                @if(file_exists($logo))
                <img class="logo" src="{{ $logo }}" alt="SewaLensaMY"><br>
                @else
                <div class="wordmark">SewaLensa<span>MY</span></div>
                @endif
                <strong>SewaLensaMY</strong><br>
                Imagineer Studio<br>
                Reg No: 202603314827 (MA0355145-K)<br><br>
                Bandar Serenia, Sepang, Selangor<br>
                Malaysia<br><br>
                Phone: 016-6212341
            </td>
            <td style="width:35%">
                <div class="title">INVOICE</div>
                <div class="status">{{ $booking->payment_status ?? 'PAID' }}</div>
                <table class="meta">
                    <tr>
                        <td class="k">Invoice ID:</td>
                        <td>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td class="k">Date Issued:</td>
                        <td>{{ $date($booking->created_at ?? now()) }}</td>
                    </tr>
                    <tr>
                        <td class="k"><strong>Due date:</strong></td>
                        <td><strong>{{ $date($booking->created_at ?? now()) }}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="client">
        <tr>
            <td style="width:45%">
                <strong>Received From:</strong> {{ $booking->client->name ?? 'N/A' }}<br>
                Phone: {{ $booking->client->phone ?? 'N/A' }}<br>
                Email: {{ $booking->client->email ?? 'N/A' }}
            </td>
            <td>{{ $booking->client->address ?? '' }}</td>
        </tr>
    </table>

    <table class="items">
        <tr>
            <th style="width:55%">Item</th>
            <th class="n">Qty / Days</th>
            <th class="n">Unit Price</th>
            <th class="n">Amount (RM)</th>
        </tr>
        <tr>
            <td>Security Deposit (refundable)</td>
            <td class="n">-</td>
            <td class="n">100.00</td>
            <td class="n">100.00</td>
        </tr>
        <tr>
            <td>{{ $booking->item->name ?? 'Equipment Rental' }}, {{ $date($booking->start_date) }} to {{ $date($booking->end_date) }}</td>
            <td class="n">{{ $booking->total_days }}</td>
            <td class="n">{{ $num($booking->daily_rate) }}</td>
            <td class="n">{{ $num($booking->total_amount) }}</td>
        </tr>
        <tr class="t">
            <td colspan="3">Subtotal</td>
            <td>{{ $num($booking->total_amount + 100.00) }}</td>
        </tr>
        <tr class="t">
            <td colspan="3">Amount Paid</td>
            <td>{{ $num($payment->amount_paid ?? $booking->total_amount + 100.00) }}</td>
        </tr>
    </table>

    <p>Payment method: QR Payment / Online Transfer<br>Transaction ID: {{ $payment->transaction_id ?? 'N/A' }}</p>

    <div class="thanks">This is a digital receipt and does not require a physical signature.</div>
</body>

</html>