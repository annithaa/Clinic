<x-app-layout>
    <x-slot name="header">Payment History</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">Payment Notifications</h3>
                        <span class="text-sm text-gray-500">{{ $payments->total() }} total payments</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($payments as $payment)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-mono text-gray-900">{{ $payment->transaction_id ?? 'N/A' }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-2">
                                                <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                    {{ substr($payment->appointment->patient->full_name ?? '?', 0, 1) }}
                                                </div>
                                                <span class="text-sm font-medium text-gray-900">{{ $payment->appointment->patient->full_name ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-900">FRW {{ number_format($payment->amount, 0) }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                                @if($payment->status === 'completed') bg-green-100 text-green-800
                                                @elseif($payment->status === 'pending') bg-amber-100 text-amber-800
                                                @else bg-red-100 text-red-800 @endif">
                                                @if($payment->status === 'completed' && $payment->received_by)
                                                    Accepted
                                                @elseif($payment->status === 'completed')
                                                    Paid
                                                @else
                                                    {{ ucfirst($payment->status) }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($payment->status === 'completed' && !$payment->received_by)
                                                <form method="POST" action="{{ route('doctor.payments.accept', $payment) }}">
                                                    @csrf @method('PUT')
                                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-green-500 rounded-lg hover:bg-green-600 transition-all">
                                                        <i class="bi bi-check2 mr-1"></i> Accept
                                                    </button>
                                                </form>
                                            @elseif($payment->received_by)
                                                <span class="text-xs text-green-600 font-medium">
                                                    <i class="bi bi-check-circle mr-1"></i> Accepted
                                                </span>
                                            @else
                                                <span class="text-xs text-gray-500">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-credit-card text-4xl text-gray-300"></i>
                                            <p class="mt-2 font-medium">No payments yet</p>
                                            <p class="text-sm mt-1">Payments from patients will appear here.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($payments->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $payments->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
