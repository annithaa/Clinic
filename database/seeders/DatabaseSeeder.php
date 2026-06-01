<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin (auto-approved)
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@clinic.app',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '+250788000000',
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        // Create Doctor user & profile (auto-approved)
        $doctorUser = User::create([
            'name' => 'Dr. Mugisha Jean',
            'email' => 'dr.mugisha@clinic.app',
            'password' => Hash::make('doctor123'),
            'role' => 'doctor',
            'phone' => '+250788000001',
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        Doctor::create([
            'full_name' => 'Dr. Mugisha Jean',
            'specialization' => 'General Medicine',
            'phone' => '+250788000001',
            'email' => 'dr.mugisha@clinic.app',
            'consultation_fee' => 50.00,
            'qualifications' => 'MD, University of Rwanda',
            'bio' => 'Experienced general practitioner with over 10 years of experience.',
            'is_available' => true,
            'user_id' => $doctorUser->id,
        ]);

        // Create Receptionist (auto-approved)
        User::create([
            'name' => 'Receptionist',
            'email' => 'reception@clinic.app',
            'password' => Hash::make('recep123'),
            'role' => 'receptionist',
            'phone' => '+250788000003',
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        // Create a sample patient (auto-approved)
        $patientUser = User::create([
            'name' => 'Patient Test',
            'email' => 'patient@clinic.app',
            'password' => Hash::make('patient123'),
            'role' => 'patient',
            'phone' => '+250788000004',
            'is_approved' => true,
            'email_verified_at' => now(),
        ]);

        Patient::create([
            'patient_number' => 'PAT-' . strtoupper(substr(md5(time()), 0, 8)),
            'full_name' => 'Patient Test',
            'gender' => 'male',
            'date_of_birth' => '1990-05-15',
            'phone' => '+250788000004',
            'address' => 'Kigali, Rwanda',
            'emergency_contact' => '+250788000005',
            'user_id' => $patientUser->id,
        ]);

        // Seed symptom-specialization mappings for doctor auto-assignment
        $symptomMappings = [
            // General Medicine
            ['symptom_keyword' => 'fever', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'headache', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'cough', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'cold', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'flu', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'body pain', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'fatigue', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'dizziness', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'nausea', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'vomiting', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'diarrhea', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'stomach ache', 'specialization' => 'General Medicine', 'priority' => 1],
            ['symptom_keyword' => 'chest pain', 'specialization' => 'General Medicine', 'priority' => 2],
            // Pediatrics (children)
            ['symptom_keyword' => 'child', 'specialization' => 'Pediatrics', 'priority' => 10],
            ['symptom_keyword' => 'baby', 'specialization' => 'Pediatrics', 'priority' => 10],
            ['symptom_keyword' => 'infant', 'specialization' => 'Pediatrics', 'priority' => 10],
            ['symptom_keyword' => 'children', 'specialization' => 'Pediatrics', 'priority' => 10],
            ['symptom_keyword' => 'vaccination', 'specialization' => 'Pediatrics', 'priority' => 5],
            ['symptom_keyword' => 'growth', 'specialization' => 'Pediatrics', 'priority' => 5],
            ['symptom_keyword' => 'measles', 'specialization' => 'Pediatrics', 'priority' => 5],
            ['symptom_keyword' => 'chicken pox', 'specialization' => 'Pediatrics', 'priority' => 5],
        ];

        foreach ($symptomMappings as $mapping) {
            \App\Models\SymptomSpecialization::create($mapping);
        }

        // Register doctor specializations
        $doctor1 = \App\Models\Doctor::where('email', 'dr.mugisha@clinic.app')->first();
        if ($doctor1) {
            \App\Models\DoctorSpecialization::create([
                'doctor_id' => $doctor1->id,
                'specialization' => 'General Medicine',
                'sub_specialization' => 'Internal Medicine',
            ]);
        }


    }
}
