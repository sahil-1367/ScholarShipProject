<x-app-layout>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <form method="POST" action="{{ route('student.apply') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        <!-- Personal Info -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">Personal Details</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="full_name" :value="__('Full Name (As per Aadhaar)')" class="dark:text-white" />
                                    <x-text-input id="full_name" class="block mt-1 w-full dark:bg-gray-700 dark:text-white dark:border-gray-500" type="text" name="full_name" :value="Auth::user()->name" required />
                                </div>
                                
                                <div>
                                    <x-input-label for="home_state" :value="__('Home State')" class="dark:text-white" />
                                    <select id="home_state" name="home_state" class="block mt-1 w-full border-gray-300 dark:border-gray-500 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="">Select State</option>
                                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                        <option value="Assam">Assam</option>
                                        <option value="Bihar">Bihar</option>
                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                        <option value="Goa">Goa</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Haryana">Haryana</option>
                                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                                        <option value="Jharkhand">Jharkhand</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Kerala">Kerala</option>
                                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Manipur">Manipur</option>
                                        <option value="Meghalaya">Meghalaya</option>
                                        <option value="Mizoram">Mizoram</option>
                                        <option value="Nagaland">Nagaland</option>
                                        <option value="Odisha">Odisha</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Sikkim">Sikkim</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Telangana">Telangana</option>
                                        <option value="Tripura">Tripura</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                        <option value="Uttarakhand">Uttarakhand</option>
                                        <option value="West Bengal">West Bengal</option>
                                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                                        <option value="Lakshadweep">Lakshadweep</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Puducherry">Puducherry</option>
                                        <option value="Ladakh">Ladakh</option>
                                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Institution Details -->
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">Current Institution (Out of State)</h3>
                            
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <x-input-label for="institution_name" :value="__('Search Institution')" class="dark:text-white" />
                                    <x-text-input id="institution_name" class="block mt-1 w-full dark:bg-gray-700 dark:text-white dark:border-gray-500" type="text" name="institution_name" placeholder="e.g. Delhi University" required />
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="course_name" :value="__('Course Name')" class="dark:text-white" />
                                        <x-text-input id="course_name" class="block mt-1 w-full dark:bg-gray-700 dark:text-white dark:border-gray-500" type="text" name="course_name" required />
                                    </div>
                                    <div>
                                        <x-input-label for="enrollment_number" :value="__('Enrollment / Roll Number')" class="dark:text-white" />
                                        <x-text-input id="enrollment_number" class="block mt-1 w-full dark:bg-gray-700 dark:text-white dark:border-gray-500" type="text" name="enrollment_number" required />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Document Uploads -->
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">Supporting Documents</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <x-input-label for="aadhaar_doc" :value="__('Aadhaar Card (PDF/JPG)')" class="dark:text-white" />
                                    <input id="aadhaar_doc" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-white focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" type="file" name="aadhaar_doc" required>
                                </div>
                                
                                <div>
                                    <x-input-label for="id_card_doc" :value="__('Institution ID Card (PDF/JPG)')" class="dark:text-white" />
                                    <input id="id_card_doc" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-white focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" type="file" name="id_card_doc" required>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8">
                            <x-primary-button class="ml-4">
                                {{ __('Submit Application for Verification') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
