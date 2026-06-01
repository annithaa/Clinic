<x-app-layout>
    <x-slot name="header">Bills & Payments</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Pending Payments</p>
                                <p class="text-3xl font-bold text-amber-600 font-poppins mt-1">{{ $pendingPayments }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                                <i class="bi bi-clock-history text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Paid Bills</p>
                                <p class="text-3xl font-bold text-green-600 font-poppins mt-1">{{ $paidPayments }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/20">
                                <i class="bi bi-check-all text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Revenue</p>
                                <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">FRW {{ number_format($totalRevenue, 0) }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                                <i class="bi bi-cash-stack text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bills List -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins">All Bills</h3>
                        <a href="{{ route('doctor.bills.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 rounded-xl shadow hover:shadow-lg transition-all">
                            <i class="bi bi-plus-lg mr-1.5"></i> New Bill
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bill #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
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
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-2">
                                                <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-teal-400 rounded-full flex items-center justify-center text-white text-xs font-bold">{{ substr($bill->appointment->patient->full_name ?? '?', 0, 1) }}</div>
                                                <span class="text-sm font-medium text-gray-900">{{ $bill->appointment->patient->full_name ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($bill->created_at)->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-900">FRW {{ number_format($bill->total, 0) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                                @if($bill->status === 'paid') bg-green-100 text-green-800
                                                @elseif($bill->status === 'pending') bg-amber-100 text-amber-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($bill->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('doctor.bills.show', $bill) }}" class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                                <i class="bi bi-eye mr-1"></i>View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-receipt text-4xl text-gray-300"></i>
                                            <p class="mt-2 font-medium">No bills yet</p>
                                            <p class="text-sm mt-1">Create a bill for a completed appointment to get started.</p>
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
            </div>
        </div>
    </x-slot>
</x-app-layout>
