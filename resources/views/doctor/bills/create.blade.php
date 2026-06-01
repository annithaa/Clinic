<x-app-layout>
    <x-slot name="header">Create Bill</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="mb-6">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/20">
                                <i class="bi bi-receipt text-white text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 font-poppins">Send Bill to Patient</h2>
                                <p class="text-sm text-gray-600">Create a bill for a completed consultation</p>
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-700">
                            <i class="bi bi-info-circle mr-1"></i>
                            Select a completed appointment to generate a bill. The patient will be able to view and pay online.
                        </div>
                    </div>

                    <form method="POST" action="{{ route('doctor.bills.store') }}" class="space-y-6">
                        @csrf

                        <!-- Appointment Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Completed Appointment <span class="text-red-500">*</span></label>
                            <select name="appointment_id" id="appointment_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50" onchange="updateAmount(this)">
                                <option value="">-- Select Appointment --</option>
                                @foreach($completedAppointments as $app)
                                    <option value="{{ $app->id }}" data-fee="{{ $doctor->consultation_fee }}" {{ old('appointment_id') == $app->id ? 'selected' : '' }}>
                                        {{ $app->patient->full_name ?? 'Unknown' }} - {{ \Carbon\Carbon::parse($app->appointment_date)->format('M d, Y') }} ({{ $app->appointment_time }})
                                    </option>
                                @endforeach
                            </select>
                            @error('appointment_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        @if($completedAppointments->count() == 0)
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-center">
                                <i class="bi bi-exclamation-triangle text-amber-500 text-xl"></i>
                                <p class="text-sm text-amber-700 mt-1">No completed appointments available for billing.</p>
                                <p class="text-xs text-amber-600 mt-1">Complete an appointment first to generate a bill.</p>
                            </div>
                        @endif

                        <!-- Amount -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount (FRW) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-medium">FRW</span>
                                </div>
                                <input type="number" step="100" name="amount" id="amount" value="{{ old('amount', $doctor->consultation_fee) }}" required min="0" class="w-full pl-16 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50 font-bold text-lg">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Default consultation fee: FRW {{ number_format($doctor->consultation_fee, 0) }}</p>
                            @error('amount') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes (optional)</label>
                            <textarea name="notes" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50" placeholder="Additional notes or services provided...">{{ old('notes') }}</textarea>
                            @error('notes') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <a href="{{ route('doctor.bills.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
                                <i class="bi bi-arrow-left mr-1"></i> Back to Bills
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all disabled:opacity-50" @if($completedAppointments->count() == 0) disabled @endif>
                                <i class="bi bi-send mr-2"></i> Send Bill to Patient
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>

    @push('scripts')
    <script>
        function updateAmount(select) {
            const selected = select.options[select.selectedIndex];
            const fee = selected?.dataset?.fee;
            const amountInput = document.getElementById('amount');
            if (fee && parseFloat(fee) > 0) {
                amountInput.value = fee;
            }
        }
    </script>
    @endpush
</x-app-layout>
