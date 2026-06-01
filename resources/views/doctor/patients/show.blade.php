<x-app-layout>
    <x-slot name="header">Patient Records: {{ $patient->full_name }}</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold text-2xl">{{ substr($patient->full_name, 0, 1) }}</div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">{{ $patient->full_name }}</h2>
                            <p class="text-sm text-gray-500">{{ $patient->patient_number }} | {{ $patient->phone }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Medical History</h3>
                    @if($patient->medicalRecords->count() > 0)
                        <div class="space-y-4">
                            @foreach($patient->medicalRecords as $record)
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm font-semibold text-gray-900"><i class="bi bi-calendar3 mr-1 text-blue-500"></i>{{ $record->visit_date->format('M d, Y') }}</span>
                                        <a href="{{ route('doctor.medical-records.show', $record) }}" class="text-xs text-blue-600 hover:text-blue-800">View <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                    <p class="text-xs text-gray-500 mb-1">Diagnosis</p>
                                    <p class="text-sm text-gray-900">{{ $record->diagnosis }}</p>
                                    @if($record->prescription)
                                        <p class="text-xs text-gray-500 mt-2 mb-1">Prescription</p>
                                        <p class="text-sm text-gray-700">{{ $record->prescription }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center py-8 text-gray-500">No medical records found for this patient.</p>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
