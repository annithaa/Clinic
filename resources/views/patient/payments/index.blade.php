<x-app-layout>
    <x-slot name="header">Payments & Bills</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Bills</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $bills->total() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center"><i class="bi bi-receipt text-white text-2xl"></i></div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Paid Bills</p>
                                <p class="text-3xl font-bold text-green-600 font-poppins mt-1">{{ $bills->where('status', 'paid')->count() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center"><i class="bi bi-check-all text-white text-2xl"></i></div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Pending Payments</p>
                                <p class="text-3xl font-bold text-amber-600 font-poppins mt-1">{{ $bills->where('status', 'pending')->count() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center"><i class="bi bi-clock text-white text-2xl"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Bills List -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">My Bills</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bill #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($bills as $bill)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-mono font-semibold text-gray-900">{{ $bill->bill_number }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">Dr. {{ $bill->appointment->doctor->full_name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($bill->created_at)->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-900">FRW {{ number_format($bill->total, 2) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                                @if($bill->status === 'paid') bg-green-100 text-green-800
                                                @elseif($bill->status === 'pending') bg-amber-100 text-amber-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($bill->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('patient.payments.bill', $bill) }}" class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                                    <i class="bi bi-eye mr-1"></i>View
                                                </a>
                                                @if($bill->status === 'paid')
                                                    <a href="{{ route('patient.payments.print', $bill) }}" target="_blank" class="px-3 py-1.5 text-xs font-medium text-green-600 bg-green-50 rounded-lg hover:bg-green-100">
                                                        <i class="bi bi-printer mr-1"></i>Print
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-receipt text-4xl"></i>
                                            <p class="mt-2">No bills found</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($bills->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $bills->links() }}</div>
                    @endif
                </div>

                <!-- Recent Payments -->
                @if($payments->count() > 0)
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Payment History</h3>
                        <div class="space-y-3">
                            @foreach($payments as $payment)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                                            <i class="bi bi-check-circle"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">FRW {{ number_format($payment->amount, 2) }} - {{ $payment->payment_method }}</p>
                                            <p class="text-xs text-gray-500">{{ $payment->created_at->format('M d, Y H:i') }} | {{ $payment->transaction_id }}</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-green-600 font-medium">{{ $payment->status }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </x-slot>
</x-app-layout>
