<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Help & Support</h1>
                <p class="text-lg text-gray-600 dark:text-gray-300">We're here to help you with any questions or issues you may have</p>
            </div>

            <!-- Main Support Options -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <!-- Email Support -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 p-8">
                    <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Email Support</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Send us an email with your questions or concerns, or directly report a problem.</p>
                    <div class="space-y-3">
                        <a 
                            href="https://mail.google.com/mail/?view=cm&fs=1&to=rehanans412@gmail.com&su=Support%20Request%20from%20ScholarVerify&body=Please%20describe%20the%20problem%20you%20are%20facing%20here.%0A%0AApplication%20URL%3A%20%0A%0AAdditional%20details%3A%20"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-block px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition-colors duration-200"
                        >
                            Email Support
                        </a>
                        <a 
                            href="https://mail.google.com/mail/?view=cm&fs=1&to=rehanans412@gmail.com&su=Problem%20Report%20from%20ScholarVerify&body=Please%20describe%20the%20problem%20you%20are%20facing%20here.%0A%0AApplication%20URL%3A%20%0A%0AAdditional%20details%3A%20"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors duration-200"
                        >
                            Share a Problem
                        </a>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 p-8">
                    <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Frequently Asked Questions</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Find answers to common questions about our platform</p>
                    <button 
                        @click="document.getElementById('faq-section').scrollIntoView({ behavior: 'smooth' })"
                        class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors duration-200"
                    >
                        View FAQs
                    </button>
                </div>

                <!-- Live Chat -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 p-8">
                    <div class="w-16 h-16 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Live Chat</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Chat with our support team in real-time</p>
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        <p class="font-semibold">Available:</p>
                        <p>Monday - Friday: 9 AM - 6 PM</p>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div id="faq-section" class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-8 mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Frequently Asked Questions</h2>
                
                <div class="space-y-6">
                    <!-- FAQ Item 1 -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <button class="flex items-center justify-between w-full text-left" @click="toggle1 = !toggle1">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">How do I submit my scholarship application?</h3>
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-transform" :class="{ 'rotate-180': toggle1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <p class="text-gray-600 dark:text-gray-400 mt-2" x-show="toggle1">
                            To submit your scholarship application, navigate to the "Submit Verification" section in your dashboard. Fill in all required fields including your personal details, institution information, and upload supporting documents. Click "Submit Application for Verification" to complete the process.
                        </p>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <button class="flex items-center justify-between w-full text-left" @click="toggle2 = !toggle2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">What documents do I need to submit?</h3>
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-transform" :class="{ 'rotate-180': toggle2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <p class="text-gray-600 dark:text-gray-400 mt-2" x-show="toggle2">
                            You will need to submit:
                            <ul class="list-disc list-inside mt-2 ml-2">
                                <li>Aadhaar Card (PDF or JPG)</li>
                                <li>Institution ID Card (PDF or JPG)</li>
                                <li>Any additional supporting documents requested</li>
                            </ul>
                        </p>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <button class="flex items-center justify-between w-full text-left" @click="toggle3 = !toggle3">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">How can I track my application status?</h3>
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-transform" :class="{ 'rotate-180': toggle3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <p class="text-gray-600 dark:text-gray-400 mt-2" x-show="toggle3">
                            You can track your application status by clicking on "Track Status" in the left sidebar under "My Application". This will show you the current status of all your submitted applications along with any updates or actions required.
                        </p>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <button class="flex items-center justify-between w-full text-left" @click="toggle4 = !toggle4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">How long does verification take?</h3>
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-transform" :class="{ 'rotate-180': toggle4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <p class="text-gray-600 dark:text-gray-400 mt-2" x-show="toggle4">
                            Verification typically takes 5-10 business days. However, this may vary depending on the volume of applications and the complexity of your case. You will receive notifications at each stage of the verification process.
                        </p>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div class="pb-6">
                        <button class="flex items-center justify-between w-full text-left" @click="toggle5 = !toggle5">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">How do I update my profile information?</h3>
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-transform" :class="{ 'rotate-180': toggle5 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <p class="text-gray-600 dark:text-gray-400 mt-2" x-show="toggle5">
                            You can update your profile information by clicking on "Profile Settings" in the left sidebar. From there, you can update your name, email address, and change your password. All changes are saved immediately.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-gradient-to-r from-emerald-50 to-blue-50 dark:from-emerald-900/20 dark:to-blue-900/20 rounded-lg p-8 text-center">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Didn't find your answer?</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-6">Get in touch with our support team and we'll help you out</p>
                <a 
                    href="https://mail.google.com/mail/?view=cm&fs=1&to=rehanans412@gmail.com&su=Problem%20Report%20from%20ScholarVerify&body=Please%20describe%20the%20problem%20you%20are%20facing%20here.%0A%0AApplication%20URL%3A%20%0A%0AAdditional%20details%3A%20"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-block px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition-colors duration-200"
                >
                    Share Your Problem
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            // Alpine will initialize here if needed
        });
    </script>
</x-app-layout>
