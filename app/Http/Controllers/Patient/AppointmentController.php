<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if (!$patient) {
            return redirect()->route('dashboard')->with('error', 'Please complete your patient profile first.');
        }

        $appointments = Appointment::with('doctor')
            ->where('patient_id', $patient->id)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(15);

        return view('patient.appointments.index', compact('appointments', 'patient'));
    }

    public function create()
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if (!$patient) {
            return redirect()->route('dashboard')->with('error', 'Please complete your patient profile first.');
        }

        $doctors = Doctor::where('is_available', true)->get();
        return view('patient.appointments.create', compact('doctors', 'patient'));
    }

    public function store(Request $request)
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if (!$patient) {
            return redirect()->route('dashboard')->with('error', 'Patient profile not found.');
        }

        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'reason' => 'nullable|string|max:1000',
            'symptoms' => 'nullable|string|max:1000',
        ]);

        // Check for double booking
        $existing = Appointment::where('doctor_id', $validated['doctor_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['appointment_time' => 'This time slot is already booked.'])->withInput();
        }

        // Auto-assign doctor based on specialization matching reason/symptoms
        $doctor = Doctor::find($validated['doctor_id']);
        if (!$doctor) {
            return back()->withErrors(['doctor_id' => 'Selected doctor not found.'])->withInput();
        }

        $validated['patient_id'] = $patient->id;
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending';
        $validated['notes'] = $validated['symptoms'] ?? null;

        $appointment = Appointment::create($validated);

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Appointment requested successfully! You will be notified once approved.');
    }

    public function show(Appointment $appointment)
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($appointment->patient_id !== $patient->id) {
            abort(403);
        }

        $appointment->load(['doctor', 'medicalRecord']);
        return view('patient.appointments.show', compact('appointment'));
    }

    public function cancel(Appointment $appointment)
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($appointment->patient_id !== $patient->id) {
            abort(403);
        }

        if (!in_array($appointment->status, ['pending', 'approved'])) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    public function getDoctorsBySpecialization(Request $request)
    {
        $request->validate(['symptoms' => 'required|string']);

        $symptoms = strtolower($request->symptoms);
        $keywords = preg_split('/[\s,]+/', $symptoms);
        
        // Find matching specializations
        $mappings = \App\Models\SymptomSpecialization::where(function ($q) use ($keywords) {
            foreach ($keywords as $keyword) {
                $q->orWhere('symptom_keyword', 'like', '%' . $keyword . '%');
            }
        })->get();

        $specializations = $mappings->pluck('specialization')->unique();
        
        // Find doctors matching those specializations
        $doctors = Doctor::where('is_available', true)
            ->where(function ($q) use ($specializations, $keywords) {
                $q->whereIn('specialization', $specializations);
                foreach ($keywords as $keyword) {
                    $q->orWhere('specialization', 'like', '%' . $keyword . '%');
                }
            })
            ->get();

        if ($doctors->isEmpty()) {
            $doctors = Doctor::where('is_available', true)->get();
        }

        return response()->json($doctors);
    }
}
