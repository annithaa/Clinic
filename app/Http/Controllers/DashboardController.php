<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\User;
use App\Models\Bill;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Route to dedicated dashboard controllers if available
        if ($user->isPatient()) {
            return app(\App\Http\Controllers\Patient\DashboardController::class)->index();
        }

        return match ($user->role) {
            'admin' => $this->adminDashboard(),
            'doctor' => $this->doctorDashboard(),
            'receptionist' => $this->receptionistDashboard(),
            default => redirect()->route('login'),
        };
    }

    public function adminDashboard()
    {
        $totalPatients = Patient::count();
        $totalDoctors = Doctor::count();
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::whereDate('appointment_date', Carbon::today())->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $totalRevenue = \App\Models\Payment::where('status', 'completed')->sum('amount');
        $pendingApprovals = User::where('is_approved', false)->where('role', '!=', 'admin')->count();
        $upcomingAppointments = Appointment::where('appointment_date', '>=', Carbon::today())
            ->where('status', 'approved')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(10)
            ->get();
        $recentAppointments = Appointment::with(['patient', 'doctor'])
            ->latest()
            ->take(5)
            ->get();
        // Use database-agnostic date extraction
        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "strftime('%m', appointment_date) as month"
            : 'MONTH(appointment_date) as month';

        $appointmentsByMonth = Appointment::selectRaw($monthExpr . ', COUNT(*) as count')
            ->whereYear('appointment_date', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('count', 'month');

        return view('admin.dashboard', compact(
            'totalPatients',
            'totalDoctors',
            'totalAppointments',
            'todayAppointments',
            'pendingAppointments',
            'completedAppointments',
            'totalRevenue',
            'pendingApprovals',
            'upcomingAppointments',
            'recentAppointments',
            'appointmentsByMonth'
        ));
    }

    public function doctorDashboard()
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();
        
        if (!$doctor) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your doctor profile.');
        }

        $todayPatients = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', Carbon::today())
            ->count();
        $pendingCount = Appointment::where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->count();
        $upcomingConsultations = Appointment::with('patient')
            ->where('doctor_id', $doctor->id)
            ->where('appointment_date', '>=', Carbon::today())
            ->whereIn('status', ['approved', 'pending'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(10)
            ->get();
        $totalPatients = Appointment::where('doctor_id', $doctor->id)
            ->distinct('patient_id')
            ->count('patient_id');
        $recentRecords = MedicalRecord::with('patient')
            ->where('doctor_id', $doctor->id)
            ->latest()
            ->take(5)
            ->get();
        
        // Payment notifications - new payments not yet accepted by doctor
        $newPayments = \App\Models\Payment::with(['appointment.patient'])
            ->whereHas('appointment', function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })
            ->where('status', 'completed')
            ->whereNull('received_by')
            ->latest()
            ->take(5)
            ->get();
        
        $newPaymentCount = $newPayments->count();
        
        $pendingBillsCount = \App\Models\Bill::whereHas('appointment', function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })
            ->where('status', 'pending')
            ->count();

        return view('doctor.dashboard', compact(
            'doctor',
            'todayPatients',
            'pendingCount',
            'upcomingConsultations',
            'totalPatients',
            'recentRecords',
            'newPayments',
            'newPaymentCount',
            'pendingBillsCount'
        ));
    }

    public function receptionistDashboard()
    {
        $todaySchedule = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_time')
            ->get();
        $pendingAppointments = Appointment::with(['patient', 'doctor'])
            ->where('status', 'pending')
            ->whereDate('appointment_date', '>=', Carbon::today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(10)
            ->get();
        $todayCount = $todaySchedule->count();
        $pendingCount = Appointment::where('status', 'pending')->count();
        $todayCompleted = Appointment::whereDate('appointment_date', Carbon::today())
            ->where('status', 'completed')
            ->count();
        $todayRevenue = \App\Models\Payment::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->sum('amount');

        return view('receptionist.dashboard', compact(
            'todaySchedule',
            'pendingAppointments',
            'todayCount',
            'pendingCount',
            'todayCompleted',
            'todayRevenue'
        ));
    }
}
