<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor']);

        if ($request->date) {
            $query->whereDate('appointment_date', $request->date);
        } else {
            $query->whereDate('appointment_date', '>=', Carbon::today());
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_date')->orderBy('appointment_time')->paginate(20);
        return view('receptionist.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::where('is_available', true)->get();
        return view('receptionist.appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'reason' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        $existing = Appointment::where('doctor_id', $validated['doctor_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->whereTime('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['appointment_time' => 'This time slot is already booked.'])->withInput();
        }

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending';

        $appointment = Appointment::create($validated);

        // Create patient user if they don't have one
        $patient = Patient::find($validated['patient_id']);
        if ($patient && !$patient->user_id) {
            $user = User::create([
                'name' => $patient->full_name,
                'email' => strtolower(str_replace(' ', '.', $patient->full_name)) . '@clinic.app',
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => $patient->phone,
            ]);
            $patient->update(['user_id' => $user->id]);
        }

        return redirect()->route('receptionist.appointments.index')
            ->with('success', 'Appointment booked successfully. Appointment #' . $appointment->id);
    }

    public function approve(Appointment $appointment)
    {
        $appointment->update(['status' => 'approved']);
        return back()->with('success', 'Appointment approved.');
    }

    public function cancel(Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment cancelled.');
    }

    public function print(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor']);
        return view('receptionist.appointments.print', compact('appointment'));
    }

    public function schedule()
    {
        $doctors = Doctor::where('is_available', true)->get();
        return view('receptionist.appointments.schedule', compact('doctors'));
    }

    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date',
        ]);

        $bookedSlots = Appointment::where('doctor_id', $request->doctor_id)
            ->whereDate('appointment_date', $request->date)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('appointment_time')
            ->map(function ($time) {
                return substr($time, 0, 5);
            });

        $allSlots = [];
        $start = Carbon::parse('08:00');
        $end = Carbon::parse('17:00');

        while ($start < $end) {
            $timeStr = $start->format('H:i');
            $allSlots[] = [
                'time' => $timeStr,
                'available' => !$bookedSlots->contains($timeStr),
            ];
            $start->addMinutes(30);
        }

        return response()->json($allSlots);
    }
}
