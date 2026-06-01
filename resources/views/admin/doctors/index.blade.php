<x-app-layout>
    <x-slot name="header">Doctors Management</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="flex-1 max-w-md">
                            <form method="GET" class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-search text-gray-400"></i>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search doctors..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/50">
                            </form>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-500"><strong class="text-gray-900">{{ $doctors->total() }}</strong> total doctors</span>
                            <a href="{{ route('admin.doctors.create') }}" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-500 to-teal-400 text-white text-sm font-semibold rounded-xl shadow-lg transition-all hover:shadow-xl">
                                <i class="bi bi-plus-lg mr-1.5"></i> Add Doctor
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Specialization</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fee</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($doctors as $doctor)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 rounded-full overflow-hidden flex-shrink-0 {{ ($doctor->user && $doctor->user->photo) ? '' : 'bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center text-white font-bold' }}">
                                                    @if($doctor->user && $doctor->user->photo)
                                                        <img src="{{ asset('storage/' . $doctor->user->photo) }}" alt="{{ $doctor->full_name }}" class="w-full h-full object-cover">
                                                    @else
                                                        {{ substr($doctor->full_name, 0, 1) }}
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-gray-900">Dr. {{ $doctor->full_name }}</p>
                                                    <p class="text-xs text-gray-500">{{ $doctor->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">{{ $doctor->specialization }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $doctor->phone }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">FRW {{ number_format($doctor->consultation_fee, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $doctor->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $doctor->is_available ? 'Available' : 'Unavailable' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('admin.doctors.show', $doctor) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"><i class="bi bi-eye"></i></a>
                                                <a href="{{ route('admin.doctors.edit', $doctor) }}" class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors"><i class="bi bi-pencil"></i></a>
                                                <form method="POST" action="{{ route('admin.doctors.destroy', $doctor) }}" onsubmit="return confirm('Delete this doctor?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-person-badge text-4xl text-gray-300"></i>
                                            <p class="mt-2">No doctors found</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($doctors->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $doctors->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
