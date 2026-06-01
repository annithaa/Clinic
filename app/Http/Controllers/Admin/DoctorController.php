<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%")
                  ->orWhere('specialization', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $doctors = $query->latest()->paginate(15);
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('admin.doctors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:doctors,email|unique:users,email',
            'consultation_fee' => 'required|numeric|min:0',
            'qualifications' => 'nullable|string',
            'bio' => 'nullable|string',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'doctor',
            'phone' => $validated['phone'],
        ]);

        $doctor = Doctor::create([
            'full_name' => $validated['full_name'],
            'specialization' => $validated['specialization'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'consultation_fee' => $validated['consultation_fee'],
            'qualifications' => $validated['qualifications'],
            'bio' => $validated['bio'],
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor registered successfully. Login credentials — Email: ' . $validated['email'] . ', Password: ' . $validated['password']);
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['appointments.patient', 'medicalRecords.patient']);
        return view('admin.doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        return view('admin.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'consultation_fee' => 'required|numeric|min:0',
            'qualifications' => 'nullable|string',
            'bio' => 'nullable|string',
            'is_available' => 'boolean',
        ]);

        $doctor->update($validated);

        if ($doctor->user) {
            $doctor->user->update([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
            ]);
        }

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->user) {
            $doctor->user->delete();
        }
        $doctor->delete();

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor deleted successfully.');
    }
}
