@php
$ref = '#' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
$date = fn ($d) => \Carbon\Carbon::parse($d)->format('d M Y');
$num = fn ($v) => number_format((float) $v, 2);
$itemName = $booking->item->name ?? 'Equipment rental';
$clientName = $booking->client->name ?? 'N/A';
$clientIc = $booking->client->ic_or_passport ?? 'N/A';
$days = $booking->total_days . ' ' . \Illuminate\Support\Str::plural('day', $booking->total_days);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Rental Agreement {{ $ref }}</title>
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
            margin: 37mm 14mm 18mm;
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
            table-layout: fixed;
        }

        td,
        th {
            padding: 0;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }

        p {
            margin: 0 0 5pt;
        }

        ol {
            margin: 0 0 4pt;
            padding-left: 16pt;
        }

        .lh {
            position: fixed;
            top: -29mm;
            left: 0;
            right: 0;
            padding: 8pt 0;
            border-bottom: 1px solid #e9e8e6;
        }

        .lh td {
            vertical-align: middle;
        }

        .wordmark {
            font-size: 16pt;
            font-weight: bold;
            line-height: 1.2;
        }

        .wordmark span,
        .hl {
            color: #c90001;
            font-weight: bold;
        }

        .ssm,
        .ref {
            font-size: 8pt;
            color: #525252;
        }

        .ref {
            text-align: right;
        }

        h1 {
            text-align: center;
            font-size: 16pt;
            line-height: 1.15;
            margin: 0 0 8pt;
        }

        h2 {
            font-size: 10pt;
            margin: 12pt 0 5pt;
            page-break-after: avoid;
        }

        .party {
            min-height: 80pt;
        }

        .party-label {
            padding: 2pt 9pt;
            border-radius: 10pt;
            background: #c90001;
            color: #fff;
            font-size: 8pt;
            font-weight: bold;
        }

        .party-name {
            font-size: 10pt;
            font-weight: bold;
            margin: 4pt 0 2pt;
        }

        .price {
            page-break-inside: avoid;
        }

        .price th,
        .price td {
            padding: 5pt 4pt;
        }

        .price th {
            border-bottom: 1px solid #e9e8e6;
            font-weight: bold;
        }

        .price .right {
            text-align: right;
        }

        .price .total td {
            border-top: 1px solid #e9e8e6;
            font-weight: bold;
        }

        .sign {
            margin-top: 16pt;
            page-break-inside: avoid;
        }

        .line {
            height: 64pt;
            border-bottom: 1px solid #a3a3a3;
            margin-bottom: 5pt;
        }

        .line img {
            max-height: 62pt;
            max-width: 190pt;
        }

        .footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
        }

        .footer span:after {
            content: counter(page);
        }
    </style>
</head>

