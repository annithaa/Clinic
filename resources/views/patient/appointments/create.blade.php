<x-app-layout>
    <x-slot name="header">Book Appointment</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-8">
                    <form method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-6" id="appointmentForm">
                        @csrf

                        <!-- Symptoms / Reason -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Describe your symptoms / reason for visit <span class="text-red-500">*</span></label>
                            <textarea name="symptoms" id="symptoms" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50" placeholder="e.g., Headache, fever, cough, stomach pain..." required>{{ old('symptoms') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">We'll suggest the best doctor based on your symptoms</p>
                            @error('symptoms') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Suggested Doctor -->
                        <div id="doctorSuggestion" class="hidden">
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                                <div class="flex items-center space-x-2 mb-2">
                                    <i class="bi bi-robot text-blue-600"></i>
                                    <span class="text-sm font-medium text-blue-800">Recommended Specialist</span>
                                </div>
                                <p id="suggestedDoctor" class="text-sm text-blue-600"></p>
                            </div>
                        </div>

                        <!-- Select Doctor -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Doctor <span class="text-red-500">*</span></label>
                            <select name="doctor_id" id="doctor_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                                <option value="">-- Select Doctor --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" data-specialization="{{ strtolower($doctor->specialization) }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                        Dr. {{ $doctor->full_name }} - {{ $doctor->specialization }} ({{ $doctor->is_available ? 'Available' : 'Busy' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Date <span class="text-red-500">*</span></label>
                                <input type="date" name="appointment_date" id="appointment_date" min="{{ date('Y-m-d') }}" value="{{ old('appointment_date') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                                @error('appointment_date') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Time -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Time <span class="text-red-500">*</span></label>
                                <select name="appointment_time" id="appointment_time" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                                    <option value="">-- Select Time --</option>
                                    @foreach(['08:00','08:30','09:00','09:30','10:00','10:30','11:00','11:30','12:00','12:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30'] as $time)
                                        <option value="{{ $time }}" {{ old('appointment_time') === $time ? 'selected' : '' }}>{{ $time }}</option>
                                    @endforeach
                                </select>
                                @error('appointment_time') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Reason -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                            <textarea name="reason" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50" placeholder="Any additional information...">{{ old('reason') }}</textarea>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <a href="{{ route('patient.appointments.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
                                <i class="bi bi-arrow-left mr-1"></i> Back
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow hover:shadow-xl transition-all">
                                <i class="bi bi-calendar-check mr-2"></i> Request Appointment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>

    @push('scripts')
    <script>
        const symptomsInput = document.getElementById('symptoms');
        const doctorSelect = document.getElementById('doctor_id');
        const suggestionDiv = document.getElementById('doctorSuggestion');
        const suggestedDoctorP = document.getElementById('suggestedDoctor');

        const symptomToSpecialization = {
            'headache': ['neurology', 'general medicine', 'internal medicine'],
            'fever': ['general medicine', 'internal medicine', 'infectious disease'],
            'cough': ['pulmonology', 'general medicine', 'internal medicine'],
            'cold': ['general medicine', 'ent', 'pulmonology'],
            'flu': ['general medicine', 'internal medicine'],
            'stomach': ['gastroenterology', 'general medicine', 'internal medicine'],
            'abdominal': ['gastroenterology', 'general medicine', 'internal medicine'],
            'back pain': ['orthopedics', 'neurology', 'general medicine'],
            'joint': ['orthopedics', 'rheumatology', 'general medicine'],
            'skin': ['dermatology', 'general medicine'],
            'rash': ['dermatology', 'general medicine'],
            'eye': ['ophthalmology', 'general medicine'],
            'ear': ['ent', 'general medicine'],
            'throat': ['ent', 'general medicine', 'pulmonology'],
            'chest': ['cardiology', 'pulmonology', 'general medicine'],
            'heart': ['cardiology', 'general medicine'],
            'urinary': ['urology', 'nephrology', 'general medicine'],
            'pregnancy': ['gynecology', 'obstetrics'],
            'child': ['pediatrics', 'general medicine'],
            'baby': ['pediatrics', 'general medicine'],
            'dental': ['dentistry', 'general medicine'],
            'tooth': ['dentistry', 'general medicine'],
            'mental': ['psychiatry', 'psychology'],
            'anxiety': ['psychiatry', 'psychology'],
            'depression': ['psychiatry', 'psychology'],
            'diabetes': ['endocrinology', 'internal medicine', 'general medicine'],
            'thyroid': ['endocrinology', 'internal medicine'],
            'cancer': ['oncology', 'general medicine'],
            'allergy': ['immunology', 'general medicine', 'dermatology'],
            'fracture': ['orthopedics', 'general medicine'],
            'injury': ['orthopedics', 'general medicine', 'emergency'],
            'nutrition': ['nutrition', 'general medicine'],
            'weight': ['nutrition', 'endocrinology', 'general medicine'],
        };

        let suggestionTimer;
        symptomsInput.addEventListener('input', function() {
            clearTimeout(suggestionTimer);
            suggestionTimer = setTimeout(suggestDoctor, 500);
        });

        function suggestDoctor() {
            const text = symptomsInput.value.toLowerCase();
            if (text.length < 3) {
                suggestionDiv.classList.add('hidden');
                return;
            }

            // Find matching specializations
            const matchedSpecializations = new Set();
            Object.entries(symptomToSpecialization).forEach(([keyword, specializations]) => {
                if (text.includes(keyword)) {
                    specializations.forEach(s => matchedSpecializations.add(s.toLowerCase()));
                }
            });

            if (matchedSpecializations.size === 0) {
                suggestionDiv.classList.add('hidden');
                return;
            }

            // Find doctors matching specializations
            const options = doctorSelect.options;
            let foundDoctors = [];
            for (let i = 1; i < options.length; i++) {
                const spec = options[i].dataset.specialization?.toLowerCase() || '';
                for (const ms of matchedSpecializations) {
                    if (spec.includes(ms) || ms.includes(spec)) {
                        foundDoctors.push(options[i].text);
                        break;
                    }
                }
            }

            if (foundDoctors.length > 0) {
                suggestedDoctorP.textContent = 'We recommend: ' + foundDoctors.slice(0, 3).join(', ');
                suggestionDiv.classList.remove('hidden');
            } else {
                suggestionDiv.classList.add('hidden');
            }
        }
    </script>
    @endpush
</x-app-layout>
