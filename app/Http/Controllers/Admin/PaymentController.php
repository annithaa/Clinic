<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Bill;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['patient', 'appointment.doctor', 'receivedBy']);

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(20);
        
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $todayRevenue = Payment::whereDate('created_at', Carbon::today())->where('status', 'completed')->sum('amount');
        $monthRevenue = Payment::whereMonth('created_at', Carbon::now()->month)->where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->count();

        return view('admin.payments.index', compact(
            'payments', 'totalRevenue', 'todayRevenue', 'monthRevenue', 'pendingPayments'
        ));
    }

    public function show(Payment $payment)
    {
        $payment->load(['patient', 'appointment.doctor', 'receivedBy', 'bill']);
        return view('admin.payments.show', compact('payment'));
    }

    public function refund(Payment $payment)
    {
        if ($payment->status !== 'completed') {
            return back()->with('error', 'This payment cannot be refunded.');
        }

        $payment->update(['status' => 'refunded']);
        if ($payment->bill) {
            $payment->bill->update(['status' => 'cancelled']);
        }
        if ($payment->appointment) {
            $payment->appointment->update(['is_paid' => false]);
        }

        return back()->with('success', 'Payment has been refunded.');
    }

    public function report()
    {
        $monthlyRevenue = Payment::where('status', 'completed')
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        $paymentMethods = Payment::where('status', 'completed')
            ->selectRaw('payment_method, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('payment_method')
            ->get();

        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalBills = Bill::count();
        $paidBills = Bill::where('status', 'paid')->count();

        return view('admin.payments.report', compact(
            'monthlyRevenue', 'paymentMethods', 'totalRevenue', 'totalBills', 'paidBills'
        ));
    }
}
