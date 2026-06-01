<x-app-layout>
    <x-slot name="header">Book Appointment</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-8">
                    <form method="POST" action="{{ route('receptionist.appointments.store') }}" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                                <select name="patient_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50">
                                    <option value="">Select Patient</option>
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>{{ $patient->full_name }} ({{ $patient->patient_number }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Doctor <span class="text-red-500">*</span></label>
                                <select name="doctor_id" id="doctor_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50">
                                    <option value="">Select Doctor</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>Dr. {{ $doctor->full_name }} ({{ $doctor->specialization }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                                <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date') }}" required min="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Time <span class="text-red-500">*</span></label>
                                <select name="appointment_time" id="appointment_time" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50">
                                    <option value="">Select Time</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Reason for Visit</label>
                                <textarea name="reason" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50">{{ old('reason') }}</textarea>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <a href="{{ route('receptionist.appointments.index') }}" class="text-sm text-gray-600 hover:text-gray-800"><i class="bi bi-arrow-left mr-1"></i> Back</a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">
                                <i class="bi bi-calendar-check mr-2"></i> Book Appointment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>

@push('scripts')
<script>
    document.getElementById('doctor_id')?.addEventListener('change', loadSlots);
    document.getElementById('appointment_date')?.addEventListener('change', loadSlots);

    function loadSlots() {
        const doctorId = document.getElementById('doctor_id').value;
        const date = document.getElementById('appointment_date').value;
        const timeSelect = document.getElementById('appointment_time');

        if (!doctorId || !date) return;

        fetch(`{{ route("receptionist.available-slots") }}?doctor_id=${doctorId}&date=${date}`)
            .then(r => r.json())
            .then(slots => {
                timeSelect.innerHTML = '<option value="">Select Time</option>';
                slots.forEach(slot => {
                    const opt = document.createElement('option');
                    opt.value = slot.time;
                    opt.textContent = slot.time;
                    opt.disabled = !slot.available;
                    if (!slot.available) opt.textContent += ' (Booked)';
                    timeSelect.appendChild(opt);
                });
            });
    }
</script>
@endpush
