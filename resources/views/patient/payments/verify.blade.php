<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Bill - {{ $bill->bill_number }}</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; margin: 0; padding: 40px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: #fff; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); padding: 40px; max-width: 500px; width: 100%; text-align: center; }
        .verified { display: inline-block; padding: 12px 40px; background: #059669; color: #fff; border-radius: 50px; font-weight: 700; font-size: 16px; margin-bottom: 20px; }
        .bill-num { font-size: 24px; font-weight: 800; color: #1f2937; margin: 8px 0; }
        .details { text-align: left; margin: 24px 0; }
        .details div { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .details .label { color: #6b7280; }
        .details .value { font-weight: 600; color: #1f2937; }
        .checkmark { width: 60px; height: 60px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .checkmark svg { width: 30px; height: 30px; fill: #059669; }
        .footer { margin-top: 24px; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="card">
        <div class="checkmark">
            <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
        </div>
        <div class="verified">✓ VERIFIED BILL</div>
        <div class="bill-num">{{ $bill->bill_number }}</div>
        <p style="color:#6b7280;margin:4px 0 16px;">This bill has been officially verified</p>

        <div class="details">
            <div><span class="label">Patient</span><span class="value">{{ $bill->patient->full_name }}</span></div>
            <div><span class="label">Doctor</span><span class="value">Dr. {{ $bill->appointment->doctor->full_name ?? 'N/A' }}</span></div>
            <div><span class="label">Amount</span><span class="value" style="color:#059669">FRW {{ number_format($bill->total, 0) }}</span></div>
            <div><span class="label">Status</span><span class="value" style="color:#059669">{{ ucfirst($bill->status) }}</span></div>
            <div><span class="label">Date</span><span class="value">{{ \Carbon\Carbon::parse($bill->created_at)->format('M d, Y H:i') }}</span></div>
            @if($bill->payment && $bill->payment->transaction_id)
                <div><span class="label">Transaction</span><span class="value" style="font-family:monospace;font-size:12px;">{{ $bill->payment->transaction_id }}</span></div>
            @endif
            @if($bill->paid_at)
                <div><span class="label">Paid At</span><span class="value">{{ \Carbon\Carbon::parse($bill->paid_at)->format('M d, Y H:i') }}</span></div>
            @endif
        </div>

        <div class="footer">
            <p>Smart Clinic Management System</p>
            <p>This verification is valid and official</p>
        </div>
    </div>
</body>
</html>
