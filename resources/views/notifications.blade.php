<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-slate-900 mb-2">Notifications</h1>
                <p class="text-slate-600">All your notifications are listed here. You can track status updates, verification alerts, and document reminders.</p>
            </div>

            <div class="space-y-4">
                <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-emerald-500"></span>
                        <div>
                            <p class="text-lg font-semibold text-slate-900">Application Status Update</p>
                            <p class="text-sm text-slate-500 mt-1">Your scholarship application has been received.</p>
                            <p class="text-xs text-slate-400 mt-3">2 hours ago</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-blue-500"></span>
                        <div>
                            <p class="text-lg font-semibold text-slate-900">Profile Verification Required</p>
                            <p class="text-sm text-slate-500 mt-1">Please verify your email address to proceed.</p>
                            <p class="text-xs text-slate-400 mt-3">1 day ago</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white shadow-sm p-6 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-amber-500"></span>
                        <div>
                            <p class="text-lg font-semibold text-slate-900">Documents Pending</p>
                            <p class="text-sm text-slate-500 mt-1">You have pending document uploads required.</p>
                            <p class="text-xs text-slate-400 mt-3">3 days ago</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm text-slate-500">You can also reach out to support if you need help with any notification or application issue.</p>
                <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <a href="mailto:rehanans412@gmail.com" class="inline-flex items-center justify-center rounded-full bg-emerald-600 px-5 py-3 text-white font-semibold hover:bg-emerald-700 transition-colors duration-200">
                        Contact Support
                    </a>
                    <span class="text-xs text-slate-500">Support email: rehanans412@gmail.com</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
