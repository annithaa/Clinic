<x-app-layout>
    <x-slot name="header">Patient Statistics</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="bi bi-people-fill text-white text-2xl"></i>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 font-poppins">{{ $totalPatients }}</p>
                        <p class="text-sm text-gray-500 mt-1">Total Patients</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="bi bi-calendar-check text-white text-2xl"></i>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 font-poppins">{{ $patientsWithAppointments }}</p>
                        <p class="text-sm text-gray-500 mt-1">With Appointments</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="bi bi-person-x text-white text-2xl"></i>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 font-poppins">{{ $patientsWithoutAppointments }}</p>
                        <p class="text-sm text-gray-500 mt-1">Without Appointments</p>
                    </div>
                </div>

                <!-- Gender Distribution -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Gender Distribution</h3>
                    <div class="flex items-center justify-center space-x-8">
                        @foreach($genderDistribution as $gender => $count)
                            <div class="text-center">
                                <div class="w-20 h-20 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto
                                    @if($gender === 'male') bg-blue-500
                                    @elseif($gender === 'female') bg-pink-500
                                    @else bg-gray-500 @endif">
                                    {{ $count }}
                                </div>
                                <p class="text-sm font-medium text-gray-700 mt-2">{{ ucfirst($gender) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Top Patients -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Most Active Patients</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Appointments</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($topPatients as $patient)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $patient->full_name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $patient->phone }}</td>
                                        <td class="px-4 py-3 text-sm font-bold text-blue-600">{{ $patient->appointments_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
