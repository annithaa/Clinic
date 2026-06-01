<x-app-layout>
    <x-slot name="header">My Dashboard</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Welcome Hero -->
                <div class="bg-gradient-to-r from-blue-500 to-teal-400 rounded-2xl p-8 text-white shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold font-poppins">Welcome, {{ auth()->user()->name }}!</h2>
                            <p class="text-blue-100 mt-1">Manage your appointments, payments, and health records</p>
                        </div>
                        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="bi bi-person-circle text-4xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Upcoming</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $upcomingAppointments->count() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                                <i class="bi bi-calendar-check text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Visits</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $pastAppointments->count() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg shadow-teal-500/20">
                                <i class="bi bi-clock-history text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Pending Bills</p>
                                <p class="text-3xl font-bold text-amber-600 font-poppins mt-1">{{ $pendingBills->count() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                                <i class="bi bi-receipt text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Medical Records</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $medicalRecords->count() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/20">
                                <i class="bi bi-file-text text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('patient.appointments.create') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-plus-circle text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">Book Appointment</p>
                        <p class="text-sm text-blue-100 mt-1">Request a new visit</p>
                    </a>
                    <a href="{{ route('patient.appointments.index') }}" class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-calendar-check text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">My Appointments</p>
                        <p class="text-sm text-teal-100 mt-1">Manage visits</p>
                    </a>
                    <a href="{{ route('patient.payments.index') }}" class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-credit-card text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">Payments & Bills</p>
                        <p class="text-sm text-amber-100 mt-1">Pay online & receipts</p>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-person-gear text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">My Profile</p>
                        <p class="text-sm text-purple-100 mt-1">Update information</p>
                    </a>
                </div>

                @if(!$patient)
                    <div class="bg-amber-50 border-l-4 border-amber-500 p-6 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <i class="bi bi-info-circle text-amber-600 text-2xl"></i>
                            <div>
                                <p class="text-sm font-medium text-amber-800">Complete Your Profile</p>
                                <p class="text-sm text-amber-600 mt-1">Please contact the reception desk to complete your patient registration profile.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="grid lg:grid-cols-2 gap-8">
                        <!-- Upcoming Appointments -->
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900 font-poppins">Upcoming Appointments</h3>
                                <a href="{{ route('patient.appointments.create') }}" class="text-sm text-blue-600 hover:text-blue-800">
                                    <i class="bi bi-plus-circle mr-1"></i>New
                                </a>
                            </div>
                            @if($upcomingAppointments->count() > 0)
                                <div class="space-y-3">
                                    @foreach($upcomingAppointments as $appointment)
                                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-teal-50 rounded-xl hover:from-blue-100 hover:to-teal-100 transition-all">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold">
                                                    {{ substr($appointment->doctor->full_name ?? 'D', 0, 1) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-gray-900">Dr. {{ $appointment->doctor->full_name ?? 'Unknown' }}</p>
                                                    <p class="text-xs text-gray-500">{{ $appointment->doctor->specialization ?? '' }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        <i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, M d, Y') }}
                                                        <i class="bi bi-clock ml-2 mr-1"></i>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex flex-col items-end space-y-2">
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium 
                                                    @if($appointment->status === 'approved') bg-green-100 text-green-800
                                                    @elseif($appointment->status === 'pending') bg-amber-100 text-amber-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                                @if(in_array($appointment->status, ['pending', 'approved']))
                                                    <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}" onsubmit="return confirm('Cancel this appointment?')">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800">
                                                            <i class="bi bi-x-circle mr-1"></i>Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <i class="bi bi-calendar-plus text-4xl"></i>
                                    <p class="mt-2">No upcoming appointments</p>
                                    <a href="{{ route('patient.appointments.create') }}" class="inline-flex items-center mt-3 px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl hover:shadow-lg transition-all">
                                        <i class="bi bi-plus-circle mr-1.5"></i>Book Now
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Pending Bills -->
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900 font-poppins">Bills & Payments</h3>
                                <a href="{{ route('patient.payments.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All <i class="bi bi-arrow-right ml-1"></i></a>
                            </div>
                            @if($pendingBills->count() > 0)
                                <div class="space-y-3">
                                    @foreach($pendingBills as $bill)
                                        <div class="flex items-center justify-between p-4 bg-amber-50 rounded-xl">
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900">Bill #{{ $bill->bill_number }}</p>
                                                <p class="text-xs text-gray-500">{{ $bill->appointment->doctor->full_name ?? 'N/A' }}</p>
                                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($bill->created_at)->format('M d, Y') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-lg font-bold text-amber-600">FRW {{ number_format($bill->total, 0) }}</p>
                                                <a href="{{ route('patient.payments.bill', $bill) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg hover:shadow-md transition-all mt-1">
                                                    <i class="bi bi-credit-card mr-1"></i>Pay Now
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <i class="bi bi-receipt text-4xl"></i>
                                    <p class="mt-2">No pending bills</p>
                                    <p class="text-xs mt-1">All payments are up to date</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Medical Records -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900 font-poppins">Recent Medical Records</h3>
                        </div>
                        @if($medicalRecords->count() > 0)
                            <div class="space-y-3">
                                @foreach($medicalRecords as $record)
                                    <div class="p-4 bg-gray-50 rounded-xl hover:bg-green-50 transition-colors">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                                                    <i class="bi bi-file-text"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-gray-900">{{ $record->diagnosis }}</p>
                                                    <p class="text-xs text-gray-500">
                                                        Dr. {{ $record->doctor->full_name ?? 'Unknown' }} - 
                                                        {{ \Carbon\Carbon::parse($record->visit_date)->format('M d, Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <a href="#" class="text-sm text-blue-600 hover:text-blue-800" onclick="alert('Contact clinic for full records')">View</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="bi bi-folder2-open text-4xl"></i>
                                <p class="mt-2">No medical records yet</p>
                            </div>
                        @endif
                    </div>

                    <!-- Visit History -->
                    @if($pastAppointments->count() > 0)
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900 font-poppins">Visit History</h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <th class="px-4 py-3">Doctor</th>
                                            <th class="px-4 py-3">Date</th>
                                            <th class="px-4 py-3">Status</th>
                                            <th class="px-4 py-3">Payment</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($pastAppointments as $appt)
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-3 text-sm font-medium text-gray-900">Dr. {{ $appt->doctor->full_name ?? 'Unknown' }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-600">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium 
                                                        @if($appt->status === 'completed') bg-green-100 text-green-800
                                                        @elseif($appt->status === 'cancelled') bg-red-100 text-red-800
                                                        @else bg-gray-100 text-gray-800 @endif">
                                                        {{ ucfirst($appt->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    @if($appt->is_paid)
                                                        <span class="text-xs text-green-600"><i class="bi bi-check-circle mr-1"></i>Paid</span>
                                                    @else
                                                        <span class="text-xs text-amber-600"><i class="bi bi-clock mr-1"></i>Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </x-slot>
</x-app-layout>
