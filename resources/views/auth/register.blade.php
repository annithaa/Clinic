<x-guest-layout>
    <div class="relative">
        <!-- Background -->
        <div class="fixed inset-0 bg-gradient-to-br from-blue-50 via-white to-teal-50"></div>
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-teal-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        </div>

        <div class="relative min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-md mt-2 px-6">
                <div class="bg-white/80 backdrop-blur-xl shadow-2xl rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-teal-50">
                        <h2 class="text-2xl font-bold text-gray-900 font-poppins">Create Account</h2>
                        <p class="text-sm text-gray-600 mt-1">Join Smart Clinic Management System</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="px-8 py-6 space-y-5">
                        @csrf

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Full Name')" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-person-circle text-gray-400"></i>
                                </div>
                                <x-text-input id="name" class="block mt-1 w-full pl-10" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Dr. John Doe" />
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email Address -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-envelope text-gray-400"></i>
                                </div>
                                <x-text-input id="email" class="block mt-1 w-full pl-10" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="doctor@clinic.com" />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Role Selection -->
                        <div>
                            <x-input-label for="role" :value="__('I want to register as')" />
                            <div class="mt-2 grid grid-cols-3 gap-3">
                                <label class="relative flex flex-col items-center p-3 border-2 rounded-xl cursor-pointer transition-all duration-200 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-gray-200 hover:border-blue-300">
                                    <input type="radio" name="role" value="patient" class="sr-only" {{ old('role') === 'patient' ? 'checked' : '' }} required>
                                    <i class="bi bi-person-hearts text-2xl text-green-500"></i>
                                    <span class="text-xs font-medium text-gray-700 mt-1">Patient</span>
                                </label>
                                <label class="relative flex flex-col items-center p-3 border-2 rounded-xl cursor-pointer transition-all duration-200 has-[:checked]:border-teal-500 has-[:checked]:bg-teal-50 border-gray-200 hover:border-teal-300">
                                    <input type="radio" name="role" value="doctor" class="sr-only" {{ old('role') === 'doctor' ? 'checked' : '' }} required>
                                    <i class="bi bi-person-badge text-2xl text-teal-500"></i>
                                    <span class="text-xs font-medium text-gray-700 mt-1">Doctor</span>
                                </label>
                                <label class="relative flex flex-col items-center p-3 border-2 rounded-xl cursor-pointer transition-all duration-200 has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 border-gray-200 hover:border-amber-300">
                                    <input type="radio" name="role" value="receptionist" class="sr-only" {{ old('role') === 'receptionist' ? 'checked' : '' }} required>
                                    <i class="bi bi-headset text-2xl text-amber-500"></i>
                                    <span class="text-xs font-medium text-gray-700 mt-1">Receptionist</span>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <!-- Specialization (for doctors) -->
                        <div id="specializationField" class="hidden">
                            <x-input-label for="specialization" :value="__('Specialization')" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-mortarboard text-gray-400"></i>
                                </div>
                                <select id="specialization" name="specialization" class="block mt-1 w-full pl-10 px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white/50">
                                    <option value="">-- Select Specialization --</option>
                                    <option value="General Medicine" {{ old('specialization') === 'General Medicine' ? 'selected' : '' }}>General Medicine</option>
                                    <option value="Pediatrics" {{ old('specialization') === 'Pediatrics' ? 'selected' : '' }}>Pediatrics</option>
                                    <option value="Cardiology" {{ old('specialization') === 'Cardiology' ? 'selected' : '' }}>Cardiology</option>
                                    <option value="Dermatology" {{ old('specialization') === 'Dermatology' ? 'selected' : '' }}>Dermatology</option>
                                    <option value="Neurology" {{ old('specialization') === 'Neurology' ? 'selected' : '' }}>Neurology</option>
                                    <option value="Orthopedics" {{ old('specialization') === 'Orthopedics' ? 'selected' : '' }}>Orthopedics</option>
                                    <option value="Ophthalmology" {{ old('specialization') === 'Ophthalmology' ? 'selected' : '' }}>Ophthalmology</option>
                                    <option value="ENT" {{ old('specialization') === 'ENT' ? 'selected' : '' }}>ENT</option>
                                    <option value="Psychiatry" {{ old('specialization') === 'Psychiatry' ? 'selected' : '' }}>Psychiatry</option>
                                    <option value="Gynecology" {{ old('specialization') === 'Gynecology' ? 'selected' : '' }}>Gynecology</option>
                                    <option value="Dentistry" {{ old('specialization') === 'Dentistry' ? 'selected' : '' }}>Dentistry</option>
                                </select>
                            </div>
                            <x-input-error :messages="$errors->get('specialization')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-lock text-gray-400"></i>
                                </div>
                                <x-text-input id="password" class="block mt-1 w-full pl-10" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" />
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-lock-fill text-gray-400"></i>
                                </div>
                                <x-text-input id="password_confirmation" class="block mt-1 w-full pl-10" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password" />
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <a class="text-sm text-gray-600 hover:text-blue-600 transition-colors" href="{{ route('login') }}">
                                Already registered?
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-blue-600 hover:to-teal-500 transition-all duration-200">
                                Register <i class="bi bi-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[name="role"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const specField = document.getElementById('specializationField');
                    const specSelect = document.getElementById('specialization');
                    if (specField && specSelect) {
                        if (this.value === 'doctor') {
                            specField.classList.remove('hidden');
                            specSelect.required = true;
                        } else {
                            specField.classList.add('hidden');
                            specSelect.required = false;
                            specSelect.value = '';
                        }
                    }
                });
                // Check on page load if doctor was previously selected
                if (radio.checked && radio.value === 'doctor') {
                    const specField = document.getElementById('specializationField');
                    const specSelect = document.getElementById('specialization');
                    if (specField && specSelect) {
                        specField.classList.remove('hidden');
                        specSelect.required = true;
                    }
                }
            });
        });
    </script>
</x-guest-layout>
