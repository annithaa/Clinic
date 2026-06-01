<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$doctor) {
            return redirect()->route('dashboard')->with('error', 'Doctor profile not found.');
        }

        $query = Patient::whereHas('appointments', function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        });

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%")
                  ->orWhere('patient_number', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        $patients = $query->latest()->paginate(15);
        return view('doctor.patients.index', compact('patients'));
    }

    public function show(Patient $patient)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        if (!$patient->appointments()->where('doctor_id', $doctor->id)->exists()) {
            abort(403);
        }
        $patient->load(['medicalRecords' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id)->latest();
        }]);
        return view('doctor.patients.show', compact('patient'));
    }
}
