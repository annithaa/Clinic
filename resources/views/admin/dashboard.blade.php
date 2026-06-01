<x-app-layout>
    <x-slot name="header">
        Admin Dashboard
    </x-slot>

    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 group">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Patients</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1 font-poppins">{{ $totalPatients }}</p>
                                <p class="text-xs text-green-600 mt-2"><i class="bi bi-arrow-up"></i> Registered in system</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg shadow-blue-500/20">
                                <i class="bi bi-people-fill text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 group">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Doctors</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1 font-poppins">{{ $totalDoctors }}</p>
                                <p class="text-xs text-blue-600 mt-2"><i class="bi bi-person-badge"></i> Active specialists</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-teal-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg shadow-teal-500/20">
                                <i class="bi bi-person-badge-fill text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 group">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Today's Appointments</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1 font-poppins">{{ $todayAppointments }}</p>
                                <p class="text-xs text-amber-600 mt-2"><i class="bi bi-calendar-check"></i> Scheduled today</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg shadow-amber-500/20">
                                <i class="bi bi-calendar-check-fill text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 group">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Completed</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1 font-poppins">{{ $completedAppointments }}</p>
                                <p class="text-xs text-green-600 mt-2"><i class="bi bi-check-circle"></i> All time</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-lg shadow-green-500/20">
                                <i class="bi bi-check-circle-fill text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts & Appointments -->
                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Appointment Distribution -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Appointment Distribution</h3>
                        <div class="space-y-4">
                            @php
                                $statuses = [
                                    ['label' => 'Pending', 'count' => $pendingAppointments, 'color' => 'bg-amber-500', 'text' => 'text-amber-600', 'icon' => 'clock'],
                                    ['label' => 'Approved', 'count' => $upcomingAppointments->where('status', 'approved')->count(), 'color' => 'bg-blue-500', 'text' => 'text-blue-600', 'icon' => 'check-circle'],
                                    ['label' => 'Completed', 'count' => $completedAppointments, 'color' => 'bg-green-500', 'text' => 'text-green-600', 'icon' => 'check-all'],
                                    ['label' => 'Cancelled', 'count' => $recentAppointments->where('status', 'cancelled')->count(), 'color' => 'bg-red-500', 'text' => 'text-red-600', 'icon' => 'x-circle'],
                                ];
                                $total = $pendingAppointments + $completedAppointments + $upcomingAppointments->where('status', 'approved')->count() + $recentAppointments->where('status', 'cancelled')->count();
                                $total = $total ?: 1;
                            @endphp
                            @foreach($statuses as $status)
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="flex items-center text-sm font-medium text-gray-700">
                                            <i class="bi bi-{{ $status['icon'] }} {{ $status['text'] }} mr-2"></i>
                                            {{ $status['label'] }}
                                        </span>
                                        <span class="text-sm font-bold text-gray-900">{{ $status['count'] }}</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                                        <div class="{{ $status['color'] }} h-2.5 rounded-full transition-all duration-500" style="width: {{ ($status['count'] / max($total, 1)) * 100 }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Upcoming Appointments -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900 font-poppins">Upcoming Appointments</h3>
                            <a href="{{ route('admin.appointments.index') }}" class="text-sm text-blue-600 hover:text-blue-800 transition-colors">View All <i class="bi bi-arrow-right ml-1"></i></a>
                        </div>
                        @if($upcomingAppointments->count() > 0)
                            <div class="space-y-3">
                                @foreach($upcomingAppointments as $appointment)
                                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 hover:bg-blue-50 transition-colors">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                                {{ substr($appointment->patient->full_name ?? 'N/A', 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900">{{ $appointment->patient->full_name ?? 'Unknown' }}</p>
                                                <p class="text-xs text-gray-500">
                                                    <i class="bi bi-person-badge mr-1"></i>{{ $appointment->doctor->full_name ?? 'Unknown' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d') }}</p>
                                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="bi bi-calendar-x text-4xl"></i>
                                <p class="mt-2">No upcoming appointments</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Recent Appointments</h3>
                        <a href="{{ route('admin.appointments.index') }}" class="text-sm text-blue-600 hover:text-blue-800 transition-colors">View All <i class="bi bi-arrow-right ml-1"></i></a>
                    </div>
                    @if($recentAppointments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3">Patient</th>
                                        <th class="px-4 py-3">Doctor</th>
                                        <th class="px-4 py-3">Date & Time</th>
                                        <th class="px-4 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($recentAppointments as $appointment)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3">
                                                <div class="flex items-center space-x-2">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-xs">
                                                        {{ substr($appointment->patient->full_name ?? '?', 0, 1) }}
                                                    </div>
                                                    <span class="text-sm font-medium text-gray-900">{{ $appointment->patient->full_name ?? 'Unknown' }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-600">Dr. {{ $appointment->doctor->full_name ?? 'Unknown' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                                <br>
                                                <span class="text-xs">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                                    @if($appointment->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($appointment->status === 'pending') bg-amber-100 text-amber-800
                                                    @elseif($appointment->status === 'approved') bg-blue-100 text-blue-800
                                                    @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="bi bi-inbox text-4xl"></i>
                            <p class="mt-2">No recent appointments</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
