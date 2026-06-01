<x-app-layout>
    <x-slot name="header">Patient Records</x-slot>
    <x-slot name="header-actions">
        <a href="{{ route('receptionist.patients.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
            <i class="bi bi-plus-lg mr-1.5"></i> Register Patient
        </a>
    </x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                        <form method="GET" class="relative max-w-md">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center"><i class="bi bi-search text-gray-400"></i></div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search patients..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-white/50">
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gender</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($patients as $patient)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4"><span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $patient->patient_number }}</span></td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold text-sm">{{ substr($patient->full_name, 0, 1) }}</div>
                                                <span class="text-sm font-semibold text-gray-900">{{ $patient->full_name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $patient->phone }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $patient->gender === 'male' ? 'bg-blue-100 text-blue-800' : ($patient->gender === 'female' ? 'bg-pink-100 text-pink-800' : 'bg-gray-100 text-gray-800') }}">
                                                {{ ucfirst($patient->gender) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('receptionist.patients.show', $patient) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="bi bi-eye"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">No patients found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($patients->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $patients->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
