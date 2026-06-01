<x-app-layout>
    <x-slot name="header">Financial Reports</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Total Revenue</p>
                        <p class="text-3xl font-bold text-green-600 font-poppins mt-1">FRW {{ number_format($totalRevenue, 0) }}</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Total Bills</p>
                        <p class="text-3xl font-bold text-gray-900 font-poppins mt-1">{{ $totalBills }}</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Paid Bills</p>
                        <p class="text-3xl font-bold text-blue-600 font-poppins mt-1">{{ $paidBills }}</p>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <p class="text-sm text-gray-500">Collection Rate</p>
                        <p class="text-3xl font-bold text-amber-600 font-poppins mt-1">{{ $totalBills > 0 ? round(($paidBills / $totalBills) * 100) : 0 }}%</p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Monthly Revenue -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Monthly Revenue</h3>
                        @if($monthlyRevenue->count() > 0)
                            <div class="space-y-3">
                                @foreach($monthlyRevenue as $revenue)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                                        <span class="text-sm font-medium text-gray-700">{{ \Carbon\Carbon::create($revenue->year, $revenue->month, 1)->format('F Y') }}</span>
                                        <div class="text-right">
                                            <span class="text-sm font-bold text-gray-900">FRW {{ number_format($revenue->total, 0) }}</span>
                                            <span class="text-xs text-gray-500 ml-2">({{ $revenue->count }})</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center py-8 text-gray-500">No revenue data available</p>
                        @endif
                    </div>

                    <!-- Payment Methods -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 font-poppins mb-4">Payment Methods Distribution</h3>
                        @if($paymentMethods->count() > 0)
                            <div class="space-y-4">
                                @foreach($paymentMethods as $method)
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-sm font-medium text-gray-700">{{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}</span>
                                            <span class="text-sm font-bold text-gray-900">FRW {{ number_format($method->total, 0) }}</span>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-full h-2.5">
                                            <div class="bg-blue-500 h-2.5 rounded-full" style="width: {{ $totalRevenue > 0 ? ($method->total / $totalRevenue) * 100 : 0 }}%"></div>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">{{ $method->count }} transactions</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center py-8 text-gray-500">No payment data available</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
