<x-app-layout>
    <x-slot name="header">Appointments Management</x-slot>
    <x-slot name="header-actions">
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.appointments.calendar') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <i class="bi bi-calendar3 mr-1.5"></i> Calendar
            </a>
            <a href="{{ route('admin.appointments.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
                <i class="bi bi-plus-lg mr-1.5"></i> Book Appointment
            </a>
        </div>
    </x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <!-- Filters -->
                    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="bi bi-search text-gray-400"></i></div>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                            </div>
                            <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <input type="date" name="date" value="{{ request('date') }}" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition-colors">Filter</button>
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
                                @forelse($appointments as $appointment)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                                    {{ substr($appointment->patient->full_name ?? '?', 0, 1) }}
                                                </div>
                                                <span class="text-sm font-semibold text-gray-900">{{ $appointment->patient->full_name ?? 'Unknown' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Dr. {{ $appointment->doctor->full_name ?? 'Unknown' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <p class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                                @if($appointment->status === 'completed') bg-green-100 text-green-800
                                                @elseif($appointment->status === 'pending') bg-amber-100 text-amber-800
                                                @elseif($appointment->status === 'approved') bg-blue-100 text-blue-800
                                                @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('admin.appointments.show', $appointment) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="bi bi-eye"></i></a>
                                                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg"><i class="bi bi-pencil"></i></a>
                                                @if($appointment->status === 'pending')
                                                    <form method="POST" action="{{ route('admin.appointments.approve', $appointment) }}">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg" title="Approve"><i class="bi bi-check-lg"></i></button>
                                                    </form>
                                                @endif
                                                @if(in_array($appointment->status, ['pending', 'approved']))
                                                    <form method="POST" action="{{ route('admin.appointments.cancel', $appointment) }}" onsubmit="return confirm('Cancel this appointment?')">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Cancel"><i class="bi bi-x-lg"></i></button>
                                                    </form>
                                                @endif
                                                @if($appointment->status === 'approved')
                                                    <form method="POST" action="{{ route('admin.appointments.complete', $appointment) }}">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg" title="Complete"><i class="bi bi-check-all"></i></button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-calendar-x text-4xl text-gray-300"></i>
                                            <p class="mt-2">No appointments found</p>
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
