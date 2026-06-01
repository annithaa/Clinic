<x-app-layout>
    <x-slot name="header">Edit Medical Record</x-slot>
    <x-slot name="slot">
        <div class="py-8"><div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-8">
                <form method="POST" action="{{ route('admin.medical-records.update', $medicalRecord) }}" class="space-y-6">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                            <select name="patient_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                                @foreach($patients as $p)
                                    <option value="{{ $p->id }}" {{ old('patient_id', $medicalRecord->patient_id) == $p->id ? 'selected' : '' }}>{{ $p->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Doctor</label>
                            <select name="doctor_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                                @foreach($doctors as $d)
                                    <option value="{{ $d->id }}" {{ old('doctor_id', $medicalRecord->doctor_id) == $d->id ? 'selected' : '' }}>Dr. {{ $d->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Appointment</label>
                            <select name="appointment_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                                <option value="">None</option>
                                @foreach($appointments as $a)
                                    <option value="{{ $a->id }}" {{ old('appointment_id', $medicalRecord->appointment_id) == $a->id ? 'selected' : '' }}>#{{ $a->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Visit Date</label>
                            <input type="date" name="visit_date" value="{{ old('visit_date', $medicalRecord->visit_date->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Symptoms</label>
                            <textarea name="symptoms" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">{{ old('symptoms', $medicalRecord->symptoms) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Diagnosis</label>
                            <textarea name="diagnosis" rows="3" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">{{ old('diagnosis', $medicalRecord->diagnosis) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prescription</label>
                            <textarea name="prescription" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">{{ old('prescription', $medicalRecord->prescription) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Treatment Notes</label>
                            <textarea name="treatment_notes" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">{{ old('treatment_notes', $medicalRecord->treatment_notes) }}</textarea>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.medical-records.index') }}" class="text-sm text-gray-600"><i class="bi bi-arrow-left mr-1"></i> Back</a>
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow hover:shadow-xl transition-all">
                            <i class="bi bi-save mr-2"></i> Update Record
                        </button>
                    </div>
                </form>
            </div>
        </div></div>
    </x-slot>
</x-app-layout>
