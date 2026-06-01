<x-app-layout>
    <x-slot name="header">Doctor Details: Dr. {{ $doctor->full_name }}</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 rounded-full overflow-hidden flex-shrink-0 {{ ($doctor->user && $doctor->user->photo) ? '' : 'bg-gradient-to-br from-teal-400 to-blue-600 flex items-center justify-center text-white font-bold text-2xl' }}">
                                @if($doctor->user && $doctor->user->photo)
                                    <img src="{{ asset('storage/' . $doctor->user->photo) }}" alt="{{ $doctor->full_name }}" class="w-full h-full object-cover">
                                @else
                                    {{ substr($doctor->full_name, 0, 1) }}
                                @endif
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 font-poppins">Dr. {{ $doctor->full_name }}</h2>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">{{ $doctor->specialization }}</span>
                            </div>
                        </div>
                        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
                            <i class="bi bi-pencil mr-1.5"></i> Edit
                        </a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Phone</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $doctor->phone }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $doctor->email }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Consultation Fee</p>
                            <p class="text-sm font-semibold text-gray-900 mt-1">FRW {{ number_format($doctor->consultation_fee, 2) }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Status</p>
                            <p class="text-sm font-semibold mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $doctor->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $doctor->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </p>
                        </div>
                    </div>
                    @if($doctor->qualifications)
                        <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Qualifications</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $doctor->qualifications }}</p>
                        </div>
                    @endif
                    @if($doctor->bio)
                        <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                            <p class="text-xs text-gray-500">Bio</p>
                            <p class="text-sm text-gray-900 mt-1">{{ $doctor->bio }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
