<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        $query = MedicalRecord::with('patient')->where('doctor_id', $doctor->id);

        if ($request->search) {
            $query->whereHas('patient', function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%");
            });
        }

        $records = $query->latest()->paginate(15);
        return view('doctor.medical-records.index', compact('records'));
    }

    public function create(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        $patients = Patient::all();
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereIn('status', ['approved'])
            ->get();
        $selectedPatient = $request->patient_id ? Patient::find($request->patient_id) : null;
        $selectedAppointment = $request->appointment_id ? Appointment::find($request->appointment_id) : null;

        return view('doctor.medical-records.create', compact('doctor', 'patients', 'appointments', 'selectedPatient', 'selectedAppointment'));
    }

    public function store(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'diagnosis' => 'required|string',
            'prescription' => 'nullable|string',
            'treatment_notes' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'vitals' => 'nullable|json',
            'visit_date' => 'required|date',
        ]);

        $validated['doctor_id'] = $doctor->id;

        if ($request->vitals) {
            $validated['vitals'] = json_decode($request->vitals, true);
        }

        MedicalRecord::create($validated);

        if ($request->appointment_id) {
            Appointment::where('id', $request->appointment_id)->update(['status' => 'completed']);
        }

        return redirect()->route('doctor.medical-records.index')
            ->with('success', 'Medical record created successfully.');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if ($medicalRecord->doctor_id !== $doctor->id) {
            abort(403);
        }
        $medicalRecord->load(['patient', 'appointment']);
        return view('doctor.medical-records.show', compact('medicalRecord'));
    }
}
