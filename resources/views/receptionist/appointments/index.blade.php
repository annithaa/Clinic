<x-app-layout>
    <x-slot name="header">Appointments</x-slot>
    <x-slot name="header-actions">
        <a href="{{ route('receptionist.appointments.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
            <i class="bi bi-plus-lg mr-1.5"></i> Book Appointment
        </a>
    </x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                        <form method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <input type="date" name="date" value="{{ request('date') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                            <select name="status" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200">Filter</button>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($appointments as $appt)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">{{ substr($appt->patient->full_name ?? '?', 0, 1) }}</div>
                                                <span class="text-sm font-semibold text-gray-900">{{ $appt->patient->full_name ?? 'Unknown' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">Dr. {{ $appt->doctor->full_name ?? 'Unknown' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <p class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium 
                                                @if($appt->status === 'completed') bg-green-100 text-green-800
                                                @elseif($appt->status === 'pending') bg-amber-100 text-amber-800
                                                @elseif($appt->status === 'approved') bg-blue-100 text-blue-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($appt->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('receptionist.appointments.print', $appt) }}" class="p-2 text-gray-600 hover:bg-gray-50 rounded-lg" target="_blank"><i class="bi bi-printer"></i></a>
                                                @if($appt->status === 'pending')
                                                    <form method="POST" action="{{ route('receptionist.appointments.approve', $appt) }}">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg"><i class="bi bi-check-lg"></i></button>
                                                    </form>
                                                    <form method="POST" action="{{ route('receptionist.appointments.cancel', $appt) }}" onsubmit="return confirm('Cancel?')">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg"><i class="bi bi-x-lg"></i></button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">No appointments found.</td></tr>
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
