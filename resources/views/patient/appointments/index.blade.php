<x-app-layout>
    <x-slot name="header">My Appointments</x-slot>
    <x-slot name="header-actions">
        <a href="{{ route('patient.appointments.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
            <i class="bi bi-plus-lg mr-1.5"></i> Book Appointment
        </a>
    </x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($appointments as $appt)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                                    {{ substr($appt->doctor->full_name ?? '?', 0, 1) }}
                                                </div>
                                                <div>
                                                    <span class="text-sm font-semibold text-gray-900">Dr. {{ $appt->doctor->full_name ?? 'Unknown' }}</span>
                                                    <p class="text-xs text-gray-500">{{ $appt->doctor->specialization ?? '' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                                @if($appt->status === 'approved') bg-green-100 text-green-800
                                                @elseif($appt->status === 'pending') bg-amber-100 text-amber-800
                                                @elseif($appt->status === 'completed') bg-blue-100 text-blue-800
                                                @elseif($appt->status === 'cancelled') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($appt->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($appt->is_paid)
                                                <span class="text-xs text-green-600 font-medium"><i class="bi bi-check-circle mr-1"></i>Paid</span>
                                            @else
                                                <span class="text-xs text-amber-600 font-medium"><i class="bi bi-clock mr-1"></i>Pending</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                @if($appt->status === 'pending')
                                                    <form method="POST" action="{{ route('patient.appointments.cancel', $appt) }}" onsubmit="return confirm('Cancel this appointment?')">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                                                            <i class="bi bi-x-circle mr-1"></i>Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                                @if($appt->status === 'approved')
                                                    <span class="text-xs text-gray-500 px-3 py-1.5">Waiting for visit</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-calendar-x text-4xl"></i>
                                            <p class="mt-2">No appointments found</p>
                                            <a href="{{ route('patient.appointments.create') }}" class="inline-flex items-center mt-3 px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl">
                                                <i class="bi bi-plus-circle mr-1.5"></i>Book Appointment
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($appointments->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $appointments->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
