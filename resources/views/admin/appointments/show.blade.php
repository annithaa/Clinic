<x-app-layout>
    <x-slot name="header">Appointment Details</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 font-poppins">Appointment #{{ $appointment->id }}</h2>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                                @if($appointment->status === 'completed') bg-green-100 text-green-800
                                @elseif($appointment->status === 'pending') bg-amber-100 text-amber-800
                                @elseif($appointment->status === 'approved') bg-blue-100 text-blue-800
                                @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </div>
                        <div class="flex space-x-2">
                            @if($appointment->status === 'pending')
                                <form method="POST" action="{{ route('admin.appointments.approve', $appointment) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-500 rounded-xl hover:bg-green-600 transition-colors">
                                        <i class="bi bi-check-lg mr-1"></i> Approve
                                    </button>
                                </form>
                            @endif
                            @if(in_array($appointment->status, ['pending', 'approved']))
                                <form method="POST" action="{{ route('admin.appointments.cancel', $appointment) }}" onsubmit="return confirm('Cancel this appointment?')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-xl hover:bg-red-600 transition-colors">
                                        <i class="bi bi-x-lg mr-1"></i> Cancel
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-4 bg-blue-50 rounded-xl">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($appointment->patient->full_name ?? '?', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Patient</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $appointment->patient->full_name ?? 'Unknown' }}</p>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500"><i class="bi bi-telephone mr-1"></i>{{ $appointment->patient->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="p-4 bg-teal-50 rounded-xl">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($appointment->doctor->full_name ?? '?', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Doctor</p>
                                    <p class="text-sm font-semibold text-gray-900">Dr. {{ $appointment->doctor->full_name ?? 'Unknown' }}</p>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500"><i class="bi bi-bookmark mr-1"></i>{{ $appointment->doctor->specialization ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Date</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, F d, Y') }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Time</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p>
                        </div>
                    </div>

                    @if($appointment->reason)
                        <div class="mt-4 p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Reason for Visit</p>
                            <p class="text-sm text-gray-900">{{ $appointment->reason }}</p>
                        </div>
                    @endif

                    @if($appointment->notes)
                        <div class="mt-4 p-4 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500 mb-1">Notes</p>
                            <p class="text-sm text-gray-900">{{ $appointment->notes }}</p>
                        </div>
                    @endif

                    @if($appointment->medicalRecord)
                        <div class="mt-4 p-4 bg-green-50 rounded-xl border border-green-100">
                            <p class="text-xs font-medium text-green-700 mb-2"><i class="bi bi-file-text mr-1"></i> Medical Record Created</p>
                            <a href="{{ route('admin.medical-records.show', $appointment->medicalRecord) }}" class="text-sm text-blue-600 hover:text-blue-800">View Medical Record <i class="bi bi-arrow-right ml-1"></i></a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
