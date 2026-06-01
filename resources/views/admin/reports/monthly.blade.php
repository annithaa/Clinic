<x-app-layout>
    <x-slot name="header">Monthly Report - {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-4">
                    <form method="GET" class="flex items-center space-x-3">
                        <label class="text-sm font-medium text-gray-700">Month:</label>
                        <select name="month" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                            @endforeach
                        </select>
                        <select name="year" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                            @foreach(range(date('Y') - 2, date('Y') + 1) as $y)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-teal-400 text-white text-sm font-semibold rounded-xl shadow hover:shadow-lg transition-all">View</button>
                    </form>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-gray-900">{{ $totalAppointments }}</p>
                        <p class="text-xs text-gray-500">Total Appointments</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-green-600">{{ $completedAppointments }}</p>
                        <p class="text-xs text-gray-500">Completed</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-red-600">{{ $cancelledAppointments }}</p>
                        <p class="text-xs text-gray-500">Cancelled</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow border border-gray-100 p-4 text-center">
                        <p class="text-2xl font-bold text-blue-600">{{ $appointmentsByDay->count() }}</p>
                        <p class="text-xs text-gray-500">Active Days</p>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
