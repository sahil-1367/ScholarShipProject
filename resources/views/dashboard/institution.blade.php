<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50">
        <!-- Dashboard Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 animate-fade-in-up">
                        Verification Portal - <span class="text-emerald-600">{{ Auth::user()->name }}</span>
                    </h1>
                    <p class="text-slate-600 mt-2">Manage student verifications and enrollment records</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i data-lucide="clock" class="w-6 h-6 text-blue-600"></i>
                    </div>
                    <span class="badge-warning">Pending</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">Pending Verification</p>
                <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>12</p>
                <p class="text-xs text-slate-500">Awaiting your review</p>
            </div>

            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.1s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-emerald-100 p-3 rounded-lg">
                        <i data-lucide="check-circle" class="w-6 h-6 text-emerald-600"></i>
                    </div>
                    <span class="badge-success">Complete</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">Verified Students</p>
                <p class="text-3xl font-bold text-slate-900 mb-2" data-counter>1204</p>
                <p class="text-xs text-slate-500">This semester</p>
            </div>

            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.2s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <i data-lucide="trending-up" class="w-6 h-6 text-purple-600"></i>
                    </div>
                    <span class="badge-success">Excellent</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">Institution Score</p>
                <p class="text-3xl font-bold text-slate-900 mb-2">98<span class="text-lg">%</span></p>
                <p class="text-xs text-slate-500">Quality rating</p>
            </div>

            <div class="card-elevated p-6 card-hover animate-fade-in-up" style="animation-delay: 0.3s">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <i data-lucide="zap" class="w-6 h-6 text-orange-600"></i>
                    </div>
                    <span class="badge-info">Fast</span>
                </div>
                <p class="text-slate-600 text-sm font-medium mb-1">Avg. Processing Time</p>
                <p class="text-3xl font-bold text-slate-900 mb-2">2.5<span class="text-lg">h</span></p>
                <p class="text-xs text-slate-500">Per application</p>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="mb-12">
            <a href="{{ route('institution.verify.list') }}" class="btn-primary inline-flex items-center gap-2 animate-fade-in-up">
                <i data-lucide="inbox" class="w-5 h-5"></i>
                View Verification Queue
            </a>
        </div>

        <!-- Recent Verification Requests -->
        <div class="card-elevated p-8 animate-fade-in-up">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Recent Verification Requests</h2>
                    <p class="text-slate-600 text-sm mt-1">Manage student verification submissions</p>
                </div>
                <a href="{{ route('institution.verify.list') }}" class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm flex items-center gap-2">
                    View All
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Student Name</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Home State</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Course</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Status</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Applied</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-900">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-4 text-sm font-medium text-slate-900">Rahul Sharma</td>
                            <td class="px-4 py-4 text-sm text-slate-600">Bihar</td>
                            <td class="px-4 py-4 text-sm text-slate-600">B.Tech CS</td>
                            <td class="px-4 py-4">
                                <span class="badge-warning">
                                    <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                                    Pending
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-500">Oct 12, 2026</td>
                            <td class="px-4 py-4">
                                <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                    Review
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-4 text-sm font-medium text-slate-900">Priya Singh</td>
                            <td class="px-4 py-4 text-sm text-slate-600">Uttar Pradesh</td>
                            <td class="px-4 py-4 text-sm text-slate-600">MBA</td>
                            <td class="px-4 py-4">
                                <span class="badge-warning">
                                    <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                                    In Review
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-500">Oct 11, 2026</td>
                            <td class="px-4 py-4">
                                <button class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold flex items-center gap-1">
                                    Review
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-4 text-sm font-medium text-slate-900">Amit Kumar</td>
                            <td class="px-4 py-4 text-sm text-slate-600">Tamil Nadu</td>
                            <td class="px-4 py-4 text-sm text-slate-600">B.Sc Physics</td>
                            <td class="px-4 py-4">
                                <span class="badge-success">
                                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Verified
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-500">Oct 10, 2026</td>
                            <td class="px-4 py-4">
                                <button class="text-slate-600 hover:text-slate-900 text-sm font-semibold flex items-center gap-1">
                                    View
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
