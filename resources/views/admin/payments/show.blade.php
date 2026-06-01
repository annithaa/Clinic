<x-app-layout>
    <x-slot name="header">Payment Details</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-8 py-6 bg-gradient-to-r from-blue-500 to-teal-400 text-white">
                        <h3 class="text-xl font-bold font-poppins">Payment Details</h3>
                        <p class="text-blue-100 mt-1">Transaction: {{ $payment->transaction_id ?? 'N/A' }}</p>
                    </div>
                    <div class="p-8">
                        <dl class="grid grid-cols-2 gap-6">
                            <div><dt class="text-xs text-gray-500 uppercase">Patient</dt><dd class="text-lg font-semibold mt-1">{{ $payment->patient->full_name ?? 'N/A' }}</dd></div>
                            <div><dt class="text-xs text-gray-500 uppercase">Doctor</dt><dd class="text-lg font-semibold mt-1">Dr. {{ $payment->appointment->doctor->full_name ?? 'N/A' }}</dd></div>
                            <div><dt class="text-xs text-gray-500 uppercase">Amount</dt><dd class="text-lg font-bold text-green-600 mt-1">FRW {{ number_format($payment->amount, 0) }}</dd></div>
                            <div><dt class="text-xs text-gray-500 uppercase">Method</dt><dd class="text-lg font-semibold mt-1">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</dd></div>
                            <div><dt class="text-xs text-gray-500 uppercase">Status</dt><dd><span class="inline-flex px-3 py-1 rounded-full text-sm font-medium @if($payment->status === 'completed') bg-green-100 text-green-800 @else bg-amber-100 text-amber-800 @endif">{{ ucfirst($payment->status) }}</span></dd></div>
                            <div><dt class="text-xs text-gray-500 uppercase">Date</dt><dd class="text-lg font-semibold mt-1">{{ $payment->created_at->format('M d, Y H:i') }}</dd></div>
                            <div><dt class="text-xs text-gray-500 uppercase">Received By</dt><dd class="text-lg font-semibold mt-1">{{ $payment->receivedBy->name ?? 'Online Payment' }}</dd></div>
                            @if($payment->paid_at)
                            <div><dt class="text-xs text-gray-500 uppercase">Paid At</dt><dd class="text-lg font-semibold mt-1">{{ \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y H:i') }}</dd></div>
                            @endif
                        </dl>
                        @if($payment->bill)
                            <div class="mt-6 bg-green-50 rounded-xl p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <i class="bi bi-receipt text-green-600 text-xl"></i>
                                        <div>
                                            <p class="font-medium text-gray-900">Bill #{{ $payment->bill->bill_number }}</p>
                                            <p class="text-xs text-gray-500">QR verification available</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('bill.verify', $payment->bill->id) }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800">Verify <i class="bi bi-box-arrow-up-right ml-1"></i></a>
                                </div>
                            </div>
                        @endif
                        @if($payment->status === 'completed')
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" onsubmit="return confirm('Refund this payment of FRW {{ number_format($payment->amount, 0) }}? This action cannot be undone.')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-xl hover:bg-red-100"><i class="bi bi-arrow-return-left mr-2"></i> Refund Payment</button>
                                </form>
                            </div>
                        @endif
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
                        <a href="{{ route('admin.payments.index') }}" class="text-sm text-gray-600 hover:text-gray-800"><i class="bi bi-arrow-left mr-1"></i> Back to Payments</a>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
