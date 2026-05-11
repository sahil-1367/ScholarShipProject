<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    @if($applications->isEmpty())
                        <div class="text-center py-10">
                            <i data-lucide="folder-open" class="w-16 h-16 mx-auto text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-medium">No Applications Found</h3>
                            <p class="text-gray-500 mt-2">You haven't submitted any scholarship verification applications yet.</p>
                            <a href="{{ route('student.apply') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors">Apply Now</a>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($applications as $app)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h4 class="text-lg font-bold">Application #{{ substr($app->_id, -6) }}</h4>
                                            <p class="text-sm text-gray-500">Submitted on {{ $app->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <span class="px-3 py-1 text-sm font-semibold rounded-full 
                                            {{ $app->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 
                                               ($app->status === 'pending_institution' || $app->status === 'pending_state' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                        </span>
                                    </div>
                                    
                                    <!-- Timeline -->
                                    <div class="relative mt-8">
                                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                            <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                                        </div>
                                        <div class="relative flex justify-between">
                                            <div>
                                                <span class="bg-blue-600 h-8 w-8 rounded-full flex items-center justify-center ring-4 ring-white dark:ring-slate-800">
                                                    <i data-lucide="check" class="text-white w-5 h-5"></i>
                                                </span>
                                                <p class="mt-2 text-xs font-medium text-center">Submitted</p>
                                            </div>
                                            
                                            <div>
                                                <span class="h-8 w-8 rounded-full flex items-center justify-center ring-4 ring-white dark:ring-slate-800 
                                                    {{ in_array($app->status, ['pending_state', 'approved']) ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500 dark:bg-gray-700' }}">
                                                    <i data-lucide="{{ in_array($app->status, ['pending_state', 'approved']) ? 'check' : 'clock' }}" class="w-5 h-5"></i>
                                                </span>
                                                <p class="mt-2 text-xs font-medium text-center">Inst. Verified</p>
                                            </div>
                                            
                                            <div>
                                                <span class="h-8 w-8 rounded-full flex items-center justify-center ring-4 ring-white dark:ring-slate-800 
                                                    {{ $app->status === 'approved' ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-500 dark:bg-gray-700' }}">
                                                    <i data-lucide="{{ $app->status === 'approved' ? 'check' : 'award' }}" class="w-5 h-5"></i>
                                                </span>
                                                <p class="mt-2 text-xs font-medium text-center">State Approved</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
