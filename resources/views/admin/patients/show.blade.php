<x-app-layout>
    <x-slot name="header">Patient Details: {{ $patient->full_name }}</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Patient Info Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold text-2xl">
                                {{ substr($patient->full_name, 0, 1) }}
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 font-poppins">{{ $patient->full_name }}</h2>
                                <div class="flex items-center space-x-3 mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $patient->patient_number }}</span>
                                    <span class="text-sm text-gray-500"><i class="bi bi-telephone mr-1"></i>{{ $patient->phone }}</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.patients.edit', $patient) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
                            <i class="bi bi-pencil mr-1.5"></i> Edit
                        </a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Gender</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ ucfirst($patient->gender) }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Date of Birth</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->date_of_birth->format('M d, Y') }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Emergency Contact</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->emergency_contact ?? 'N/A' }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Address</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->address ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Appointments History -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Appointment History</h3>
                    @if($patient->appointments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                        <th class="px-4 py-3">Date</th>
                                        <th class="px-4 py-3">Doctor</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3">Notes</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($patient->appointments as $appt)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $appt->appointment_date->format('M d, Y') }} <span class="text-gray-500">{{ substr($appt->appointment_time, 0, 5) }}</span></td>
                                            <td class="px-4 py-3 text-sm text-gray-600">Dr. {{ $appt->doctor->full_name ?? 'N/A' }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                    @if($appt->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($appt->status === 'pending') bg-amber-100 text-amber-800
                                                    @elseif($appt->status === 'approved') bg-blue-100 text-blue-800
                                                    @elseif($appt->status === 'cancelled') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst($appt->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500 max-w-xs truncate">{{ $appt->notes ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">No appointments found.</p>
                    @endif
                </div>

                <!-- Medical Records -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Medical Records</h3>
                    @if($patient->medicalRecords->count() > 0)
                        <div class="space-y-4">
                            @foreach($patient->medicalRecords as $record)
                                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center space-x-2">
                                            <i class="bi bi-file-text text-blue-500"></i>
                                            <span class="text-sm font-semibold text-gray-900">Visit: {{ $record->visit_date->format('M d, Y') }}</span>
                                        </div>
                                        <span class="text-xs text-gray-500">Dr. {{ $record->doctor->full_name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="space-y-2">
                                        <p><span class="text-xs font-medium text-gray-500">Diagnosis:</span> <span class="text-sm text-gray-700">{{ $record->diagnosis }}</span></p>
                                        @if($record->prescription)
                                            <p><span class="text-xs font-medium text-gray-500">Prescription:</span> <span class="text-sm text-gray-700">{{ $record->prescription }}</span></p>
                                        @endif
                                        @if($record->treatment_notes)
                                            <p><span class="text-xs font-medium text-gray-500">Notes:</span> <span class="text-sm text-gray-700">{{ $record->treatment_notes }}</span></p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">No medical records found.</p>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
