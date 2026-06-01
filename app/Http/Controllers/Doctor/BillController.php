<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Doctor;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BillController extends Controller
{
    public function index()
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        $bills = Bill::with(['appointment.patient', 'payment'])
            ->whereHas('appointment', function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })
            ->latest()
            ->paginate(15);

        $pendingPayments = $bills->where('status', 'pending')->count();
        $paidPayments = $bills->where('status', 'paid')->count();
        $totalRevenue = $bills->where('status', 'paid')->sum('total');

        return view('doctor.bills.index', compact('bills', 'pendingPayments', 'paidPayments', 'totalRevenue'));
    }

    public function create()
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        // Get completed appointments that don't have bills yet
        $completedAppointments = Appointment::with('patient')
            ->where('doctor_id', $doctor->id)
            ->where('status', 'completed')
            ->whereDoesntHave('bills')
            ->get();

        return view('doctor.bills.create', compact('doctor', 'completedAppointments'));
    }

    public function store(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $appointment = Appointment::with('patient')
            ->where('doctor_id', $doctor->id)
            ->findOrFail($validated['appointment_id']);

        // Check if bill already exists
        $existingBill = Bill::where('appointment_id', $appointment->id)->first();
        if ($existingBill) {
            return back()->with('error', 'A bill already exists for this appointment.');
        }

        $billNumber = 'DR-BILL-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $bill = Bill::create([
            'bill_number' => $billNumber,
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'subtotal' => $validated['amount'],
            'tax' => 0,
            'total' => $validated['amount'],
            'items' => [
                ['description' => 'Consultation Fee - Dr. ' . $doctor->full_name, 'amount' => $validated['amount']],
            ],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('doctor.bills.show', $bill)
            ->with('success', 'Bill #' . $billNumber . ' sent to patient successfully.');
    }

    public function show(Bill $bill)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        // Ensure this bill belongs to the doctor's appointment
        if ($bill->appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        $bill->load(['appointment.patient', 'payment']);
        return view('doctor.bills.show', compact('bill'));
    }

    public function payments()
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        $payments = Payment::with(['appointment.patient', 'bill'])
            ->whereHas('appointment', function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })
            ->latest()
            ->paginate(15);

        return view('doctor.bills.payments', compact('payments'));
    }

    public function acceptPayment(Payment $payment)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        if ($payment->appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        if ($payment->status !== 'completed') {
            return back()->with('error', 'This payment cannot be accepted because it is not completed.');
        }

        // Update received_by to mark as accepted by doctor
        $payment->update([
            'received_by' => Auth::id(),
        ]);

        $paymentDetails = $payment->payment_details ?? [];
        $paymentDetails['accepted_by_doctor_at'] = now()->toDateTimeString();
        $paymentDetails['accepted_by_doctor'] = $doctor->full_name;
        $payment->update(['payment_details' => $paymentDetails]);

        return back()->with('success', 'Payment accepted successfully.');
    }
}
