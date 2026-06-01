<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Bill;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['patient', 'appointment.doctor', 'receivedBy']);

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->latest()->paginate(20);
        $totalToday = Payment::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->sum('amount');
        $totalMonth = Payment::whereMonth('created_at', Carbon::now()->month)
            ->where('status', 'completed')
            ->sum('amount');

        return view('receptionist.payments.index', compact('payments', 'totalToday', 'totalMonth'));
    }

    public function create()
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereIn('status', ['approved', 'completed'])
            ->where('is_paid', false)
            ->get();

        return view('receptionist.payments.create', compact('appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,mobile_money,bank_transfer',
            'notes' => 'nullable|string|max:500',
        ]);

        $appointment = Appointment::with('patient.doctor')->findOrFail($validated['appointment_id']);
        $doctorFee = $appointment->doctor->consultation_fee ?? 0;
        
        // Create payment
        $transactionId = 'RCP-' . strtoupper(Str::random(10));
        $payment = Payment::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $transactionId,
            'status' => 'completed',
            'payment_details' => [
                'notes' => $validated['notes'] ?? '',
                'received_by' => Auth::user()->name,
                'received_at' => now()->toDateTimeString(),
            ],
            'paid_at' => now(),
            'received_by' => Auth::id(),
        ]);

        // Create bill
        $billNumber = 'BILL-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        $bill = Bill::create([
            'bill_number' => $billNumber,
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'payment_id' => $payment->id,
            'subtotal' => $validated['amount'],
            'tax' => 0,
            'total' => $validated['amount'],
            'items' => [
                ['description' => 'Consultation Fee - Dr. ' . ($appointment->doctor->full_name ?? 'N/A'), 'amount' => $validated['amount']]
            ],
            'notes' => $validated['notes'] ?? null,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // Generate QR code
        $qrData = json_encode([
            'bill' => $billNumber,
            'amount' => $validated['amount'],
            'transaction' => $transactionId,
            'patient' => $appointment->patient->full_name,
            'date' => now()->format('Y-m-d H:i:s'),
            'verification_url' => route('bill.verify', $bill->id),
        ]);

        $bill->update([
            'qr_code' => base64_encode($qrData),
            'qr_verification_url' => route('bill.verify', $bill->id),
        ]);

        $appointment->update(['is_paid' => true]);

        return redirect()->route('receptionist.payments.show', $payment)
            ->with('success', 'Payment received successfully. Bill #' . $billNumber . ' generated.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['patient', 'appointment.doctor', 'receivedBy', 'bill']);
        return view('receptionist.payments.show', compact('payment'));
    }

    public function printReceipt(Payment $payment)
    {
        $payment->load(['patient', 'appointment.doctor', 'bill']);
        return view('receptionist.payments.print', compact('payment'));
    }

    public function reports(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        $payments = Payment::with(['patient', 'appointment.doctor'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        $totalRevenue = $payments->sum('amount');
        $paymentMethods = $payments->groupBy('payment_method')->map(function ($items) {
            return [
                'count' => $items->count(),
                'total' => $items->sum('amount'),
            ];
        });

        $dailyRevenue = $payments->groupBy(function ($p) {
            return $p->created_at->format('Y-m-d');
        })->map(function ($items) {
            return [
                'count' => $items->count(),
                'total' => $items->sum('amount'),
            ];
        });

        return view('receptionist.payments.reports', compact(
            'payments', 'totalRevenue', 'paymentMethods', 'dailyRevenue',
            'startDate', 'endDate'
        ));
    }
}
