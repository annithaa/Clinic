<?php

namespace App\Http\Controllers\Patient;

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
    public function index()
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if (!$patient) {
            return redirect()->route('dashboard')->with('error', 'Patient profile not found.');
        }

        $bills = Bill::with('appointment.doctor')
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate(15);

        $payments = Payment::with('appointment.doctor')
            ->where('patient_id', $patient->id)
            ->latest()
            ->take(10)
            ->get();

        return view('patient.payments.index', compact('bills', 'payments', 'patient'));
    }

    public function showBill(Bill $bill)
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($bill->patient_id !== $patient->id) {
            abort(403);
        }

        $bill->load(['appointment.doctor', 'payment']);
        return view('patient.payments.bill', compact('bill'));
    }

    public function payBill(Bill $bill)
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($bill->patient_id !== $patient->id) {
            abort(403);
        }

        if ($bill->status === 'paid') {
            return redirect()->route('patient.payments.bill', $bill)
                ->with('error', 'This bill has already been paid.');
        }

        // Simulate online payment process
        $transactionId = 'TXN-' . strtoupper(Str::random(12));
        
        $payment = Payment::create([
            'appointment_id' => $bill->appointment_id,
            'patient_id' => $bill->patient_id,
            'amount' => $bill->total,
            'payment_method' => 'online',
            'transaction_id' => $transactionId,
            'status' => 'completed',
            'payment_details' => [
                'paid_at' => now()->toDateTimeString(),
                'payment_channel' => 'online_portal',
                'bill_number' => $bill->bill_number,
            ],
            'paid_at' => now(),
            'received_by' => null,
        ]);

        $bill->update([
            'payment_id' => $payment->id,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $bill->appointment()->update(['is_paid' => true]);

        // Generate QR code data
        $qrData = json_encode([
            'bill' => $bill->bill_number,
            'amount' => $bill->total,
            'transaction' => $transactionId,
            'patient' => $patient->full_name,
            'date' => now()->format('Y-m-d H:i:s'),
            'verification_url' => route('bill.verify', $bill->id),
        ]);

        $bill->update([
            'qr_code' => base64_encode($qrData),
            'qr_verification_url' => route('bill.verify', $bill->id),
        ]);

        return redirect()->route('patient.payments.bill', $bill)
            ->with('success', 'Payment completed successfully! Your receipt is ready.');
    }

    public function printBill(Bill $bill)
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($bill->patient_id !== $patient->id) {
            abort(403);
        }

        $bill->load(['appointment.doctor', 'payment']);
        return view('patient.payments.print', compact('bill'));
    }

    public function verifyBill(Bill $bill)
    {
        $bill->load(['patient', 'appointment.doctor', 'payment']);
        return view('patient.payments.verify', compact('bill'));
    }
}
