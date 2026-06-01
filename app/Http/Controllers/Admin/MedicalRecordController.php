<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicalRecord::with(['patient', 'doctor']);

        if ($request->search) {
            $query->whereHas('patient', function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%");
            });
        }

        if ($request->patient_id) {
            $query->where('patient_id', $request->patient_id);
        }

        $records = $query->latest()->paginate(15);
        return view('admin.medical-records.index', compact('records'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $appointments = Appointment::where('status', 'approved')
            ->orWhere('status', 'completed')
            ->get();
        return view('admin.medical-records.create', compact('patients', 'doctors', 'appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'diagnosis' => 'required|string',
            'prescription' => 'nullable|string',
            'treatment_notes' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'vitals' => 'nullable|json',
            'visit_date' => 'required|date',
        ]);

        if ($request->vitals) {
            $validated['vitals'] = json_decode($request->vitals, true);
        }

        MedicalRecord::create($validated);

        if ($request->appointment_id) {
            Appointment::where('id', $request->appointment_id)->update(['status' => 'completed']);
        }

        return redirect()->route('admin.medical-records.index')
            ->with('success', 'Medical record created successfully.');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient', 'doctor', 'appointment']);
        return view('admin.medical-records.show', compact('medicalRecord'));
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $appointments = Appointment::all();
        return view('admin.medical-records.edit', compact('medicalRecord', 'patients', 'doctors', 'appointments'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'diagnosis' => 'required|string',
            'prescription' => 'nullable|string',
            'treatment_notes' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'vitals' => 'nullable|json',
            'visit_date' => 'required|date',
        ]);

        if ($request->vitals) {
            $validated['vitals'] = json_decode($request->vitals, true);
        }

        $medicalRecord->update($validated);

        return redirect()->route('admin.medical-records.index')
            ->with('success', 'Medical record updated successfully.');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('admin.medical-records.index')
            ->with('success', 'Medical record deleted successfully.');
    }
}
