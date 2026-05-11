<!-- Sidebar Container -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
       class="fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-white to-slate-50 border-r border-slate-200 lg:static lg:translate-x-0 sidebar-transition flex flex-col shadow-2xl lg:shadow-none transition-all duration-300">
    
    <!-- Sidebar Header / Logo -->
    <div class="h-20 flex items-center px-6 border-b border-slate-100 bg-white sticky top-0">
        <a href="/" class="flex items-center gap-3 group w-full transition-transform duration-300 hover:scale-105">
            <div class="bg-gradient-to-br from-slate-900 to-emerald-700 p-2.5 rounded-xl shadow-md group-hover:shadow-lg group-hover:from-emerald-600 group-hover:to-emerald-800 transition-all duration-300 transform group-hover:scale-110">
                <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
            </div>
            <div>
                <span class="font-bold text-lg tracking-tight text-slate-900">Scholar<span class="text-emerald-600">Verify</span></span>
                <p class="text-xs text-slate-500 mt-0.5">Dashboard</p>
            </div>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2 scrollbar-hide">
        <!-- Global Dashboard Link -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-md border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'group-hover:text-emerald-600' }} transition-colors duration-200"></i>
            <span>Overview</span>
            @if(request()->routeIs('dashboard'))
                <div class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></div>
            @endif
        </a>

        @if(auth()->user()->role === 'student')
            <div class="pt-6 pb-2 mt-4">
                <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">My Application</p>
            </div>
            <a href="{{ route('student.apply') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('student.apply') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-md border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <i data-lucide="file-edit" class="w-5 h-5 {{ request()->routeIs('student.apply') ? 'text-emerald-600' : 'group-hover:text-emerald-600' }} transition-colors duration-200"></i>
                <span>Submit Verification</span>
            </a>
            <a href="{{ route('student.status') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('student.status') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-md border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <i data-lucide="activity" class="w-5 h-5 {{ request()->routeIs('student.status') ? 'text-emerald-600' : 'group-hover:text-emerald-600' }} transition-colors duration-200"></i>
                <span>Track Status</span>
            </a>
        @endif

        @if(auth()->user()->role === 'institution')
            <div class="pt-6 pb-2 mt-4">
                <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Institution Portal</p>
            </div>
            <a href="{{ route('institution.verify.list') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('institution.verify.*') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-md border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <i data-lucide="users" class="w-5 h-5 {{ request()->routeIs('institution.verify.*') ? 'text-emerald-600' : 'group-hover:text-emerald-600' }} transition-colors duration-200"></i>
                <span>Verification Queue</span>
                <div class="ml-auto px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md">5</div>
            </a>
        @endif

        @if(auth()->user()->role === 'state_authority')
            <div class="pt-6 pb-2 mt-4">
                <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">State Analytics</p>
            </div>
            <a href="{{ route('state.approvals.list') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('state.approvals.*') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-md border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <i data-lucide="check-circle" class="w-5 h-5 {{ request()->routeIs('state.approvals.*') ? 'text-emerald-600' : 'group-hover:text-emerald-600' }} transition-colors duration-200"></i>
                <span>Final Approvals</span>
                <div class="ml-auto px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">12</div>
            </a>
        @endif
        
        <div class="pt-6 pb-2 mt-4">
            <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Settings</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('profile.edit') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-md border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            <i data-lucide="user" class="w-5 h-5 {{ request()->routeIs('profile.edit') ? 'text-emerald-600' : 'group-hover:text-emerald-600' }} transition-colors duration-200"></i>
            <span>Profile Settings</span>
        </a>

        <a href="{{ route('help-support') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('help-support') ? 'bg-emerald-50 text-emerald-700 font-semibold shadow-md border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
            <i data-lucide="help-circle" class="w-5 h-5 {{ request()->routeIs('help-support') ? 'text-emerald-600' : 'group-hover:text-emerald-600' }} transition-colors duration-200"></i>
            <span>Help & Support</span>
        </a>
    </div>

    <!-- Sidebar Footer (Logout) -->
    <div class="p-4 border-t border-slate-100 bg-white">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all duration-200 group border border-red-100 hover:border-red-200 hover:shadow-md">
                <i data-lucide="log-out" class="w-4 h-4 group-hover:animate-slide-in-right"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>
