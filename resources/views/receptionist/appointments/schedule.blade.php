<x-app-layout>
    <x-slot name="header">Doctor Schedule</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($doctors as $doctor)
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl">{{ substr($doctor->full_name, 0, 1) }}</div>
                                <div>
                                    <h3 class="font-bold text-gray-900 font-poppins">Dr. {{ $doctor->full_name }}</h3>
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">{{ $doctor->specialization }}</span>
                                </div>
                            </div>
                            <div class="p-3 bg-green-50 rounded-xl text-center mb-3">
                                <span class="text-sm font-semibold text-green-700"><i class="bi bi-check-circle mr-1"></i> Available Today</span>
                            </div>
                            <p class="text-xs text-gray-500 mb-2">Consultation Fee: <span class="font-semibold text-gray-900">FRW {{ number_format($doctor->consultation_fee, 2) }}</span></p>
                            <div class="grid grid-cols-4 gap-1">
                                @php
                                    $start = \Carbon\Carbon::parse('08:00');
                                    $end = \Carbon\Carbon::parse('17:00');
                                @endphp
                                @while($start < $end)
                                    <div class="p-1 text-center text-xs bg-green-100 text-green-700 rounded">{{ $start->format('H:i') }}</div>
                                    @php $start->addMinutes(60); @endphp
                                @endwhile
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-500">
                            <i class="bi bi-calendar-x text-4xl text-gray-300"></i>
                            <p class="mt-2">No doctors available</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
