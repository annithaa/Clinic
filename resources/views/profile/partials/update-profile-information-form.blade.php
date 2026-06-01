<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Photo -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-8">
            <div class="relative group">
                <div class="w-28 h-28 rounded-full overflow-hidden bg-gradient-to-br from-blue-400 to-teal-400 flex items-center justify-center text-white text-4xl font-bold shadow-lg">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        {{ substr($user->name, 0, 1) }}
                    @endif
                </div>
                <label for="photo" class="absolute bottom-1 right-1 w-9 h-9 bg-blue-600 rounded-full shadow-lg flex items-center justify-center cursor-pointer hover:bg-blue-700 transition-all duration-200 border-2 border-white opacity-90 hover:opacity-100 group-hover:scale-110">
                    <i class="bi bi-camera-fill text-white text-sm"></i>
                </label>
                <input id="photo" name="photo" type="file" accept="image/*" class="hidden" onchange="this.form.submit()">
            </div>
            <div class="flex-1">
                <p class="text-base font-semibold text-gray-900">{{ $user->name }}</p>
                <p class="text-sm text-gray-500 mt-0.5">{{ $user->email }}</p>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="bi bi-info-circle mr-1"></i>
                    Click the camera icon to update your profile photo. Supported formats: JPEG, PNG, GIF, WebP (max 2MB).
                </p>
            </div>
        </div>

        <hr class="border-gray-200">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="bi bi-person-circle text-gray-400"></i>
                    </div>
                    <x-text-input id="name" name="name" type="text" class="block w-full pl-10" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="bi bi-envelope text-gray-400"></i>
                    </div>
                    <x-text-input id="email" name="email" type="email" class="block w-full pl-10" :value="old('email', $user->email)" required autocomplete="username" />
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm text-gray-800">
                            {{ __('Your email address is unverified.') }}
                            <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-sm text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Role (read-only) -->
            <div>
                <x-input-label :value="__('Account Role')" />
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="bi bi-shield-fill-check text-gray-400"></i>
                    </div>
                    <input type="text" disabled value="{{ ucfirst($user->role) }}" class="block w-full pl-10 px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50 text-gray-500 cursor-not-allowed">
                </div>
                <p class="text-xs text-gray-400 mt-1">Role cannot be changed. Contact administrator for role changes.</p>
            </div>

            <!-- Member Since -->
            <div>
                <x-input-label :value="__('Member Since')" />
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="bi bi-calendar3 text-gray-400"></i>
                    </div>
                    <input type="text" disabled value="{{ $user->created_at ? $user->created_at->format('F d, Y') : 'N/A' }}" class="block w-full pl-10 px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50 text-gray-500 cursor-not-allowed">
                </div>
            </div>

            <!-- Phone Number -->
            <div class="md:col-span-2">
                <x-input-label for="phone" :value="__('Phone Number')" />
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="bi bi-telephone text-gray-400"></i>
                    </div>
                    <x-text-input id="phone" name="phone" type="text" class="block w-full pl-10" :value="old('phone', $user->phone)" placeholder="+1 (555) 123-4567" />
                </div>
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-blue-600 hover:to-teal-500 transition-all duration-200">
                <i class="bi bi-check-lg mr-2"></i>
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="inline-flex items-center text-sm text-green-600 font-medium"
                ><i class="bi bi-check-circle-fill mr-1.5"></i>{{ __('Saved successfully!') }}</p>
            @endif
        </div>
    </form>
</section>
