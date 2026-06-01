<x-app-layout>
    <x-slot name="header">Register New Patient</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-8">
                    <form method="POST" action="{{ route('receptionist.patients.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div class="md:col-span-2">
                                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                                    class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-blue-500 focus:ring-blue-500 transition-colors @error('full_name') border-red-500 @enderror">
                                @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Gender -->
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label>
                                <select name="gender" id="gender" required
                                    class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-blue-500 focus:ring-blue-500 transition-colors @error('gender') border-red-500 @enderror">
                                    <option value="">Select Gender</option>
                                    <option value="male" @selected(old('gender') === 'male')>Male</option>
                                    <option value="female" @selected(old('gender') === 'female')>Female</option>
                                    <option value="other" @selected(old('gender') === 'other')>Other</option>
                                </select>
                                @error('gender') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Date of Birth -->
                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth <span class="text-red-500">*</span></label>
                                <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" required
                                    max="{{ date('Y-m-d') }}"
                                    class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-blue-500 focus:ring-blue-500 transition-colors @error('date_of_birth') border-red-500 @enderror">
                                @error('date_of_birth') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone <span class="text-red-500">*</span></label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                    class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-blue-500 focus:ring-blue-500 transition-colors @error('phone') border-red-500 @enderror">
                                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Emergency Contact -->
                            <div>
                                <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact</label>
                                <input type="text" name="emergency_contact" id="emergency_contact" value="{{ old('emergency_contact') }}"
                                    class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-blue-500 focus:ring-blue-500 transition-colors">
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                <textarea name="address" id="address" rows="2"
                                    class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-blue-500 focus:ring-blue-500 transition-colors">{{ old('address') }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <a href="{{ route('receptionist.patients.index') }}" class="text-sm text-gray-600 hover:text-gray-800 flex items-center">
                                <i class="bi bi-arrow-left mr-1"></i> Back to Patients
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-teal-400 text-white font-medium rounded-xl hover:shadow-lg transition-all duration-200">
                                <i class="bi bi-person-plus mr-2"></i> Register Patient
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
