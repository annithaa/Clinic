<x-app-layout>
    <x-slot name="header">Doctor Dashboard</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Today's Patients</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $todayPatients }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                                <i class="bi bi-people-fill text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Patients</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $totalPatients }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg shadow-teal-500/20">
                                <i class="bi bi-person-badge text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Upcoming</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $upcomingConsultations->count() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                                <i class="bi bi-calendar-check text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Fee</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">FRW {{ number_format($doctor->consultation_fee, 0) }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/20">
                                <i class="bi bi-cash-coin text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                @if(isset($pendingCount) && $pendingCount > 0)
                    <div class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-amber-600">
                                    <i class="bi bi-bell-fill text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-amber-900 font-poppins">{{ $pendingCount }} Pending Appointment{{ $pendingCount > 1 ? 's' : '' }}</p>
                                    <p class="text-sm text-amber-700">New appointment requests waiting for your decision</p>
                                </div>
                            </div>
                            <a href="{{ route('doctor.appointments.pending') }}" class="inline-flex items-center px-6 py-3 bg-amber-500 text-white font-semibold rounded-xl shadow-lg hover:bg-amber-600 transition-all">
                                <i class="bi bi-eye mr-2"></i> Review Now
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Payment Notifications -->
                @if(isset($newPaymentCount) && $newPaymentCount > 0)
                    <div class="bg-green-50 border-2 border-green-200 rounded-2xl p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                                    <i class="bi bi-cash-coin text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-green-900 font-poppins">{{ $newPaymentCount }} New Payment{{ $newPaymentCount > 1 ? 's' : '' }} Received</p>
                                    <p class="text-sm text-green-700">Patient payments waiting for your acceptance</p>
                                </div>
                            </div>
                            <a href="{{ route('doctor.payments.index') }}" class="inline-flex items-center px-6 py-3 bg-green-500 text-white font-semibold rounded-xl shadow-lg hover:bg-green-600 transition-all">
                                <i class="bi bi-eye mr-2"></i> Review Payments
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Pending Bills -->
                @if(isset($pendingBillsCount) && $pendingBillsCount > 0)
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                                    <i class="bi bi-receipt text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-lg font-bold text-blue-900 font-poppins">{{ $pendingBillsCount }} Pending Bill{{ $pendingBillsCount > 1 ? 's' : '' }}</p>
                                    <p class="text-sm text-blue-700">Bills sent to patients awaiting payment</p>
                                </div>
                            </div>
                            <a href="{{ route('doctor.bills.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:bg-blue-600 transition-all">
                                <i class="bi bi-eye mr-2"></i> View Bills
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Upcoming Consultations -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Upcoming Consultations</h3>
                        <a href="{{ route('doctor.appointments.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All <i class="bi bi-arrow-right ml-1"></i></a>
                    </div>
                    @if($upcomingConsultations->count() > 0)
                        <div class="space-y-3">
                            @foreach($upcomingConsultations as $appointment)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold">
                                            {{ substr($appointment->patient->full_name ?? '?', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $appointment->patient->full_name ?? 'Unknown' }}</p>
                                            <p class="text-xs text-gray-500">
                                                <i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                                <i class="bi bi-clock ml-2 mr-1"></i>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium 
                                            @if($appointment->status === 'approved') bg-blue-100 text-blue-800
                                            @else bg-amber-100 text-amber-800 @endif">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                        <a href="{{ route('doctor.medical-records.create', ['appointment_id' => $appointment->id, 'patient_id' => $appointment->patient_id]) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg hover:shadow-md transition-all">
                                            <i class="bi bi-plus-circle mr-1"></i> Record
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="bi bi-calendar-check text-4xl text-gray-300"></i>
                            <p class="mt-2">No upcoming consultations</p>
                        </div>
                    @endif
                </div>

                <!-- Recent Records -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Recent Medical Records</h3>
                        <a href="{{ route('doctor.medical-records.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All <i class="bi bi-arrow-right ml-1"></i></a>
                    </div>
                    @if($recentRecords->count() > 0)
                        <div class="space-y-2">
                            @foreach($recentRecords as $record)
                                <div class="p-3 bg-gray-50 rounded-xl hover:bg-green-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <i class="bi bi-file-text text-green-500"></i>
                                            <span class="text-sm font-medium text-gray-900">{{ $record->patient->full_name ?? 'Unknown' }}</span>
                                            <span class="text-xs text-gray-500">- {{ $record->visit_date->format('M d') }}</span>
                                        </div>
                                        <a href="{{ route('doctor.medical-records.show', $record) }}" class="text-xs text-blue-600 hover:text-blue-800">View <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center py-4 text-gray-500">No records yet</p>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
