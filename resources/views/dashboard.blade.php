<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50">
        <!-- Dashboard Header -->
        <div class="bg-white border-b border-slate-200 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 animate-fade-in-up">
                            Welcome back, <span class="text-emerald-600">{{ Auth::user()->name }}</span>
                        </h1>
                        <p class="text-slate-600 mt-2">Manage your scholarship verification and applications</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <input 
                                type="text" 
                                placeholder="Search..." 
                                class="input-field w-full sm:w-64 pl-10"
                            >
                            <i data-lucide="search" class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Status Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12" data-animate>
                <!-- Card 1: Applications -->
                <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0s">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i data-lucide="file-text" class="w-6 h-6 text-blue-600"></i>
                        </div>
                        <span class="badge-info">Active</span>
                    </div>
                    <p class="text-slate-600 text-sm font-medium mb-1">Total Applications</p>
                    <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>12</p>
                    <p class="text-xs text-slate-500">2 pending review</p>
                </div>

                <!-- Card 2: Verified -->
                <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.1s">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-emerald-100 p-3 rounded-lg">
                            <i data-lucide="check-circle" class="w-6 h-6 text-emerald-600"></i>
                        </div>
                        <span class="badge-success">Complete</span>
                    </div>
                    <p class="text-slate-600 text-sm font-medium mb-1">Verified Records</p>
                    <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>8</p>
                    <p class="text-xs text-slate-500">Last updated today</p>
                </div>

                <!-- Card 3: Pending -->
                <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.2s">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-amber-100 p-3 rounded-lg">
                            <i data-lucide="clock" class="w-6 h-6 text-amber-600"></i>
                        </div>
                        <span class="badge-warning">In Progress</span>
                    </div>
                    <p class="text-slate-600 text-sm font-medium mb-1">Pending Approval</p>
                    <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>4</p>
                    <p class="text-xs text-slate-500">Awaiting institutions</p>
                </div>

                <!-- Card 4: Success Rate -->
                <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.3s">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i data-lucide="trending-up" class="w-6 h-6 text-purple-600"></i>
                        </div>
                        <span class="badge-success">Excellent</span>
                    </div>
                    <p class="text-slate-600 text-sm font-medium mb-1">Success Rate</p>
                    <p class="text-3xl font-bold text-slate-900 mb-2">98<span class="text-lg">%</span></p>
                    <p class="text-xs text-slate-500">↑ 5% from last month</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mb-12" data-animate>
                <h2 class="text-2xl font-bold text-slate-900 mb-6 animate-fade-in-up">Quick Actions</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <button class="btn-primary justify-center items-center gap-2 animate-fade-in-up" style="animation-delay: 0s">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        New Application
                    </button>
                    <button class="btn-secondary justify-center items-center gap-2 animate-fade-in-up" style="animation-delay: 0.1s">
                        <i data-lucide="download" class="w-5 h-5"></i>
                        Download Documents
                    </button>
                    <button class="btn-secondary justify-center items-center gap-2 animate-fade-in-up" style="animation-delay: 0.2s">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                        Contact Support
                    </button>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card-elevated p-8 mb-12 animate-fade-in-up" data-animate>
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Recent Applications</h2>
                        <p class="text-slate-600 text-sm mt-1">Track your scholarship applications</p>
                    </div>
                    <a href="#" class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm flex items-center gap-2">
                        View All
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Application</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Institution</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Status</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Submitted</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 text-sm font-medium text-slate-900">SC/ST Scholarship 2024</td>
                                <td class="px-4 py-4 text-sm text-slate-600">Delhi University</td>
                                <td class="px-4 py-4">
                                    <span class="badge-success">
                                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Verified
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-slate-500">Mar 15, 2024</td>
                                <td class="px-4 py-4">
                                    <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                        View
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 text-sm font-medium text-slate-900">Merit Scholarship</td>
                                <td class="px-4 py-4 text-sm text-slate-600">IIT Bombay</td>
                                <td class="px-4 py-4">
                                    <span class="badge-warning">
                                        <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                                        Pending
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-slate-500">Mar 18, 2024</td>
                                <td class="px-4 py-4">
                                    <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                        View
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 text-sm font-medium text-slate-900">Minorities Scholarship</td>
                                <td class="px-4 py-4 text-sm text-slate-600">Anna University</td>
                                <td class="px-4 py-4">
                                    <span class="badge-info">
                                        <span class="inline-block w-2 h-2 rounded-full bg-blue-500"></span>
                                        In Review
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-sm text-slate-500">Mar 10, 2024</td>
                                <td class="px-4 py-4">
                                    <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                        View
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Stats & Progress -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Progress Card -->
                <div class="card-elevated p-8 animate-fade-in-up" data-animate>
                    <h3 class="text-xl font-bold text-slate-900 mb-6">Application Progress</h3>
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-slate-700">Document Verification</span>
                                <span class="text-sm font-bold text-emerald-600">100%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-emerald-600 h-2 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-slate-700">Institution Review</span>
                                <span class="text-sm font-bold text-blue-600">75%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 75%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-slate-700">State Approval</span>
                                <span class="text-sm font-bold text-amber-600">50%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-amber-600 h-2 rounded-full" style="width: 50%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Information Card -->
                <div class="card-elevated p-8 animate-fade-in-up" data-animate style="animation-delay: 0.1s">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">Important Information</h3>
                    <div class="space-y-4">
                        <div class="flex gap-4 p-4 bg-blue-50 rounded-lg border border-blue-100">
                            <i data-lucide="info" class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-blue-900">New Feature Available</p>
                                <p class="text-xs text-blue-700 mt-1">Digital signatures now available for faster processing</p>
                            </div>
                        </div>
                        <div class="flex gap-4 p-4 bg-emerald-50 rounded-lg border border-emerald-100">
                            <i data-lucide="check" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-emerald-900">All Systems Operational</p>
                                <p class="text-xs text-emerald-700 mt-1">All verification portals are running smoothly</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button class="fixed bottom-8 right-8 w-16 h-16 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white shadow-elevation-4 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-elevation-hover z-40" title="Create new application">
        <i data-lucide="plus" class="w-6 h-6"></i>
    </button>
</x-app-layout>
