<x-app-layout>
    <x-slot name="header">Bill Details</x-slot>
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
                                <p class="text-sm opacity-90">Date: {{ \Carbon\Carbon::parse($bill->created_at)->format('M d, Y') }}</p>
                                <p class="text-sm opacity-90">Status: <span class="font-semibold">{{ ucfirst($bill->status) }}</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8">
                        <!-- Patient & Doctor Info -->
                        <div class="grid grid-cols-2 gap-8 mb-8">
                            <div>
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</p>
                                <p class="text-lg font-semibold text-gray-900 mt-1">{{ $bill->patient->full_name }}</p>
                                <p class="text-sm text-gray-600">{{ $bill->patient->phone }}</p>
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
                                                <td class="py-3 text-sm text-gray-900 text-right">FRW {{ number_format($item['amount'] ?? 0, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals -->
                        <div class="flex justify-end mb-8">
                            <div class="w-64 space-y-2">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Subtotal</span>
                                    <span>FRW {{ number_format($bill->subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Tax</span>
                                    <span>FRW {{ number_format($bill->tax, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-gray-900 border-t border-gray-200 pt-2">
                                    <span>Total</span>
                                    <span>FRW {{ number_format($bill->total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- QR Code & Actions -->
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-6">
                            <div>
                                @if($bill->qr_code)
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-white p-2 rounded-lg shadow-sm">
                                            @if($bill->qr_verification_url)
                                                {!! \App\Helpers\QRCodeHelper::generate($bill->qr_verification_url, 80) !!}
                                            @else
                                                <div style="width:80px;height:80px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:10px;color:#999;border-radius:4px;text-align:center;padding:4px;">QR</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Verified Payment</p>
                                            <p class="text-xs text-gray-500">Transaction: {{ $bill->payment->transaction_id ?? 'N/A' }}</p>
                                            <a href="{{ route('bill.verify', $bill->id) }}" target="_blank" class="text-xs text-blue-600 hover:text-blue-800">Verify Bill</a>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">Payment pending</p>
                                @endif
                            </div>
                            <div class="flex space-x-3">
                                @if($bill->status === 'pending')
                                    <form method="POST" action="{{ route('patient.payments.pay', $bill) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">
                                            <i class="bi bi-credit-card mr-2"></i> Pay Online Now
                                        </button>
                                    </form>
                                @endif
                                @if($bill->status === 'paid')
                                    <a href="{{ route('patient.payments.print', $bill) }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">
                                        <i class="bi bi-printer mr-2"></i> Print Receipt
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
                        <a href="{{ route('patient.payments.index') }}" class="text-sm text-gray-600 hover:text-gray-800">
                            <i class="bi bi-arrow-left mr-1"></i> Back to Bills
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