<body>
    <div class="footer">{{ $ref }} &nbsp; Page <span></span></div>

    <div class="lh">
        <table>
            <tr>
                <td style="width:64%">
                    <div class="wordmark">SewaLensa<span>MY</span></div>
                    <div class="ssm">by Imagineer Studio 202603314827 (MA0355145-K)</div>
                </td>
                <td class="ref">Ref: {{ $ref }}<br>Bandar Serenia, Sepang, Selangor</td>
            </tr>
        </table>
    </div>

    <h1>EQUIPMENT RENTAL AGREEMENT</h1>

    <p>This Equipment Rental Agreement (the “Agreement”) is made on <strong>{{ $date($booking->created_at) }}</strong> by and between the following Parties:</p>

    <table>
        <tr>
            <td style="width:49%">
                <div class="party">
                    <span class="party-label">THE OWNER</span>
                    <div class="party-name">Imagineer Studio</div>
                    Reg No: <strong>202603314827 (MA0355145-K)</strong><br>
                    Phone: 016-6212341<br>
                    Address: Bandar Serenia, Sepang, Selangor
                </div>
            </td>
            <td style="width:2%"></td>
            <td style="width:49%">
                <div class="party">
                    <span class="party-label">THE RENTER</span>
                    <div class="party-name">{{ $clientName }}</div>
                    IC / Passport: <strong>{{ $clientIc }}</strong><br>
                    Phone: {{ $booking->client->phone ?? 'N/A' }}<br>
                    Address: {{ $booking->client->address ?? 'N/A' }}
                </div>
            </td>
        </tr>
    </table>

    <h2>I. Recitals</h2>
    <p>
        The Owner rents out camera equipment. The Renter wishes to rent
        the equipment listed in Clause II (the “Equipment”, including
        all accessories supplied with it). Both parties agree as follows:
    </p>

    <h2>II. Rental Details &amp; Payment</h2>
    <table class="price">
        <tr>
            <th style="width:40%">Description</th>
            <th>Duration</th>
            <th>Daily Rate</th>
            <th class="right">Amount (RM)</th>
        </tr>
        <tr>
            <td>Security Deposit (refundable)</td>
            <td>-</td>
            <td>-</td>
            <td class="right">{{ $num(100) }}</td>
        </tr>
        <tr>
            <td>{{ $itemName }} ({{ $date($booking->start_date) }} - {{ $date($booking->end_date) }})</td>
            <td>{{ $days }}</td>
            <td>{{ $num($booking->daily_rate) }}</td>
            <td class="right">{{ $num($booking->total_amount) }}</td>
        </tr>
        <tr class="total">
            <td colspan="3" class="right">Total payable</td>
            <td class="right">{{ $num($booking->total_amount + 100) }}</td>
        </tr>
    </table>
    <p>The total payable must be paid in full before the Equipment is handed over.</p>
    @if(!empty($booking->notes))
    <div><strong>Notes:</strong> {!! nl2br(e($booking->notes)) !!}</div>
    @endif

    <h2>III. Security Deposit</h2>
    <p>The deposit of RM 100.00 will be refunded within <span class="hl">3 working days</span> after the Equipment is returned and inspected. The Owner may deduct unpaid late fees and the cost of damage or missing parts, and will tell The Renter the reason and amount. <span class="hl">If these costs exceed the deposit, The Renter must pay the balance.</span></p>

    <h2>IV. Condition and Use of Equipment</h2>
    <ol>
        <li>The Renter confirms the Equipment was inspected and received in good working condition.</li>
        <li>The Renter is responsible for the Equipment from handover until The Owner receives it back.</li>
        <li>The Renter must use it with reasonable care and must not open, repair or modify it.</li>
        <li>Sub-renting, lending, transferring, pledging, selling or unlawful use of the Equipment is strictly prohibited.</li>
    </ol>

    <h2>V. Loss or Damage</h2>
    <p>The Renter must notify The Owner immediately of any loss, theft or damage, and lodge a police report within 24 hours for loss or theft. The Renter must pay the <span class="hl">reasonable repair cost</span>, or, if the Equipment is lost or cannot be repaired, its <span class="hl">current market replacement value</span>. Normal wear and tear is excluded.</p>

    <h2>VI. Late Return</h2>
    <p>The Equipment must be returned on the end date at the time agreed in writing. Unless The Owner has approved an extension in writing, the late fee is <span class="hl">RM10 for every 30 minutes or part of it</span>, up to <span class="hl">RM50 for each 24 hours</span>.</p>

    <h2>VII. Amendment</h2>
    <p>Any amendment or extension must be agreed by both Parties in writing, which includes WhatsApp messages or email.</p>

    <h2>VIII. Governing Law</h2>
    <p>This Agreement is governed by the laws of Malaysia, and the Parties submit to the jurisdiction of the Malaysian courts.</p>

    <h2>IX. Acceptance</h2>
    <p>By signing below, the Parties confirm that they have read, understood and agreed to this Agreement.</p>

    <table class="sign">
        <tr>
            <td style="width:45%">
                <strong>Represented by<br><br>

                    <div class="line">
                        <img src="{{ public_path('assets/signature.png') }}" alt="Owner signature">
                    </div>
                    ( Azfar bin Azhar )
                </strong><br>
                <strong>( 010520-01-1467 )</strong><br>
                Owner's Name and Signature
            </td>
            <td style="width:10%"></td>
            <td style="width:45%"><br><br>
                <div class="line"></div>
                <strong>( {{ $clientName }} )</strong><br>
                <strong>( {{ $clientIc }} )</strong><br>
                Renter's Name and Signature
            </td>
        </tr>
    </table>
</body>

</html>