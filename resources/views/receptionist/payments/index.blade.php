<x-app-layout>
    <x-slot name="header">Payments Management</x-slot>
    <x-slot name="header-actions">
        <a href="{{ route('receptionist.payments.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
            <i class="bi bi-plus-lg mr-1.5"></i> Record Payment
        </a>
        <a href="{{ route('receptionist.payments.reports') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all ml-2">
            <i class="bi bi-bar-chart mr-1.5"></i> Reports
        </a>
    </x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Today's Revenue</p>
                                <p class="text-3xl font-bold text-green-600 font-poppins mt-1">FRW {{ number_format($totalToday, 0) }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center"><i class="bi bi-cash-stack text-white text-2xl"></i></div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">This Month</p>
                                <p class="text-3xl font-bold text-blue-600 font-poppins mt-1">FRW {{ number_format($totalMonth, 0) }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center"><i class="bi bi-graph-up-arrow text-white text-2xl"></i></div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Transactions</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $payments->total() }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center"><i class="bi bi-receipt text-white text-2xl"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Payments Table -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <input type="date" name="date" value="{{ request('date') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                            <select name="status" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                                <option value="">All Status</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                            <select name="payment_method" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                                <option value="">All Methods</option>
                                <option value="online" {{ request('payment_method') === 'online' ? 'selected' : '' }}>Online</option>
                                <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                                <option value="mobile_money" {{ request('payment_method') === 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                            </select>
                            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200">Filter</button>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Received By</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($payments as $payment)
                                    <tr class="hover:bg-blue-50/50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-mono text-gray-900">{{ $payment->transaction_id ?? 'N/A' }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-2">
                                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-xs font-bold">{{ substr($payment->patient->full_name ?? '?', 0, 1) }}</div>
                                                <span class="text-sm font-medium text-gray-900">{{ $payment->patient->full_name ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-900">FRW {{ number_format($payment->amount, 0) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->receivedBy->name ?? 'Online' }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('receptionist.payments.show', $payment) }}" class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                                <i class="bi bi-eye mr-1"></i>View
                                            </a>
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
