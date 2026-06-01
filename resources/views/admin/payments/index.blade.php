<x-app-layout>
    <x-slot name="header">Payment Management</x-slot>
    <x-slot name="header-actions">
        <a href="{{ route('admin.payments.report') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all">
            <i class="bi bi-bar-chart mr-1.5"></i> Financial Report
        </a>
    </x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Total Revenue</p>
                        <p class="text-3xl font-bold text-green-600 font-poppins mt-1">FRW {{ number_format($totalRevenue, 0) }}</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Today</p>
                        <p class="text-3xl font-bold text-blue-600 font-poppins mt-1">FRW {{ number_format($todayRevenue, 0) }}</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">This Month</p>
                        <p class="text-3xl font-bold text-amber-600 font-poppins mt-1">FRW {{ number_format($monthRevenue, 0) }}</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Pending</p>
                        <p class="text-3xl font-bold text-red-600 font-poppins mt-1">{{ $pendingPayments }}</p>
                    </div>
                </div>

                <!-- Payments Table -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50" placeholder="From">
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50" placeholder="To">
                            <select name="status" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                                <option value="">All Status</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200">Filter</button>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($payments as $payment)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-mono text-gray-900">{{ $payment->transaction_id ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $payment->patient->full_name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-900">FRW {{ number_format($payment->amount, 0) }}</td>
                                        <td class="px-6 py-4 text-sm">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                                @if($payment->status === 'completed') bg-green-100 text-green-800
                                                @elseif($payment->status === 'pending') bg-amber-100 text-amber-800
                                                @elseif($payment->status === 'refunded') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">{{ ucfirst($payment->status) }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.payments.show', $payment) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="bi bi-eye"></i></a>
                                                @if($payment->status === 'completed')
                                                    <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" onsubmit="return confirm('Refund this payment?')">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Refund"><i class="bi bi-arrow-return-left"></i></button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No payments found.</td></tr>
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
