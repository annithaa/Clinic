<x-app-layout>
    <x-slot name="header">Patient Details - {{ $patient->full_name }}</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Patient Info Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-teal-400 px-8 py-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="bi bi-person-circle text-white text-3xl"></i>
                            </div>
                            <div class="text-white">
                                <h2 class="text-2xl font-bold font-poppins">{{ $patient->full_name }}</h2>
                                <p class="text-blue-100">Patient #{{ $patient->patient_number }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <p class="text-sm text-gray-500">Gender</p>
                                <p class="text-sm font-semibold text-gray-900 mt-1 capitalize">{{ $patient->gender }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Date of Birth</p>
                                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->date_of_birth->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Phone</p>
                                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->phone }}</p>
                            </div>
                            @if($patient->address)
                            <div>
                                <p class="text-sm text-gray-500">Address</p>
                                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->address }}</p>
                            </div>
                            @endif
                            @if($patient->emergency_contact)
                            <div>
                                <p class="text-sm text-gray-500">Emergency Contact</p>
                                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->emergency_contact }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-sm text-gray-500">Registered</p>
                                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $patient->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appointments History -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Appointment History</h3>
                        <a href="{{ route('receptionist.appointments.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl hover:shadow-lg transition-all">
                            <i class="bi bi-plus-circle mr-1"></i> Book Appointment
                        </a>
                    </div>
                    @if($patient->appointments->count() > 0)
                        <div class="space-y-3">
                            @foreach($patient->appointments as $appointment)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                            <i class="bi bi-calendar-check"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">Dr. {{ $appointment->doctor->full_name ?? 'Unknown' }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }} at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium 
                                        @if($appointment->status === 'completed') bg-green-100 text-green-800
                                        @elseif($appointment->status === 'approved') bg-blue-100 text-blue-800
                                        @elseif($appointment->status === 'pending') bg-amber-100 text-amber-800
                                        @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="bi bi-inbox text-4xl"></i>
                            <p class="mt-2">No appointments found for this patient</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
