<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50">
        <!-- Dashboard Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 animate-fade-in-up">
                        State Authority Dashboard - <span class="text-emerald-600">{{ Auth::user()->name }}</span>
                    </h1>
                    <p class="text-slate-600 mt-2">Approve and manage scholarship applications across your state</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i data-lucide="inbox" class="w-6 h-6 text-blue-600"></i>
                    </div>
                    <span class="badge-info">Total</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">Total Applications</p>
                <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>12450</p>
                <p class="text-xs text-slate-500">This academic year</p>
            </div>

            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.1s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-emerald-100 p-3 rounded-lg">
                        <i data-lucide="check-circle-2" class="w-6 h-6 text-emerald-600"></i>
                    </div>
                    <span class="badge-success">Verified</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">Institution Verified</p>
                <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>9820</p>
                <p class="text-xs text-slate-500">Ready for approval</p>
            </div>

            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.2s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i data-lucide="thumb-up" class="w-6 h-6 text-blue-600"></i>
                    </div>
                    <span class="badge-success">Approved</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">State Approved</p>
                <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>8500</p>
                <p class="text-xs text-slate-500">Funds disbursed</p>
            </div>

            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.3s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-amber-100 p-3 rounded-lg">
                        <i data-lucide="alert-circle" class="w-6 h-6 text-amber-600"></i>
                    </div>
                    <span class="badge-warning">Pending</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">Pending Review</p>
                <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>1320</p>
                <p class="text-xs text-slate-500">Awaiting approval</p>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <!-- Approvals Table -->
            <div class="lg:col-span-2 card-elevated p-8 animate-fade-in-up">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Pending Final Approvals</h2>
                        <p class="text-slate-600 text-sm mt-1">Applications ready for state authorization</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Student</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Out-of-State Institution</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Score</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 text-sm font-medium text-slate-900">Rahul Sharma</td>
                                <td class="px-4 py-4 text-sm text-slate-600">Delhi University, DL</td>
                                <td class="px-4 py-4">
                                    <span class="badge-success">
                                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                        High (98%)
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                        Approve
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 text-sm font-medium text-slate-900">Priya Singh</td>
                                <td class="px-4 py-4 text-sm text-slate-600">IIT Bombay, MH</td>
                                <td class="px-4 py-4">
                                    <span class="badge-success">
                                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                        High (96%)
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                        Approve
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-4 text-sm font-medium text-slate-900">Amit Kumar</td>
                                <td class="px-4 py-4 text-sm text-slate-600">Anna University, TN</td>
                                <td class="px-4 py-4">
                                    <span class="badge-warning">
                                        <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                                        Medium (85%)
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                        Review
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Side Analytics -->
            <div class="space-y-8">
                <!-- Application Status -->
                <div class="card-elevated p-6 animate-fade-in-up" style="animation-delay: 0.1s">
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Status Distribution</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-slate-700">Approved</span>
                                <span class="text-sm font-bold text-emerald-600">68%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-emerald-600 h-2 rounded-full" style="width: 68%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-slate-700">Pending</span>
                                <span class="text-sm font-bold text-amber-600">21%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-amber-600 h-2 rounded-full" style="width: 21%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-semibold text-slate-700">Rejected</span>
                                <span class="text-sm font-bold text-red-600">11%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-red-600 h-2 rounded-full" style="width: 11%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alerts -->
                <div class="card-elevated p-6 animate-fade-in-up" style="animation-delay: 0.2s">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Fraud Indicators</h3>
                    <div class="space-y-3">
                        <div class="flex gap-3 p-3 bg-red-50 rounded-lg border border-red-100">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-xs font-semibold text-red-900">Unverified College</p>
                                <p class="text-xs text-red-700 mt-0.5">2 applications from MH</p>
                            </div>
                        </div>
                        <div class="flex gap-3 p-3 bg-amber-50 rounded-lg border border-amber-100">
                            <i data-lucide="info" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-xs font-semibold text-amber-900">Verification Slow</p>
                                <p class="text-xs text-amber-700 mt-0.5">Check institution response</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
