<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <!-- Profile Overview Card -->
                <div class="bg-gradient-to-r from-blue-500 to-teal-400 rounded-2xl p-8 text-white shadow-xl">
                    <div class="flex items-center space-x-6">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-white/30 shadow-lg {{ $user->photo ? '' : 'bg-white/20 flex items-center justify-center' }}">
                            @if($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="bi bi-person-circle text-4xl text-white"></i>
                            @endif
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold font-poppins">{{ $user->name }}</h2>
                            <p class="text-blue-100/90">{{ $user->email }}</p>
                            <span class="inline-flex items-center px-3 py-1 mt-2 rounded-full text-xs font-medium bg-white/20 text-white backdrop-blur-sm">
                                <i class="bi bi-shield-fill-check mr-1.5"></i>
                                {{ ucfirst($user->role) }}
                                @if($user->isAdmin()) Administrator
                                @elseif($user->isDoctor()) Doctor
                                @elseif($user->isReceptionist()) Receptionist
                                @else Patient @endif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Profile Information -->
                <div class="bg-white/80 backdrop-blur-sm shadow-lg border border-gray-100 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-teal-50">
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-person-gear text-blue-600 text-xl"></i>
                            <h3 class="text-lg font-bold text-gray-900 font-poppins">Profile Information</h3>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">Update your account's profile information, photo, and email address.</p>
                    </div>
                    <div class="p-6">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Password -->
                <div class="bg-white/80 backdrop-blur-sm shadow-lg border border-gray-100 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-orange-50">
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-lock-fill text-amber-600 text-xl"></i>
                            <h3 class="text-lg font-bold text-gray-900 font-poppins">Security & Password</h3>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">Ensure your account is using a long, random password to stay secure.</p>
                    </div>
                    <div class="p-6">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="bg-white/80 backdrop-blur-sm shadow-lg border border-red-200 rounded-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-red-100 bg-gradient-to-r from-red-50 to-rose-50">
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-exclamation-triangle-fill text-red-600 text-xl"></i>
                            <h3 class="text-lg font-bold text-gray-900 font-poppins">Danger Zone</h3>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                    </div>
                    <div class="p-6">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
