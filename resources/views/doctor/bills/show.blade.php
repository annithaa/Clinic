<x-app-layout>
    <x-slot name="header">Bill Details: #{{ $bill->bill_number }}</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <!-- Bill Header -->
                    <div class="px-8 py-6 bg-gradient-to-r from-blue-500 to-teal-400 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold font-poppins">BILL</h2>
                                <p class="text-blue-100 mt-1">#{{ $bill->bill_number }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm opacity-90">Issued: {{ \Carbon\Carbon::parse($bill->created_at)->format('M d, Y') }}</p>
                                <p class="text-sm opacity-90">Status: 
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold
                                        @if($bill->status === 'paid') bg-green-500 text-white
                                        @elseif($bill->status === 'pending') bg-amber-400 text-white
                                        @else bg-red-500 text-white @endif">
                                        {{ ucfirst($bill->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <!-- Patient & Doctor Info -->
                        <div class="grid grid-cols-2 gap-8 mb-8">
                            <div>
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">{{ $bill->appointment->patient->full_name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-600">{{ $bill->appointment->patient->phone ?? '' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">Dr. {{ $bill->appointment->doctor->full_name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-600">{{ $bill->appointment->doctor->specialization ?? '' }}</p>
                            </div>
                        </div>

                        <!-- Bill Items -->
                        <div class="border-t border-b border-gray-200 py-4 mb-6">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                        <th class="pb-3">Description</th>
                                        <th class="pb-3 text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @if($bill->items)
                                        @foreach($bill->items as $item)
                                            <tr>
                                                <td class="py-3 text-sm text-gray-900">{{ $item['description'] ?? 'Consultation Fee' }}</td>
                                                <td class="py-3 text-sm text-gray-900 text-right font-semibold">FRW {{ number_format($item['amount'] ?? 0, 0) }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    <tr class="bg-gray-50">
                                        <td class="py-3 text-sm font-bold text-gray-900">Total</td>
                                        <td class="py-3 text-sm font-bold text-gray-900 text-right">FRW {{ number_format($bill->total, 0) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        @if($bill->notes)
                            <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                                <p class="text-xs font-medium text-gray-500 uppercase">Notes</p>
                                <p class="text-sm text-gray-700 mt-1">{{ $bill->notes }}</p>
                            </div>
                        @endif

                        <!-- Payment Status -->
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-6">
                            <div class="flex items-center space-x-3">
                                @if($bill->status === 'paid')
                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-check-circle-fill text-green-600 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-green-800">Payment Received</p>
                                        <p class="text-xs text-gray-600">
                                            Paid on {{ $bill->paid_at ? \Carbon\Carbon::parse($bill->paid_at)->format('M d, Y H:i') : 'N/A' }}
                                        </p>
                                        @if($bill->payment && $bill->payment->transaction_id)
                                            <p class="text-xs text-gray-500">Transaction: {{ $bill->payment->transaction_id }}</p>
                                        @endif
                                    </div>
                                @else
                                    <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-clock-fill text-amber-600 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-amber-800">Awaiting Payment</p>
                                        <p class="text-xs text-gray-600">Patient has been notified and can pay online</p>
                                    </div>
                                @endif
                            </div>
                            @if($bill->status === 'paid' && $bill->payment && $bill->payment->received_by === null)
                                <form method="POST" action="{{ route('doctor.payments.accept', $bill->payment) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-green-500 rounded-xl hover:bg-green-600 transition-all">
                                        <i class="bi bi-check2 mr-1.5"></i> Accept Payment
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 flex justify-between">
                        <a href="{{ route('doctor.bills.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
                            <i class="bi bi-arrow-left mr-1"></i> Back to Bills
                        </a>
                        @if($bill->status === 'paid')
                            <span class="text-sm text-green-600">
                                <i class="bi bi-check-circle mr-1"></i> Payment Verified
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
