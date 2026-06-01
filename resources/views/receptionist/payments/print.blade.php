<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt - {{ $payment->transaction_id }}</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #fff; padding: 40px; }
        .receipt { max-width: 800px; margin: 0 auto; border: 2px solid #e5e7eb; border-radius: 16px; padding: 40px; }
        .header { text-align: center; border-bottom: 2px solid #e5e7eb; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 28px; font-weight: 800; margin: 0; color: #2563eb; }
        .info { display: flex; justify-content: space-between; margin-bottom: 24px; }
        .info div { font-size: 14px; }
        .info .label { color: #6b7280; }
        .info .value { font-weight: 600; }
        .details { margin: 20px 0; }
        .details div { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .total { font-size: 24px; font-weight: 800; text-align: right; margin: 20px 0; padding-top: 12px; border-top: 2px solid #1f2937; }
        .footer { text-align: center; margin-top: 32px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #9ca3af; }
        .paid-stamp { text-align: center; margin: 20px 0; }
        .paid-stamp span { display: inline-block; padding: 8px 32px; background: #059669; color: #fff; font-weight: 700; font-size: 18px; border-radius: 8px; }
        @media print { body { padding: 0; } .receipt { border: none; padding: 20px; } .no-print { display: none; } }
        .no-print { text-align: center; margin-top: 20px; }
        .no-print button { padding: 10px 24px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; margin: 0 4px; }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="paid-stamp"><span>✓ PAID</span></div>
        <div class="header">
            <h1>SMART CLINIC</h1>
            <p>Official Payment Receipt</p>
        </div>
        <div class="info">
            <div><div class="label">Transaction ID</div><div class="value">{{ $payment->transaction_id }}</div></div>
            <div><div class="label">Date</div><div class="value">{{ $payment->created_at->format('M d, Y H:i') }}</div></div>
            <div><div class="label">Method</div><div class="value">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</div></div>
        </div>
        <div class="info">
            <div><div class="label">Patient</div><div class="value">{{ $payment->patient->full_name }}</div></div>
            <div><div class="label">Received By</div><div class="value">{{ $payment->receivedBy->name ?? 'Online' }}</div></div>
        </div>
        <div class="details">
            <div><span>Consultation Fee</span><span>FRW {{ number_format($payment->amount, 0) }}</span></div>
            @if($payment->bill && $payment->bill->bill_number)
            <div><span>Bill Number</span><span>{{ $payment->bill->bill_number }}</span></div>
            @endif
        </div>
        <div class="total">Total Paid: FRW {{ number_format($payment->amount, 0) }}</div>

        @if($payment->bill && $payment->bill->qr_verification_url)
        <div style="display:flex;justify-content:center;margin:20px 0;padding:16px;background:#f9fafb;border-radius:12px;border:1px dashed #d1d5db;text-align:center;">
            <div>
                {!! \App\Helpers\QRCodeHelper::generate($payment->bill->qr_verification_url, 120) !!}
                <p style="margin-top:8px;font-size:11px;color:#6b7280;">Scan to verify</p>
                <p style="font-size:10px;color:#9ca3af;">{{ $payment->bill->bill_number }}</p>
            </div>
        </div>
        @endif

        <div class="footer">
            <p>Smart Clinic Management System</p>
            <p>This is a computer-generated receipt. No signature required.</p>
        </div>
        <div class="no-print">
            <button onclick="window.print()">Print Receipt</button>
            <button onclick="window.close()" style="background:#6b7280;">Close</button>
        </div>
    </div>
</body>
</html>
