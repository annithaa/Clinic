<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        $query = Appointment::with('patient')->where('doctor_id', $doctor->id);

        if ($request->date) {
            $query->whereDate('appointment_date', $request->date);
        } else {
            $query->whereDate('appointment_date', '>=', Carbon::today());
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_date')->orderBy('appointment_time')->paginate(15);
        return view('doctor.appointments.index', compact('appointments'));
    }

    public function accept(Appointment $appointment)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        if ($appointment->status !== 'pending') {
            return back()->with('error', 'This appointment cannot be accepted.');
        }

        $appointment->update([
            'status' => 'approved',
            'accepted_at' => now(),
        ]);

        return back()->with('success', 'Appointment accepted successfully.');
    }

    public function reject(Request $request, Appointment $appointment)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        if ($appointment->status !== 'pending') {
            return back()->with('error', 'This appointment cannot be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $appointment->update([
            'status' => 'cancelled',
            'rejected_at' => now(),
            'rejection_reason' => $validated['rejection_reason'] ?? 'Doctor declined appointment',
        ]);

        return back()->with('success', 'Appointment rejected.');
    }

    public function complete(Appointment $appointment)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403);
        }
        $appointment->update(['status' => 'completed']);
        return back()->with('success', 'Appointment marked as completed.');
    }

    public function pending()
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        $pendingAppointments = Appointment::with('patient')
            ->where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        return view('doctor.appointments.pending', compact('pendingAppointments'));
    }
}
