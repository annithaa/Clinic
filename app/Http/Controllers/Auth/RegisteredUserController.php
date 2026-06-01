<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:patient,doctor,receptionist'],
            'specialization' => ['required_if:role,doctor', 'nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        // If user registered as doctor, create doctor profile
        if ($request->role === 'doctor') {
            $doctor = \App\Models\Doctor::create([
                'full_name' => $request->name,
                'specialization' => $request->specialization ?? 'General Medicine',
                'phone' => $request->phone ?? '',
                'email' => $request->email,
                'consultation_fee' => 0,
                'is_available' => true,
                'user_id' => $user->id,
            ]);
        }

        // If user registered as patient, create patient profile
        if ($request->role === 'patient') {
            \App\Models\Patient::create([
                'patient_number' => 'PAT-' . strtoupper(\Illuminate\Support\Str::random(8)),
                'full_name' => $request->name,
                'gender' => 'other',
                'date_of_birth' => now()->subYears(18),
                'phone' => $request->phone ?? '',
                'user_id' => $user->id,
            ]);
        }

        Auth::login($user);

        $message = 'Account created successfully!';
        if ($request->role === 'doctor') {
            $message = 'Doctor account created successfully! Your login credentials — Email: ' . $request->email . ', Password: ' . $request->password . '. Please save these credentials.';
        }

        return redirect(route('dashboard', absolute: false))
            ->with('success', $message);
    }
}
