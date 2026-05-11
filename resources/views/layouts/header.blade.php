<!-- Top Header -->
<header class="h-20 flex items-center justify-between px-4 sm:px-8 bg-white/70 backdrop-blur-xl border-b border-slate-100 sticky top-0 z-30 transition-all duration-300 shadow-sm hover:shadow-md">
    
    <!-- Mobile Menu Button & Breadcrumb -->
    <div class="flex items-center gap-4">
        <button @click="sidebarOpen = true" class="lg:hidden p-2.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-all duration-200 no-ripple">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
        
        <div class="hidden sm:block">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                {{ $header ?? 'Dashboard' }}
            </h1>
            <p class="text-sm text-slate-500 mt-0.5">Welcome back to your dashboard</p>
        </div>
    </div>

    <!-- Right Side Actions -->
    <div class="flex items-center gap-6">
        <!-- Search -->
        <div class="hidden md:flex items-center relative group">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 group-focus-within:text-emerald-500 transition-colors duration-200"></i>
            <input 
                type="text" 
                placeholder="Quick search..." 
                class="pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 rounded-full text-sm transition-all duration-200 w-64 text-slate-700 placeholder:text-slate-400"
            >
        </div>

        <!-- Notifications -->
        <div x-data="{ notificationsOpen: false }" class="relative">
            <button 
                @click="notificationsOpen = !notificationsOpen" 
                @click.away="notificationsOpen = false"
                class="relative p-2.5 rounded-full text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-all duration-200 no-ripple group" 
                title="Notifications"
            >
                <i data-lucide="bell" class="w-5 h-5 group-hover:scale-110 transition-transform duration-200"></i>
                <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-500 rounded-full ring-2 ring-white animate-pulse"></span>
            </button>

            <!-- Notifications Dropdown Menu -->
            <div 
                x-show="notificationsOpen" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="absolute right-0 mt-3 w-96 bg-white rounded-[28px] shadow-2xl border border-slate-200 overflow-hidden z-50" 
                x-cloak
            >
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                    <p class="text-sm font-semibold text-slate-900">Notifications</p>
                </div>

                <div class="max-h-96 overflow-y-auto bg-white">
                    <!-- Sample Notification -->
                    <div class="px-6 py-4 hover:bg-slate-50 transition-all duration-200 border-b border-slate-100 cursor-pointer">
                        <div class="flex items-start gap-4">
                            <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-emerald-500"></span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-900">Application Status Update</p>
                                <p class="text-sm text-slate-500 mt-1">Your scholarship application has been received.</p>
                                <p class="text-xs text-slate-400 mt-2">2 hours ago</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Notification -->
                    <div class="px-6 py-4 hover:bg-slate-50 transition-all duration-200 border-b border-slate-100 cursor-pointer">
                        <div class="flex items-start gap-4">
                            <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-blue-500"></span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-900">Profile Verification Required</p>
                                <p class="text-sm text-slate-500 mt-1">Please verify your email address to proceed.</p>
                                <p class="text-xs text-slate-400 mt-2">1 day ago</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Notification -->
                    <div class="px-6 py-4 hover:bg-slate-50 transition-all duration-200 border-b border-slate-100 cursor-pointer">
                        <div class="flex items-start gap-4">
                            <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-amber-500"></span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-900">Documents Pending</p>
                                <p class="text-sm text-slate-500 mt-1">You have pending document uploads required.</p>
                                <p class="text-xs text-slate-400 mt-2">3 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-4 bg-slate-50 border-t border-slate-200">
                    <a 
                        href="{{ route('notifications') }}" 
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block text-center text-sm font-semibold text-emerald-600 hover:text-emerald-700 transition-all duration-200"
                    >
                        View All Notifications
                    </a>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown (Alpine Component) -->
        <div x-data="{ dropdownOpen: false }" class="relative">
            <button 
                @click="dropdownOpen = !dropdownOpen" 
                @click.away="dropdownOpen = false" 
                class="flex items-center gap-3 px-3 py-1.5 rounded-full hover:bg-slate-100 transition-all duration-200 border border-transparent hover:border-slate-200 group no-ripple"
            >
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white font-bold shadow-md group-hover:shadow-lg transition-all duration-200 group-hover:scale-105">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="hidden md:block text-left">
                    <p class="text-sm font-semibold text-slate-900 leading-none">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500 mt-1 capitalize">{{ str_replace('_', ' ', Auth::user()->role) }}</p>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 hidden md:block group-hover:rotate-180 transition-transform duration-200"></i>
            </button>

            <!-- Dropdown Menu -->
            <div 
                x-show="dropdownOpen" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 animate-scale-in" 
                x-cloak
            >
                
                <div class="px-4 py-3 border-b border-slate-100 mb-2">
                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate mt-1">{{ Auth::user()->email }}</p>
                </div>

                <a 
                    href="{{ route('profile.edit') }}" 
                    class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200 flex items-center gap-3"
                >
                    <i data-lucide="user" class="w-4 h-4"></i> 
                    <span>Profile Settings</span>
                </a>
                
                <a 
                    href="#" 
                    class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-all duration-200 flex items-center gap-3"
                >
                    <i data-lucide="settings" class="w-4 h-4"></i> 
                    <span>Preferences</span>
                </a>

                <div class="border-t border-slate-100 mt-2 pt-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button 
                            type="submit" 
                            class="w-full text-left px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200 flex items-center gap-3 rounded-lg"
                        >
                            <i data-lucide="log-out" class="w-4 h-4"></i> 
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

