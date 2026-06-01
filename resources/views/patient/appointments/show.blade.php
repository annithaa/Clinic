<x-app-layout>
    <x-slot name="header">Appointment Details</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Appointment Detail Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-blue-500 to-teal-400 p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold font-poppins">Appointment Details</h2>
                                <p class="text-blue-100 mt-1">#{{ $appointment->id }}</p>
                            </div>
                            <span class="inline-flex px-4 py-2 rounded-full text-sm font-medium bg-white/20 text-white backdrop-blur-sm
                                @if($appointment->status === 'completed') bg-green-500/30
                                @elseif($appointment->status === 'pending') bg-amber-500/30
                                @elseif($appointment->status === 'approved') bg-blue-500/30
                                @else bg-red-500/30 @endif">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Doctor Info -->
                        <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-blue-50 to-teal-50 rounded-xl">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-xl font-bold shadow-lg">
                                {{ substr($appointment->doctor->full_name ?? 'D', 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 font-poppins">Dr. {{ $appointment->doctor->full_name ?? 'Unknown' }}</h3>
                                <p class="text-sm text-gray-600">{{ $appointment->doctor->specialization ?? '' }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $appointment->doctor->qualifications ?? '' }}</p>
                            </div>
                        </div>

                        <!-- Appointment Info Grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Date</p>
                                <p class="text-sm font-bold text-gray-900 mt-1">
                                    <i class="bi bi-calendar3 text-blue-500 mr-1.5"></i>
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, M d, Y') }}
                                </p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Time</p>
                                <p class="text-sm font-bold text-gray-900 mt-1">
                                    <i class="bi bi-clock text-blue-500 mr-1.5"></i>
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                </p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Created</p>
                                <p class="text-sm font-bold text-gray-900 mt-1">
                                    <i class="bi bi-plus-circle text-blue-500 mr-1.5"></i>
                                    {{ $appointment->created_at->format('M d, Y') }}
                                </p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Payment</p>
                                <p class="text-sm font-bold text-gray-900 mt-1">
                                    @if($appointment->is_paid)
                                        <span class="text-green-600"><i class="bi bi-check-circle mr-1"></i>Paid</span>
                                    @else
                                        <span class="text-amber-600"><i class="bi bi-clock mr-1"></i>Pending</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Reason -->
                        @if($appointment->reason || $appointment->notes)
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Reason / Symptoms</p>
                                <p class="text-sm text-gray-700 mt-1">{{ $appointment->reason ?? $appointment->notes ?? 'N/A' }}</p>
                            </div>
                        @endif

                        <!-- Medical Record (if exists) -->
                        @if($appointment->medicalRecord)
                            <div class="p-4 bg-green-50 rounded-xl">
                                <div class="flex items-center space-x-2 mb-3">
                                    <i class="bi bi-file-text text-green-600"></i>
                                    <span class="text-sm font-bold text-green-800">Medical Record</span>
                                </div>
                                <p class="text-sm text-gray-700"><strong>Diagnosis:</strong> {{ $appointment->medicalRecord->diagnosis }}</p>
                                <p class="text-sm text-gray-700 mt-1"><strong>Prescription:</strong> {{ $appointment->medicalRecord->prescription ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-700 mt-1"><strong>Notes:</strong> {{ $appointment->medicalRecord->notes ?? 'N/A' }}</p>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('patient.appointments.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all">
                                <i class="bi bi-arrow-left mr-1.5"></i> Back to Appointments
                            </a>
                            @if(in_array($appointment->status, ['pending', 'approved']))
                                <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-xl hover:bg-red-600 transition-all">
                                        <i class="bi bi-x-circle mr-1.5"></i> Cancel Appointment
                                    </button>
                                </form>
                            @endif
                            @if($appointment->status === 'approved')
                                <a href="{{ route('patient.appointments.create') }}?doctor_id={{ $appointment->doctor_id }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl hover:shadow-lg transition-all">
                                    <i class="bi bi-plus-circle mr-1.5"></i> Book Another
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
