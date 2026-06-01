<x-app-layout>
    <x-slot name="header">Pending Appointments</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-amber-50/50">
                        <div class="flex items-center space-x-3">
                            <i class="bi bi-clock-history text-amber-600 text-xl"></i>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 font-poppins">Pending Approval</h3>
                                <p class="text-sm text-gray-500">Review and accept or reject appointment requests</p>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($pendingAppointments as $appt)
                                    <tr class="hover:bg-amber-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                                    {{ substr($appt->patient->full_name ?? '?', 0, 1) }}
                                                </div>
                                                <div>
                                                    <span class="text-sm font-semibold text-gray-900">{{ $appt->patient->full_name ?? 'Unknown' }}</span>
                                                    <p class="text-xs text-gray-500">{{ $appt->patient->patient_number ?? '' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $appt->reason ?? 'No reason provided' }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <form method="POST" action="{{ route('doctor.appointments.accept', $appt) }}">
                                                    @csrf @method('PUT')
                                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-green-500 rounded-lg hover:bg-green-600">
                                                        <i class="bi bi-check-lg mr-1"></i>Accept
                                                    </button>
                                                </form>
                                                <button onclick="showRejectModal({{ $appt->id }})" class="px-3 py-1.5 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600">
                                                    <i class="bi bi-x-lg mr-1"></i>Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-inbox text-4xl"></i>
                                            <p class="mt-2">No pending appointments</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div id="rejectModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center" onclick="closeRejectModal(event)">
            <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-md w-full mx-4" onclick="event.stopPropagation()">
                <h3 class="text-lg font-bold text-gray-900 font-poppins mb-2">Reject Appointment</h3>
                <p class="text-sm text-gray-500 mb-4">Provide a reason for rejecting this appointment (optional)</p>
                <form id="rejectForm" method="POST">
                    @csrf @method('PUT')
                    <textarea name="rejection_reason" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 bg-white/50" placeholder="Reason for rejection..."></textarea>
                    <div class="flex justify-end space-x-3 mt-4">
                        <button type="button" onclick="closeRejectModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600">Reject</button>
                    </div>
                </form>
            </div>
        </div>

        @push('scripts')
        <script>
            function showRejectModal(id) {
                document.getElementById('rejectModal').classList.remove('hidden');
                document.getElementById('rejectForm').action = '/doctor/appointments/' + id + '/reject';
            }
            function closeRejectModal(e) {
                if (!e || e.target === document.getElementById('rejectModal')) {
                    document.getElementById('rejectModal').classList.add('hidden');
                }
            }
        </script>
        @endpush
    </x-slot>
</x-app-layout>
