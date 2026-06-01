<x-app-layout>
    <x-slot name="header">Reception Dashboard</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Quick Actions -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('receptionist.appointments.create') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-plus-circle text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">Book Appointment</p>
                        <p class="text-sm text-blue-100 mt-1">Schedule new visit</p>
                    </a>
                    <a href="{{ route('receptionist.patients.create') }}" class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-person-plus text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">Register Patient</p>
                        <p class="text-sm text-teal-100 mt-1">New patient registration</p>
                    </a>
                    <a href="{{ route('receptionist.appointments.index') }}" class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-calendar-check text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">Appointments</p>
                        <p class="text-sm text-amber-100 mt-1">Manage visits</p>
                    </a>
                    <a href="{{ route('receptionist.schedule') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white hover:shadow-xl transition-all group">
                        <i class="bi bi-calendar-week text-3xl group-hover:scale-110 transition-transform"></i>
                        <p class="text-lg font-bold mt-2 font-poppins">Doctor Schedule</p>
                        <p class="text-sm text-purple-100 mt-1">View availability</p>
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Today's Appointments</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $todayCount }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center"><i class="bi bi-calendar-day text-white text-2xl"></i></div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Completed Today</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $todayCompleted }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center"><i class="bi bi-check-all text-white text-2xl"></i></div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Pending Approval</p>
                                <p class="text-3xl font-bold text-amber-600 font-poppins mt-1">{{ $pendingCount }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center"><i class="bi bi-clock-history text-white text-2xl"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Today's Schedule -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Today's Schedule</h3>
                        <a href="{{ route('receptionist.appointments.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All <i class="bi bi-arrow-right ml-1"></i></a>
                    </div>
                    @if($todaySchedule->count() > 0)
                        <div class="space-y-2">
                            @foreach($todaySchedule as $appt)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-blue-50 transition-colors">
                                    <div class="flex items-center space-x-3">
                                        <span class="text-sm font-bold text-gray-900 w-16">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</span>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-xs font-bold">{{ substr($appt->patient->full_name ?? '?', 0, 1) }}</div>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900">{{ $appt->patient->full_name ?? 'Unknown' }}</p>
                                                <p class="text-xs text-gray-500">Dr. {{ $appt->doctor->full_name ?? 'Unknown' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium 
                                            @if($appt->status === 'completed') bg-green-100 text-green-800
                                            @elseif($appt->status === 'pending') bg-amber-100 text-amber-800
                                            @elseif($appt->status === 'approved') bg-blue-100 text-blue-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($appt->status) }}
                                        </span>
                                        @if($appt->status === 'pending')
                                            <form method="POST" action="{{ route('receptionist.appointments.approve', $appt) }}">
                                                @csrf @method('PUT')
                                                <button type="submit" class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg" title="Approve"><i class="bi bi-check-lg"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="bi bi-calendar-x text-4xl"></i>
                            <p class="mt-2">No appointments scheduled for today</p>
                        </div>
                    @endif
                </div>

                <!-- Pending Appointments -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Pending Appointments</h3>
                    </div>
                    @if($pendingAppointments->count() > 0)
                        <div class="space-y-2">
                            @foreach($pendingAppointments as $appt)
                                <div class="flex items-center justify-between p-3 bg-amber-50 rounded-xl hover:bg-amber-100 transition-colors">
                                    <div class="flex items-center space-x-3">
                                        <i class="bi bi-clock text-amber-500"></i>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $appt->patient->full_name ?? 'Unknown' }} <span class="text-xs text-gray-500">with Dr. {{ $appt->doctor->full_name ?? 'Unknown' }}</span></p>
                                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }} at {{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <form method="POST" action="{{ route('receptionist.appointments.approve', $appt) }}">
                                            @csrf @method('PUT')
                                            <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-green-500 rounded-lg hover:bg-green-600">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('receptionist.appointments.cancel', $appt) }}" onsubmit="return confirm('Cancel?')">
                                            @csrf @method('PUT')
                                            <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600">Cancel</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center py-4 text-gray-500">No pending appointments</p>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
