<x-app-layout>
    <x-slot name="header">Medical Record Details</x-slot>
    <x-slot name="slot">
        <div class="py-8"><div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold text-lg">{{ substr($medicalRecord->patient->full_name ?? '?', 0, 1) }}</div>
                        <div>
                            <p class="text-lg font-bold text-gray-900">{{ $medicalRecord->patient->full_name ?? 'Unknown' }}</p>
                            <p class="text-sm text-gray-500">Visit: {{ $medicalRecord->visit_date->format('F d, Y') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <a href="{{ route('admin.medical-records.edit', $medicalRecord) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg">
                            <i class="bi bi-pencil mr-1.5"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="p-4 bg-blue-50 rounded-xl"><p class="text-xs text-gray-500 mb-1">Doctor</p><p class="text-sm font-semibold text-gray-900">Dr. {{ $medicalRecord->doctor->full_name ?? 'Unknown' }}</p></div>
                @if($medicalRecord->symptoms)
                    <div class="p-4 bg-amber-50 rounded-xl"><p class="text-xs text-gray-500 mb-1">Symptoms</p><p class="text-sm text-gray-900">{{ $medicalRecord->symptoms }}</p></div>
                @endif
                <div class="p-4 bg-green-50 rounded-xl"><p class="text-xs text-gray-500 mb-1">Diagnosis</p><p class="text-sm font-semibold text-gray-900">{{ $medicalRecord->diagnosis }}</p></div>
                @if($medicalRecord->prescription)
                    <div class="p-4 bg-purple-50 rounded-xl"><p class="text-xs text-gray-500 mb-1">Prescription</p><p class="text-sm text-gray-900">{{ $medicalRecord->prescription }}</p></div>
                @endif
                @if($medicalRecord->treatment_notes)
                    <div class="p-4 bg-gray-50 rounded-xl"><p class="text-xs text-gray-500 mb-1">Treatment Notes</p><p class="text-sm text-gray-900">{{ $medicalRecord->treatment_notes }}</p></div>
                @endif
            </div>
        </div></div>
    </x-slot>
</x-app-layout>
