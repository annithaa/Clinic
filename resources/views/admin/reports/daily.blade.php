<x-app-layout>
    <x-slot name="header">Daily Report - {{ $date->format('F d, Y') }}</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Date Picker -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-4">
                    <form method="GET" class="flex items-center space-x-3">
                        <label class="text-sm font-medium text-gray-700">Select Date:</label>
                        <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 bg-white/50">
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-teal-400 text-white text-sm font-semibold rounded-xl shadow hover:shadow-lg transition-all">View</button>
                    </form>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-gray-900 font-poppins">{{ $totalAppointments }}</p>
                        <p class="text-xs text-gray-500">Total</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-amber-600 font-poppins">{{ $pendingAppointments }}</p>
                        <p class="text-xs text-gray-500">Pending</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-blue-600 font-poppins">{{ $approvedAppointments }}</p>
                        <p class="text-xs text-gray-500">Approved</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-green-600 font-poppins">{{ $completedAppointments }}</p>
                        <p class="text-xs text-gray-500">Completed</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-red-600 font-poppins">{{ $cancelledAppointments }}</p>
                        <p class="text-xs text-gray-500">Cancelled</p>
                    </div>
                </div>

                <!-- Appointments List -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Appointments</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($appointments as $appt)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $appt->patient->full_name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">Dr. {{ $appt->doctor->full_name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                @if($appt->status === 'completed') bg-green-100 text-green-800
                                                @elseif($appt->status === 'pending') bg-amber-100 text-amber-800
                                                @elseif($appt->status === 'approved') bg-blue-100 text-blue-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($appt->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">No appointments for this date.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
