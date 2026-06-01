<x-app-layout>
    <x-slot name="header">
        {{ auth()->user()->isAdmin() ? 'Admin Dashboard' : (auth()->user()->isDoctor() ? 'Doctor Dashboard' : (auth()->user()->isReceptionist() ? 'Reception Dashboard' : 'Patient Dashboard')) }}
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-arrow-repeat text-blue-600 text-3xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800 font-poppins">Redirecting to your dashboard...</h2>
                <p class="text-gray-600 mt-2">Please wait while we load your personalized dashboard.</p>
                <meta http-equiv="refresh" content="0;url={{ route('dashboard') }}">
            </div>
        </div>
    </div>
</x-app-layout>
