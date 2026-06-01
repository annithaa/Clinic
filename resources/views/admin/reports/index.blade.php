<x-app-layout>
    <x-slot name="header">Reports & Analytics</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="{{ route('admin.reports.daily') }}" class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:border-blue-200 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="bi bi-calendar-day text-white text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-2">Daily Report</h3>
                        <p class="text-sm text-gray-600">View appointments and statistics for a specific day</p>
                    </a>
                    <a href="{{ route('admin.reports.monthly') }}" class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:border-teal-200 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-teal-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="bi bi-calendar-month text-white text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-2">Monthly Report</h3>
                        <p class="text-sm text-gray-600">Monthly overview of appointments and trends</p>
                    </a>
                    <a href="{{ route('admin.reports.doctor-workload') }}" class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:border-purple-200 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="bi bi-person-badge text-white text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-2">Doctor Workload</h3>
                        <p class="text-sm text-gray-600">Track doctor performance and appointment volume</p>
                    </a>
                    <a href="{{ route('admin.reports.patient-statistics') }}" class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:border-amber-200 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="bi bi-people text-white text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-2">Patient Statistics</h3>
                        <p class="text-sm text-gray-600">Patient demographics and engagement metrics</p>
                    </a>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
