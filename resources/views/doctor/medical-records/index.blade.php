<x-app-layout>
    <x-slot name="header">My Medical Records</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                        <form method="GET" class="relative max-w-md">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center"><i class="bi bi-search text-gray-400"></i></div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by patient name..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-white/50">
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Visit Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diagnosis</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($records as $record)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-9 h-9 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-sm font-bold">{{ substr($record->patient->full_name ?? '?', 0, 1) }}</div>
                                                <span class="text-sm font-semibold text-gray-900">{{ $record->patient->full_name ?? 'Unknown' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $record->visit_date->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ Str::limit($record->diagnosis, 50) }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('doctor.medical-records.show', $record) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-lg">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">No records found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($records->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $records->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
