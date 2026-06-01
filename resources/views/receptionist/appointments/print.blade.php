<!DOCTYPE html>
<html><head>
    <meta charset="utf-8">
    <title>Appointment Slip #{{ $appointment->id }}</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #fff; max-width: 400px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 2px dashed #2563EB; padding-bottom: 15px; margin-bottom: 15px; }
        .header h1 { font-size: 20px; color: #2563EB; margin: 0; }
        .header p { color: #64748B; font-size: 12px; margin: 5px 0 0; }
        .info { margin-bottom: 15px; }
        .info-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #E2E8F0; }
        .label { font-size: 12px; color: #94A3B8; }
        .value { font-size: 14px; font-weight: 600; color: #1E293B; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; background: #FEF3C7; color: #D97706; }
        .footer { text-align: center; margin-top: 20px; padding-top: 15px; border-top: 2px dashed #2563EB; font-size: 11px; color: #94A3B8; }
        @media print { body { padding: 0; } }
    </style>
</head><body onload="window.print()">
    <div class="header">
        <h1>🏥 Smart Clinic</h1>
        <p>Appointment Confirmation Slip</p>
    </div>
    <div class="info">
        <div class="info-row"><span class="label">Appointment #</span><span class="value">{{ $appointment->id }}</span></div>
        <div class="info-row"><span class="label">Patient</span><span class="value">{{ $appointment->patient->full_name ?? 'N/A' }}</span></div>
        <div class="info-row"><span class="label">Doctor</span><span class="value">Dr. {{ $appointment->doctor->full_name ?? 'N/A' }}</span></div>
        <div class="info-row"><span class="label">Specialization</span><span class="value">{{ $appointment->doctor->specialization ?? 'N/A' }}</span></div>
        <div class="info-row"><span class="label">Date</span><span class="value">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, F d, Y') }}</span></div>
        <div class="info-row"><span class="label">Time</span><span class="value">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</span></div>
        <div class="info-row"><span class="label">Status</span><span class="value"><span class="status-badge">{{ ucfirst($appointment->status) }}</span></span></div>
        @if($appointment->reason)
            <div class="info-row"><span class="label">Reason</span><span class="value">{{ $appointment->reason }}</span></div>
        @endif
    </div>
    <div class="footer">
        <p>Please arrive 15 minutes before your appointment time.</p>
        <p>For cancellations, please contact us 24 hours in advance.</p>
        <p>Thank you for choosing Smart Clinic!</p>
    </div>
</body></html>
