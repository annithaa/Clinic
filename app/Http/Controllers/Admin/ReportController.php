<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\MedicalRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function daily(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();
        
        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', $date)
            ->orderBy('appointment_time')
            ->get();

        $totalAppointments = $appointments->count();
        $completedAppointments = $appointments->where('status', 'completed')->count();
        $cancelledAppointments = $appointments->where('status', 'cancelled')->count();
        $pendingAppointments = $appointments->where('status', 'pending')->count();
        $approvedAppointments = $appointments->where('status', 'approved')->count();

        return view('admin.reports.daily', compact(
            'date',
            'appointments',
            'totalAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'pendingAppointments',
            'approvedAppointments'
        ));
    }

    public function monthly(Request $request)
    {
        $month = $request->month ?? Carbon::now()->month;
        $year = $request->year ?? Carbon::now()->year;

        $startDate = Carbon::create($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();

        $appointments = Appointment::with(['patient', 'doctor'])
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->get();

        $totalAppointments = $appointments->count();
        $completedAppointments = $appointments->where('status', 'completed')->count();
        $cancelledAppointments = $appointments->where('status', 'cancelled')->count();
        
        $appointmentsByDay = $appointments->groupBy(function ($app) {
            return Carbon::parse($app->appointment_date)->format('Y-m-d');
        })->map->count();

        return view('admin.reports.monthly', compact(
            'month',
            'year',
            'appointments',
            'totalAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'appointmentsByDay',
            'startDate',
            'endDate'
        ));
    }

    public function doctorWorkload(Request $request)
    {
        $doctors = Doctor::withCount(['appointments' => function ($query) {
            $query->whereMonth('appointment_date', Carbon::now()->month)
                  ->whereYear('appointment_date', Carbon::now()->year);
        }])->get();

        $doctorStats = $doctors->map(function ($doctor) {
            $completed = Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'completed')
                ->whereMonth('appointment_date', Carbon::now()->month)
                ->count();
            $cancelled = Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'cancelled')
                ->whereMonth('appointment_date', Carbon::now()->month)
                ->count();
            
            return [
                'doctor' => $doctor,
                'total' => $doctor->appointments_count,
                'completed' => $completed,
                'cancelled' => $cancelled,
            ];
        });

        return view('admin.reports.doctor-workload', compact('doctorStats'));
    }

    public function patientStatistics(Request $request)
    {
        $totalPatients = Patient::count();
        $patientsWithAppointments = Patient::has('appointments')->count();
        $patientsWithoutAppointments = Patient::doesntHave('appointments')->count();
        
        $genderDistribution = Patient::selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender');

        $topPatients = Patient::withCount('appointments')
            ->orderBy('appointments_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.reports.patient-statistics', compact(
            'totalPatients',
            'patientsWithAppointments',
            'patientsWithoutAppointments',
            'genderDistribution',
            'topPatients'
        ));
    }
}
