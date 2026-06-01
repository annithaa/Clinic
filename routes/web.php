<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\MedicalRecordController as AdminMedicalRecordController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Doctor\MedicalRecordController as DoctorMedicalRecordController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\PatientController as DoctorPatientController;
use App\Http\Controllers\Receptionist\AppointmentController as ReceptionistAppointmentController;
use App\Http\Controllers\Receptionist\PatientController as ReceptionistPatientController;
use App\Http\Controllers\Receptionist\PaymentController as ReceptionistPaymentController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\PaymentController as PatientPaymentController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public bill verification (no auth needed)
Route::get('/bill/verify/{bill}', [PatientPaymentController::class, 'verifyBill'])->name('bill.verify');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('patients', AdminPatientController::class);
    Route::resource('doctors', AdminDoctorController::class);
    Route::resource('appointments', AdminAppointmentController::class);
    Route::put('appointments/{appointment}/approve', [AdminAppointmentController::class, 'approve'])->name('appointments.approve');
    Route::put('appointments/{appointment}/cancel', [AdminAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::put('appointments/{appointment}/complete', [AdminAppointmentController::class, 'complete'])->name('appointments.complete');
    Route::get('calendar', [AdminAppointmentController::class, 'calendar'])->name('appointments.calendar');
    Route::resource('medical-records', AdminMedicalRecordController::class);
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::get('users/pending-approval', [AdminUserController::class, 'pendingApproval'])->name('users.pending-approval');
    Route::post('users/{user}/approve', [AdminUserController::class, 'approve'])->name('users.approve');
    Route::post('users/approve-bulk', [AdminUserController::class, 'approveBulk'])->name('users.approve-bulk');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    
    // Payments
    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::put('payments/{payment}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');
    Route::get('payments/report', [AdminPaymentController::class, 'report'])->name('payments.report');
    
    // Reports
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('reports/daily', [AdminReportController::class, 'daily'])->name('reports.daily');
    Route::get('reports/monthly', [AdminReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('reports/doctor-workload', [AdminReportController::class, 'doctorWorkload'])->name('reports.doctor-workload');
    Route::get('reports/patient-statistics', [AdminReportController::class, 'patientStatistics'])->name('reports.patient-statistics');
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('appointments', [DoctorAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/pending', [DoctorAppointmentController::class, 'pending'])->name('appointments.pending');
    Route::put('appointments/{appointment}/accept', [DoctorAppointmentController::class, 'accept'])->name('appointments.accept');
    Route::put('appointments/{appointment}/reject', [DoctorAppointmentController::class, 'reject'])->name('appointments.reject');
    Route::put('appointments/{appointment}/complete', [DoctorAppointmentController::class, 'complete'])->name('appointments.complete');
    Route::get('patients', [DoctorPatientController::class, 'index'])->name('patients.index');
    Route::get('patients/{patient}', [DoctorPatientController::class, 'show'])->name('patients.show');
    Route::resource('medical-records', DoctorMedicalRecordController::class);
    
    // Bills & Payments
    Route::get('bills', [\App\Http\Controllers\Doctor\BillController::class, 'index'])->name('bills.index');
    Route::get('bills/create', [\App\Http\Controllers\Doctor\BillController::class, 'create'])->name('bills.create');
    Route::post('bills', [\App\Http\Controllers\Doctor\BillController::class, 'store'])->name('bills.store');
    Route::get('bills/{bill}', [\App\Http\Controllers\Doctor\BillController::class, 'show'])->name('bills.show');
    Route::get('payments', [\App\Http\Controllers\Doctor\BillController::class, 'payments'])->name('payments.index');
    Route::put('payments/{payment}/accept', [\App\Http\Controllers\Doctor\BillController::class, 'acceptPayment'])->name('payments.accept');
});

// Receptionist Routes
Route::middleware(['auth', 'role:receptionist'])->prefix('receptionist')->name('receptionist.')->group(function () {
    Route::get('appointments', [ReceptionistAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [ReceptionistAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [ReceptionistAppointmentController::class, 'store'])->name('appointments.store');
    Route::put('appointments/{appointment}/approve', [ReceptionistAppointmentController::class, 'approve'])->name('appointments.approve');
    Route::put('appointments/{appointment}/cancel', [ReceptionistAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('appointments/{appointment}/print', [ReceptionistAppointmentController::class, 'print'])->name('appointments.print');
    Route::get('schedule', [ReceptionistAppointmentController::class, 'schedule'])->name('schedule');
    Route::get('available-slots', [ReceptionistAppointmentController::class, 'getAvailableSlots'])->name('available-slots');
    Route::resource('patients', ReceptionistPatientController::class)->only(['index', 'create', 'store', 'show']);
    
    // Payments
    Route::get('payments', [ReceptionistPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/create', [ReceptionistPaymentController::class, 'create'])->name('payments.create');
    Route::post('payments', [ReceptionistPaymentController::class, 'store'])->name('payments.store');
    Route::get('payments/{payment}', [ReceptionistPaymentController::class, 'show'])->name('payments.show');
    Route::get('payments/{payment}/print', [ReceptionistPaymentController::class, 'printReceipt'])->name('payments.print');
    Route::get('payments/reports', [ReceptionistPaymentController::class, 'reports'])->name('payments.reports');
});

// Patient Routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
    Route::get('appointments', [PatientAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [PatientAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [PatientAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('appointments/{appointment}', [PatientAppointmentController::class, 'show'])->name('appointments.show');
    Route::put('appointments/{appointment}/cancel', [PatientAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('doctors-by-symptoms', [PatientAppointmentController::class, 'getDoctorsBySpecialization'])->name('doctors-by-symptoms');
    
    // Payments
    Route::get('payments', [PatientPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/bill/{bill}', [PatientPaymentController::class, 'showBill'])->name('payments.bill');
    Route::post('payments/bill/{bill}/pay', [PatientPaymentController::class, 'payBill'])->name('payments.pay');
    Route::get('payments/bill/{bill}/print', [PatientPaymentController::class, 'printBill'])->name('payments.print');
});

require __DIR__.'/auth.php';
