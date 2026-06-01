<x-app-layout>
    <x-slot name="header">Payment Reports</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Date Filter -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <form method="GET" class="flex items-end space-x-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                            <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm bg-white/50">
                        </div>
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-medium rounded-xl shadow hover:shadow-lg transition-all">Generate Report</button>
                    </form>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Total Revenue</p>
                        <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">FRW {{ number_format($totalRevenue, 0) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $payments->count() }} transactions</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Period</p>
                        <p class="text-lg font-bold text-gray-900 font-poppins mt-1">{{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Avg. Per Transaction</p>
                        <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">
                            FRW {{ number_format($payments->count() > 0 ? $totalRevenue / $payments->count() : 0, 0) }}
                        </p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Payment Methods Breakdown -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Payment Methods</h3>
                        @if($paymentMethods->count() > 0)
                            <div class="space-y-4">
                                @foreach($paymentMethods as $method => $data)
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-sm font-medium text-gray-700">
                                                <i class="bi bi-{{ $method === 'cash' ? 'cash' : ($method === 'card' ? 'credit-card' : ($method === 'mobile_money' ? 'phone' : 'bank')) }} mr-2 text-blue-500"></i>
                                                {{ ucfirst(str_replace('_', ' ', $method)) }}
                                            </span>
                                            <span class="text-sm font-bold text-gray-900">FRW {{ number_format($data['total'], 0) }}</span>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-full h-2">
                                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $totalRevenue > 0 ? ($data['total'] / $totalRevenue) * 100 : 0 }}%"></div>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">{{ $data['count'] }} transactions</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center py-8 text-gray-500">No payment data for this period</p>
                        @endif
                    </div>

                    <!-- Daily Revenue -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Daily Revenue</h3>
                        @if($dailyRevenue->count() > 0)
                            <div class="space-y-3">
                                @foreach($dailyRevenue as $date => $data)
                                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                        <span class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</span>
                                        <div class="text-right">
                                            <span class="text-sm font-bold text-gray-900">FRW {{ number_format($data['total'], 0) }}</span>
                                            <span class="text-xs text-gray-500 ml-2">({{ $data['count'] }})</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center py-8 text-gray-500">No daily data for this period</p>
                        @endif
                    </div>
                </div>

                <!-- Transaction List -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Transactions</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                    <th class="px-4 py-3">Date</th>
                                    <th class="px-4 py-3">Patient</th>
                                    <th class="px-4 py-3">Method</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($payments as $payment)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $payment->patient->full_name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3"><span class="text-xs font-medium px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span></td>
                                        <td class="px-4 py-3 text-sm font-bold text-gray-900 text-right">FRW {{ number_format($payment->amount, 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
