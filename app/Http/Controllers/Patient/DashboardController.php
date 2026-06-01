<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Bill;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $patient = Patient::where('user_id', Auth::id())->first();
        
        $upcomingAppointments = collect();
        $pastAppointments = collect();
        $medicalRecords = collect();
        $pendingBills = collect();
        $totalPaid = 0;

        if ($patient) {
            $upcomingAppointments = Appointment::with('doctor')
                ->where('patient_id', $patient->id)
                ->where('appointment_date', '>=', Carbon::today())
                ->whereIn('status', ['approved', 'pending'])
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->get();

            $pastAppointments = Appointment::with('doctor')
                ->where('patient_id', $patient->id)
                ->where(function ($q) {
                    $q->where('appointment_date', '<', Carbon::today())
                      ->orWhere('status', 'completed')
                      ->orWhere('status', 'cancelled');
                })
                ->latest()
                ->take(5)
                ->get();

            $medicalRecords = MedicalRecord::with('doctor')
                ->where('patient_id', $patient->id)
                ->latest()
                ->take(5)
                ->get();

            $pendingBills = Bill::with('appointment.doctor')
                ->where('patient_id', $patient->id)
                ->where('status', 'pending')
                ->get();

            $totalPaid = Bill::where('patient_id', $patient->id)
                ->where('status', 'paid')
                ->sum('total');
        }

        $doctors = \App\Models\Doctor::where('is_available', true)->get();

        return view('patient.dashboard', compact(
            'patient',
            'upcomingAppointments',
            'pastAppointments',
            'medicalRecords',
            'pendingBills',
            'doctors',
            'totalPaid'
        ));
    }
}
