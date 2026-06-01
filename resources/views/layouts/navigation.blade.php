<nav x-data="{ open: false, profileOpen: false }" class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-teal-400 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                        <i class="bi bi-heart-pulse-fill text-white text-lg"></i>
                    </div>
                    <div class="hidden sm:block">
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent font-poppins">Smart Clinic</span>
                    </div>
                </a>

                <!-- Navigation Links -->
                <div class="hidden sm:ml-10 sm:flex sm:space-x-1">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm">
                                <i class="bi bi-house-door-fill mr-1.5"></i>Dashboard
                            </x-nav-link>
                            <div class="nav-dropdown relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                <button class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">
                                    <i class="bi bi-people-fill mr-1.5"></i>Patients <i class="bi bi-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div x-show="open" x-cloak class="absolute left-0 mt-1 w-48 bg-white/95 backdrop-blur-md rounded-xl shadow-xl border border-gray-100 py-2 z-50" @mouseenter="open = true" @mouseleave="open = false">
                                    <a href="{{ route('admin.patients.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-list-ul mr-2 text-blue-400"></i> All Patients
                                    </a>
                                    <a href="{{ route('admin.patients.create') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-person-plus mr-2 text-green-400"></i> Add Patient
                                    </a>
                                </div>
                            </div>
                            <div class="nav-dropdown relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                <button class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">
                                    <i class="bi bi-person-badge-fill mr-1.5"></i>Doctors <i class="bi bi-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div x-show="open" x-cloak class="absolute left-0 mt-1 w-48 bg-white/95 backdrop-blur-md rounded-xl shadow-xl border border-gray-100 py-2 z-50" @mouseenter="open = true" @mouseleave="open = false">
                                    <a href="{{ route('admin.doctors.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-list-ul mr-2 text-blue-400"></i> All Doctors
                                    </a>
                                    <a href="{{ route('admin.doctors.create') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-person-plus mr-2 text-green-400"></i> Add Doctor
                                    </a>
                                </div>
                            </div>
                            <div class="nav-dropdown relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                <button class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">
                                    <i class="bi bi-calendar-check-fill mr-1.5"></i>Appointments <i class="bi bi-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div x-show="open" x-cloak class="absolute left-0 mt-1 w-52 bg-white/95 backdrop-blur-md rounded-xl shadow-xl border border-gray-100 py-2 z-50" @mouseenter="open = true" @mouseleave="open = false">
                                    <a href="{{ route('admin.appointments.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-list-ul mr-2 text-blue-400"></i> All Appointments
                                    </a>
                                    <a href="{{ route('admin.appointments.create') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-plus-circle mr-2 text-green-400"></i> Book Appointment
                                    </a>
                                    <a href="{{ route('admin.appointments.calendar') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-calendar3 mr-2 text-purple-400"></i> Calendar View
                                    </a>
                                </div>
                            </div>
                            <div class="nav-dropdown relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                <button class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">
                                    <i class="bi bi-file-text-fill mr-1.5"></i>Records <i class="bi bi-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div x-show="open" x-cloak class="absolute left-0 mt-1 w-52 bg-white/95 backdrop-blur-md rounded-xl shadow-xl border border-gray-100 py-2 z-50" @mouseenter="open = true" @mouseleave="open = false">
                                    <a href="{{ route('admin.medical-records.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-folder2-open mr-2 text-amber-400"></i> Medical Records
                                    </a>
                                    <a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                        <i class="bi bi-bar-chart-fill mr-2 text-indigo-400"></i> Reports
                                    </a>
                                </div>
                            </div>
                            <x-nav-link :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')" class="text-sm">
                                <i class="bi bi-credit-card mr-1.5"></i>Payments
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="text-sm">
                                <i class="bi bi-gear-fill mr-1.5"></i>Users
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users.pending-approval')" :active="request()->routeIs('admin.users.pending-approval')" class="text-sm">
                                <i class="bi bi-person-check mr-1.5"></i>Approvals
                            </x-nav-link>
                        @elseif(auth()->user()->isDoctor())
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm">
                                <i class="bi bi-house-door-fill mr-1.5"></i>Dashboard
                            </x-nav-link>
                            <x-nav-link :href="route('doctor.appointments.index')" :active="request()->routeIs('doctor.appointments.*')" class="text-sm">
                                <i class="bi bi-calendar-check mr-1.5"></i>Appointments
                            </x-nav-link>
                            <x-nav-link :href="route('doctor.patients.index')" :active="request()->routeIs('doctor.patients.*')" class="text-sm">
                                <i class="bi bi-people mr-1.5"></i>My Patients
                            </x-nav-link>
                            <x-nav-link :href="route('doctor.medical-records.index')" :active="request()->routeIs('doctor.medical-records.*')" class="text-sm">
                                <i class="bi bi-file-text mr-1.5"></i>Records
                            </x-nav-link>
                            <x-nav-link :href="route('doctor.bills.index')" :active="request()->routeIs('doctor.bills.*')" class="text-sm">
                                <i class="bi bi-receipt mr-1.5"></i>Bills
                            </x-nav-link>
                            <x-nav-link :href="route('doctor.payments.index')" :active="request()->routeIs('doctor.payments.*')" class="text-sm">
                                <i class="bi bi-credit-card mr-1.5"></i>Payments
                            </x-nav-link>
                        @elseif(auth()->user()->isReceptionist())
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm">
                                <i class="bi bi-house-door-fill mr-1.5"></i>Dashboard
                            </x-nav-link>
                            <x-nav-link :href="route('receptionist.appointments.index')" :active="request()->routeIs('receptionist.appointments.*')" class="text-sm">
                                <i class="bi bi-calendar-check mr-1.5"></i>Appointments
                            </x-nav-link>
                            <x-nav-link :href="route('receptionist.patients.index')" :active="request()->routeIs('receptionist.patients.*')" class="text-sm">
                                <i class="bi bi-people mr-1.5"></i>Patients
                            </x-nav-link>
                            <x-nav-link :href="route('receptionist.schedule')" :active="request()->routeIs('receptionist.schedule')" class="text-sm">
                                <i class="bi bi-calendar-week mr-1.5"></i>Schedule
                            </x-nav-link>
                        @elseif(auth()->user()->isPatient())
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm">
                                <i class="bi bi-house-door-fill mr-1.5"></i>Dashboard
                            </x-nav-link>
                            <x-nav-link :href="route('patient.appointments.index')" :active="request()->routeIs('patient.appointments.*')" class="text-sm">
                                <i class="bi bi-calendar-check mr-1.5"></i>Appointments
                            </x-nav-link>
                            <x-nav-link :href="route('patient.payments.index')" :active="request()->routeIs('patient.payments.*')" class="text-sm">
                                <i class="bi bi-credit-card mr-1.5"></i>Payments
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('profile.edit') }}" class="hidden sm:flex items-center space-x-2 px-3 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">
                        <i class="bi bi-bell text-lg"></i>
                    </a>
                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="flex items-center space-x-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200 border border-transparent hover:border-blue-100">
                            <div class="w-8 h-8 rounded-full overflow-hidden flex items-center justify-center text-white text-xs font-bold shadow-md {{ auth()->user()->photo ? '' : 'bg-gradient-to-br from-blue-500 to-teal-400' }}">
                                @if(auth()->user()->photo)
                                    <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                @endif
                            </div>
                            <span class="hidden sm:block">{{ auth()->user()->name }}</span>
                            <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ auth()->user()->isAdmin() ? 'bg-purple-100 text-purple-800' : (auth()->user()->isDoctor() ? 'bg-blue-100 text-blue-800' : (auth()->user()->isReceptionist() ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800')) }}">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                            <i class="bi bi-chevron-down text-xs"></i>
                        </button>
                        <div x-show="open" x-cloak @click="open = false" class="absolute right-0 mt-2 w-56 bg-white/95 backdrop-blur-md rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden flex-shrink-0 {{ auth()->user()->photo ? '' : 'bg-gradient-to-br from-blue-500 to-teal-400 flex items-center justify-center text-white font-bold' }}">
                                        @if(auth()->user()->photo)
                                            <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                <i class="bi bi-person-circle mr-2 text-blue-400"></i> Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-700 transition-colors">
                                    <i class="bi bi-box-arrow-right mr-2 text-red-400"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition-all">Log in</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-teal-400 hover:from-blue-600 hover:to-teal-500 px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">Register</a>
                @endauth

                <!-- Mobile Hamburger -->
                <button @click="open = !open" class="sm:hidden p-2 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all">
                    <i class="bi bi-list text-xl" x-show="!open"></i>
                    <i class="bi bi-x text-xl" x-show="open" x-cloak></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-cloak class="sm:hidden bg-white/95 backdrop-blur-md border-t border-gray-200">
        <div class="px-4 py-3 space-y-1">
            @auth
                @if(auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="bi bi-house-door-fill mr-2"></i>Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.patients.index')" :active="request()->routeIs('admin.patients.*')">
                        <i class="bi bi-people-fill mr-2"></i>Patients
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.doctors.index')" :active="request()->routeIs('admin.doctors.*')">
                        <i class="bi bi-person-badge-fill mr-2"></i>Doctors
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.appointments.index')" :active="request()->routeIs('admin.appointments.*')">
                        <i class="bi bi-calendar-check-fill mr-2"></i>Appointments
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.medical-records.index')" :active="request()->routeIs('admin.medical-records.*')">
                        <i class="bi bi-file-text-fill mr-2"></i>Medical Records
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                        <i class="bi bi-bar-chart-fill mr-2"></i>Reports
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')">
                        <i class="bi bi-credit-card mr-2"></i>Payments
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        <i class="bi bi-gear-fill mr-2"></i>Users
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users.pending-approval')" :active="request()->routeIs('admin.users.pending-approval')">
                        <i class="bi bi-person-check mr-2"></i>Approvals
                    </x-responsive-nav-link>
                @elseif(auth()->user()->isDoctor())
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="bi bi-house-door-fill mr-2"></i>Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('doctor.appointments.pending')" :active="request()->routeIs('doctor.appointments.pending')">
                        <i class="bi bi-inbox mr-2"></i>Pending
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('doctor.appointments.index')" :active="request()->routeIs('doctor.appointments.*')">
                        <i class="bi bi-calendar-check mr-2"></i>Appointments
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('doctor.patients.index')" :active="request()->routeIs('doctor.patients.*')">
                        <i class="bi bi-people mr-2"></i>My Patients
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('doctor.medical-records.index')" :active="request()->routeIs('doctor.medical-records.*')">
                        <i class="bi bi-file-text mr-2"></i>Records
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('doctor.bills.index')" :active="request()->routeIs('doctor.bills.*')">
                        <i class="bi bi-receipt mr-2"></i>Bills
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('doctor.payments.index')" :active="request()->routeIs('doctor.payments.*')">
                        <i class="bi bi-credit-card mr-2"></i>Payments
                    </x-responsive-nav-link>
                @elseif(auth()->user()->isReceptionist())
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="bi bi-house-door-fill mr-2"></i>Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('receptionist.appointments.index')" :active="request()->routeIs('receptionist.appointments.*')">
                        <i class="bi bi-calendar-check mr-2"></i>Appointments
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('receptionist.patients.index')" :active="request()->routeIs('receptionist.patients.*')">
                        <i class="bi bi-people mr-2"></i>Patients
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('receptionist.payments.index')" :active="request()->routeIs('receptionist.payments.*')">
                        <i class="bi bi-credit-card mr-2"></i>Payments
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('receptionist.schedule')" :active="request()->routeIs('receptionist.schedule')">
                        <i class="bi bi-calendar-week mr-2"></i>Schedule
                    </x-responsive-nav-link>
                @elseif(auth()->user()->isPatient())
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="bi bi-house-door-fill mr-2"></i>Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('patient.appointments.index')" :active="request()->routeIs('patient.appointments.*')">
                        <i class="bi bi-calendar-check mr-2"></i>Appointments
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('patient.payments.index')" :active="request()->routeIs('patient.payments.*')">
                        <i class="bi bi-credit-card mr-2"></i>Payments
                    </x-responsive-nav-link>
                @endif
                <hr class="my-2 border-gray-200">
                <x-responsive-nav-link :href="route('profile.edit')">
                    <i class="bi bi-person-circle mr-2"></i>Profile
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <i class="bi bi-box-arrow-right mr-2"></i>Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
    .nav-dropdown:hover > div { display: block; }
</style>
