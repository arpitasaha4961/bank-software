<nav x-data="{ open: false, profileOpen: false }" class="bg-gradient-to-r from-blue-600 to-blue-800 dark:from-gray-800 dark:to-gray-900 border-b border-blue-700 dark:border-gray-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <img src="https://img.icons8.com/ios-filled/50/ffffff/bank.png" alt="Bank Icon" class="w-8 h-8">
                <a href="{{ route('dashboard') }}" class="text-white font-bold text-lg hover:text-blue-100 transition">
                    My Banking App
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="{{ route('bank-accounts.index') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-gray-700 transition">
                    Accounts
                </a>
                <a href="{{ route('bank-accounts.create') }}" class="text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-gray-700 transition">
                    New Account
                </a>
            </div>

            <!-- Profile Dropdown (Desktop) -->
            <div class="hidden md:flex items-center">
                <div class="relative" @click.outside="profileOpen = false">
                    <button @click="profileOpen = !profileOpen" class="flex items-center space-x-2 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-gray-700 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4" :class="{ 'rotate-180': profileOpen }" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="profileOpen" x-transition class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-lg shadow-xl z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-t-lg transition">
                            <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-b-lg transition">
                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                                </svg>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button @click="open = !open" class="text-white hover:bg-blue-700 dark:hover:bg-gray-700 p-2 rounded-md transition">
                    <svg class="w-6 h-6" :class="{ 'hidden': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="w-6 h-6 hidden" :class="{ 'hidden': !open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition class="md:hidden pb-4">
            <a href="{{ route('bank-accounts.index') }}" class="block text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-gray-700 transition">
                Accounts
            </a>
            <a href="{{ route('bank-accounts.create') }}" class="block text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-gray-700 transition">
                New Account
            </a>
            <hr class="my-2 border-blue-700 dark:border-gray-600">
            <a href="{{ route('profile.edit') }}" class="block text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-gray-700 transition">
                Profile
            </a>
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button type="submit" class="w-full text-left text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-gray-700 transition">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>
