<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt - {{ $bill->bill_number }}</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #fff; color: #1f2937; margin: 0; padding: 40px; }
        .receipt { max-width: 800px; margin: 0 auto; border: 2px solid #e5e7eb; border-radius: 16px; padding: 40px; }
        .header { text-align: center; border-bottom: 2px solid #e5e7eb; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 28px; font-weight: 800; margin: 0; color: #2563eb; }
        .header p { color: #6b7280; margin: 4px 0 0; }
        .bill-info { display: flex; justify-content: space-between; margin-bottom: 24px; }
        .bill-info div { font-size: 14px; }
        .bill-info .label { color: #6b7280; }
        .bill-info .value { font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #f3f4f6; text-align: left; padding: 12px 16px; font-size: 12px; text-transform: uppercase; color: #6b7280; }
        td { padding: 12px 16px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .totals { text-align: right; margin-top: 16px; }
        .totals div { margin: 4px 0; font-size: 14px; }
        .totals .grand-total { font-size: 20px; font-weight: 800; border-top: 2px solid #1f2937; padding-top: 8px; }
        .footer { text-align: center; margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #9ca3af; }
        .qr-section { display: flex; justify-content: center; margin: 20px 0; }
        .qr-box { background: #f9fafb; padding: 16px; border-radius: 12px; text-align: center; border: 1px dashed #d1d5db; }
        .qr-box .qr-placeholder { width: 120px; height: 120px; background: #e5e7eb; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-size: 11px; color: #6b7280; text-align: center; }
        .qr-box p { margin: 4px 0; font-size: 11px; color: #6b7280; }
        .paid-stamp { text-align: center; margin: 20px 0; }
        .paid-stamp span { display: inline-block; padding: 8px 32px; background: #059669; color: #fff; font-weight: 700; font-size: 18px; border-radius: 8px; letter-spacing: 2px; }
        @media print {
            body { padding: 0; }
            .receipt { border: none; padding: 20px; }
            .no-print { display: none; }
        }
        .no-print { text-align: center; margin-top: 20px; }
        .no-print button { padding: 10px 24px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>SMART CLINIC</h1>
            <p>Official Payment Receipt</p>
        </div>

        <div class="paid-stamp">
            <span>✓ PAID</span>
        </div>

        <div class="bill-info">
            <div>
                <div class="label">Bill Number</div>
                <div class="value">{{ $bill->bill_number }}</div>
            </div>
            <div>
                <div class="label">Date</div>
                <div class="value">{{ \Carbon\Carbon::parse($bill->created_at)->format('M d, Y H:i') }}</div>
            </div>
            <div>
                <div class="label">Transaction ID</div>
                <div class="value">{{ $bill->payment->transaction_id ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="bill-info">
            <div>
                <div class="label">Patient</div>
                <div class="value">{{ $bill->patient->full_name }}</div>
            </div>
            <div>
                <div class="label">Doctor</div>
                <div class="value">Dr. {{ $bill->appointment->doctor->full_name ?? 'N/A' }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr><th>Description</th><th style="text-align:right">Amount</th></tr>
            </thead>
            <tbody>
                @if($bill->items)
                    @foreach($bill->items as $item)
                        <tr>
                            <td>{{ $item['description'] ?? 'Consultation Fee' }}</td>
                            <td style="text-align:right">FRW {{ number_format($item['amount'] ?? 0, 0) }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <div class="totals">
            <div>Subtotal: FRW {{ number_format($bill->subtotal, 0) }}</div>
            <div>Tax: FRW {{ number_format($bill->tax, 0) }}</div>
            <div class="grand-total">Total Paid: FRW {{ number_format($bill->total, 0) }}</div>
        </div>

        <div class="qr-section">
            <div class="qr-box">
                @if($bill->qr_verification_url)
                    {!! \App\Helpers\QRCodeHelper::generate($bill->qr_verification_url, 120) !!}
                    <p style="margin-top:8px;font-size:11px;color:#6b7280;">Scan to verify this bill</p>
                    <p style="font-size:10px;word-break:break-all;color:#9ca3af;">{{ $bill->bill_number }}</p>
                @else
                    <div style="width:120px;height:120px;background:#e5e7eb;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;border-radius:8px;font-size:11px;color:#6b7280;text-align:center;">QR Unavailable</div>
                @endif
            </div>
        </div>

        <div class="footer">
            <p>Smart Clinic Management System</p>
            <p>This is a computer-generated receipt. No signature required.</p>
        </div>

        <div class="no-print">
            <button onclick="window.print()">Print Receipt</button>
            <button onclick="window.close()" style="background:#6b7280;margin-left:8px;">Close</button>
        </div>
    </div>
</body>
</html>
