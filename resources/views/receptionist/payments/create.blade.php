<x-app-layout>
    <x-slot name="header">Record Payment</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-8">
                    <form method="POST" action="{{ route('receptionist.payments.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Appointment <span class="text-red-500">*</span></label>
                            <select name="appointment_id" id="appointmentSelect" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50">
                                <option value="">-- Select Appointment --</option>
                                @foreach($appointments as $appt)
                                    <option value="{{ $appt->id }}" data-doctor="{{ $appt->doctor->full_name ?? '' }}" data-fee="{{ $appt->doctor->consultation_fee ?? 0 }}" {{ old('appointment_id') == $appt->id ? 'selected' : '' }}>
                                        #{{ $appt->id }} - {{ $appt->patient->full_name ?? 'N/A' }} with Dr. {{ $appt->doctor->full_name ?? 'N/A' }} ({{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('appointment_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount ($) <span class="text-red-500">*</span></label>
                            <input type="number" name="amount" id="amount" step="0.01" min="0" value="{{ old('amount') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50" placeholder="0.00">
                            @error('amount') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="relative flex flex-col items-center p-4 border-2 rounded-xl cursor-pointer transition-all has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-gray-200 hover:border-blue-300">
                                    <input type="radio" name="payment_method" value="cash" class="sr-only" required>
                                    <i class="bi bi-cash text-2xl text-green-500"></i>
                                    <span class="text-xs font-medium mt-1">Cash</span>
                                </label>
                                <label class="relative flex flex-col items-center p-4 border-2 rounded-xl cursor-pointer transition-all has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-gray-200 hover:border-blue-300">
                                    <input type="radio" name="payment_method" value="card" class="sr-only">
                                    <i class="bi bi-credit-card text-2xl text-blue-500"></i>
                                    <span class="text-xs font-medium mt-1">Card</span>
                                </label>
                                <label class="relative flex flex-col items-center p-4 border-2 rounded-xl cursor-pointer transition-all has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-gray-200 hover:border-blue-300">
                                    <input type="radio" name="payment_method" value="mobile_money" class="sr-only">
                                    <i class="bi bi-phone text-2xl text-purple-500"></i>
                                    <span class="text-xs font-medium mt-1">Mobile Money</span>
                                </label>
                                <label class="relative flex flex-col items-center p-4 border-2 rounded-xl cursor-pointer transition-all has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 border-gray-200 hover:border-blue-300">
                                    <input type="radio" name="payment_method" value="bank_transfer" class="sr-only">
                                    <i class="bi bi-bank text-2xl text-amber-500"></i>
                                    <span class="text-xs font-medium mt-1">Bank Transfer</span>
                                </label>
                            </div>
                            @error('payment_method') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                            <textarea name="notes" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white/50" placeholder="Optional notes...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <a href="{{ route('receptionist.payments.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
                                <i class="bi bi-arrow-left mr-1"></i> Back
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow hover:shadow-xl transition-all">
                                <i class="bi bi-check-lg mr-2"></i> Record Payment & Generate Receipt
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>

    @push('scripts')
    <script>
        document.getElementById('appointmentSelect').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const fee = selected.dataset.fee || 0;
            document.getElementById('amount').value = fee;
        });
    </script>
    @endpush
</x-app-layout>
