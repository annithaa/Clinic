<x-app-layout>
    <x-slot name="header">Payment Details</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-8 py-6 bg-gradient-to-r from-blue-500 to-teal-400 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold font-poppins">Payment Receipt</h3>
                                <p class="text-blue-100 mt-1">Transaction: {{ $payment->transaction_id ?? 'N/A' }}</p>
                            </div>
                            <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-white/20 text-white">{{ ucfirst($payment->status) }}</span>
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="grid grid-cols-2 gap-8 mb-8">
                            <div>
                                <p class="text-xs font-medium text-gray-500 uppercase">Patient</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">{{ $payment->patient->full_name ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-medium text-gray-500 uppercase">Doctor</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">Dr. {{ $payment->appointment->doctor->full_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="border-t border-b border-gray-200 py-4 mb-6">
                            <dl class="space-y-3">
                                <div class="flex justify-between">
                                    <dt class="text-sm text-gray-500">Amount</dt>
                                    <dd class="text-xl font-bold text-gray-900">FRW {{ number_format($payment->amount, 0) }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm text-gray-500">Payment Method</dt>
                                    <dd class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm text-gray-500">Date</dt>
                                    <dd class="text-sm text-gray-900">{{ $payment->created_at->format('F d, Y H:i') }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm text-gray-500">Received By</dt>
                                    <dd class="text-sm text-gray-900">{{ $payment->receivedBy->name ?? 'Online Payment' }}</dd>
                                </div>
                                @if($payment->paid_at)
                                <div class="flex justify-between">
                                    <dt class="text-sm text-gray-500">Paid At</dt>
                                    <dd class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($payment->paid_at)->format('F d, Y H:i') }}</dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                        @if($payment->bill)
                            <div class="bg-green-50 rounded-xl p-4 flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <i class="bi bi-receipt text-green-600 text-xl"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Bill #{{ $payment->bill->bill_number }}</p>
                                        <p class="text-xs text-gray-500">QR Code verification available</p>
                                    </div>
                                </div>
                                <a href="{{ route('patient.payments.print', $payment->bill) }}" target="_blank" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl hover:shadow-lg transition-all">
                                    <i class="bi bi-printer mr-2"></i> Print Receipt
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
                        <a href="{{ route('receptionist.payments.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
                            <i class="bi bi-arrow-left mr-1"></i> Back to Payments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
