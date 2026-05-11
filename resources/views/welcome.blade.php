<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ScholarShip Verification Portal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .glassmorphism {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .pattern-bg {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Ripple Effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s ease-out;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        button, a[class*="btn"] {
            position: relative;
            overflow: hidden;
        }

        /* Hero Glow Effect */
        .hero-glow {
            position: absolute;
            border-radius: 50%;
            opacity: 0.3;
            animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 0.3;
                transform: scale(1);
            }
            50% {
                opacity: 0.1;
                transform: scale(1.1);
            }
        }

        /* Floating Animation */
        .floating {
            animation: float 4s ease-in-out infinite;
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: linear-gradient(to bottom, #10b981, transparent);
        }

        @media (max-width: 768px) {
            .timeline::before {
                left: 0;
            }
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-800 selection:bg-emerald-200 selection:text-emerald-900">
    
    <!-- Navbar -->
    <nav class="fixed w-full z-50 glassmorphism">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="/" class="flex items-center gap-2 group">
                        <div class="bg-slate-900 p-2 rounded-lg group-hover:bg-emerald-600 transition-all duration-300 transform group-hover:scale-110">
                            <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
                        </div>
                        <span class="font-bold text-2xl tracking-tight text-slate-900">Scholar<span class="text-emerald-600">Verify</span></span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-2">
                    <a href="#features" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-full transition-all duration-300 transform hover:scale-105">Features</a>
                    <a href="#process" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-full transition-all duration-300 transform hover:scale-105">Process</a>
                    <a href="#institutions" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-full transition-all duration-300 transform hover:scale-105">Institutions</a>
                    
                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4 ml-4 pl-6 border-l border-slate-200">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-900 hover:text-emerald-600 transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-slate-900 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 active:translate-y-0">Create Account</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600 hover:text-slate-900 transition-colors no-ripple">
                        <i data-lucide="menu" class="w-6 h-6" x-show="!mobileMenuOpen"></i>
                        <i data-lucide="x" class="w-6 h-6" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div x-data="{ mobileMenuOpen: false }" x-show="mobileMenuOpen" class="md:hidden bg-white border-b border-slate-100 shadow-lg absolute w-full" x-cloak>
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="#features" class="block px-3 py-3 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900">Features</a>
                <a href="#process" class="block px-3 py-3 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900">Process</a>
                @if (Route::has('login'))
                    <div class="border-t border-slate-100 mt-4 pt-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="block px-3 py-3 rounded-lg text-base font-semibold text-emerald-600 hover:bg-emerald-50">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="block px-3 py-3 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="block w-full text-center mt-2 bg-slate-900 hover:bg-slate-800 text-white px-3 py-3 rounded-lg text-base font-semibold transition-colors">Create Account</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-slate-50">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 pattern-bg opacity-[0.3]"></div>
        
        <!-- Animated Gradient Orbs -->
        <div class="absolute top-20 left-10 w-96 h-96 bg-emerald-200/40 rounded-full blur-[100px] hero-glow"></div>
        <div class="absolute bottom-10 right-20 w-96 h-96 bg-blue-200/40 rounded-full blur-[100px] hero-glow" style="animation-delay: 2s;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-slate-200 text-slate-600 text-sm font-semibold mb-8 shadow-sm animate-fade-in-up" style="animation-delay: 0s;">
                    <span class="flex w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    National Inter-State Initiative
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-slate-900 mb-8 leading-[1.1] animate-fade-in-up" style="animation-delay: 0.1s;">
                    Bridging Borders for <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-slate-900 via-emerald-700 to-emerald-500">Student Scholarships</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed animate-fade-in-up" style="animation-delay: 0.2s;">
                    A secure, government-backed infrastructure enabling seamless institution-level verification for students studying outside their home state.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-up" style="animation-delay: 0.3s;">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-slate-900 hover:bg-emerald-600 rounded-xl transition-all duration-300 shadow-xl shadow-slate-900/10 hover:-translate-y-1 active:translate-y-0">
                        Start Verification Process
                        <i data-lucide="arrow-right" class="w-5 h-5 ml-2"></i>
                    </a>
                    <a href="#process" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-700 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 rounded-xl transition-all duration-300 shadow-sm hover:-translate-y-1 active:translate-y-0">
                        Learn How It Works
                    </a>
                </div>
                
                <div class="mt-10 flex items-center justify-center gap-2 text-sm text-slate-500 font-medium animate-fade-in-up" style="animation-delay: 0.4s;">
                    <i data-lucide="lock" class="w-4 h-4 text-emerald-600"></i>
                    256-bit encrypted & Government Compliant
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted By / Institutions Strip -->
    <section id="institutions" class="py-10 bg-white border-y border-slate-200 sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm font-semibold text-slate-400 uppercase tracking-widest mb-8">Trusted by over 5,000+ Educational Institutions Across 28 States</p>
            <div class="flex flex-wrap justify-center gap-12 md:gap-24 opacity-60 hover:opacity-100 transition-opacity duration-500 group">
                <!-- SVG Placeholders for University/State Logos -->
                <div class="flex items-center gap-2 text-xl font-bold text-slate-800 group-hover:text-emerald-600 transition-colors transform group-hover:scale-110">
                    <i data-lucide="landmark" class="w-8 h-8"></i> Delhi Uni
                </div>
                <div class="flex items-center gap-2 text-xl font-bold text-slate-800 group-hover:text-emerald-600 transition-colors transform group-hover:scale-110">
                    <i data-lucide="book-open" class="w-8 h-8"></i> IIT Bombay
                </div>
                <div class="flex items-center gap-2 text-xl font-bold text-slate-800 group-hover:text-emerald-600 transition-colors transform group-hover:scale-110">
                    <i data-lucide="library" class="w-8 h-8"></i> Anna Univ
                </div>
                <div class="flex items-center gap-2 text-xl font-bold text-slate-800 group-hover:text-emerald-600 transition-colors transform group-hover:scale-110 hidden md:flex">
                    <i data-lucide="school" class="w-8 h-8"></i> BHU Varanasi
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Counter -->
    <section class="py-20 bg-slate-900 relative overflow-hidden">
        <!-- Abstract shapes -->
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-emerald-600/10 rounded-full blur-[80px]"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-blue-600/10 rounded-full blur-[80px]"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center divide-x divide-slate-800/50">
                <div class="animate-fade-in-up" style="animation-delay: 0s;">
                    <p class="text-4xl md:text-5xl font-extrabold text-white mb-2" data-counter>28</p>
                    <span class="text-emerald-500 text-4xl md:text-5xl font-extrabold">+</span>
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mt-2">States Covered</p>
                </div>
                <div class="animate-fade-in-up" style="animation-delay: 0.1s;">
                    <p class="text-4xl md:text-5xl font-extrabold text-white mb-2" data-counter>50</p>
                    <span class="text-emerald-500 text-2xl md:text-3xl font-extrabold">k</span>
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mt-2">Verified Students</p>
                </div>
                <div class="animate-fade-in-up" style="animation-delay: 0.2s;">
                    <p class="text-4xl md:text-5xl font-extrabold text-white mb-2" data-counter>12</p>
                    <span class="text-emerald-500 text-2xl md:text-3xl font-extrabold">h</span>
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mt-2">Avg. Turnaround</p>
                </div>
                <div class="animate-fade-in-up" style="animation-delay: 0.3s;">
                    <p class="text-4xl md:text-5xl font-extrabold text-white mb-2" data-counter>100</p>
                    <span class="text-emerald-500 text-2xl md:text-3xl font-extrabold">%</span>
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mt-2">Fraud Prevention</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process" class="py-24 bg-slate-50 relative overflow-visible">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20 animate-fade-in-up">
                <h2 class="text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">How It Works</h2>
                <p class="text-slate-600 text-lg">A streamlined 4-step process to verify your scholarship eligibility across state lines</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 relative">
                <!-- Connection Lines - Desktop Only -->
                <div class="hidden lg:block absolute top-20 left-0 right-0 h-1 bg-gradient-to-r from-emerald-600 via-blue-600 via-purple-600 to-green-600 pointer-events-none" style="z-index: 0;"></div>

                <!-- Step 1 -->
                <div class="relative flex justify-center lg:block">
                    <div class="flex flex-col items-center text-center animate-fade-in-up w-full" style="animation-delay: 0s;">
                        <div class="w-16 h-16 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-lg shadow-emerald-600/50 relative z-10 flex-shrink-0">1</div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Submit Application</h3>
                        <p class="text-slate-600 text-sm">Fill out your scholarship application with required documents</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative flex justify-center lg:block">
                    <div class="flex flex-col items-center text-center animate-fade-in-up w-full" style="animation-delay: 0.1s;">
                        <div class="w-16 h-16 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-lg shadow-blue-600/50 relative z-10 flex-shrink-0">2</div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Institution Verifies</h3>
                        <p class="text-slate-600 text-sm">Your institution reviews and verifies your enrollment records</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative flex justify-center lg:block">
                    <div class="flex flex-col items-center text-center animate-fade-in-up w-full" style="animation-delay: 0.2s;">
                        <div class="w-16 h-16 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-lg shadow-slate-800/50 relative z-10 flex-shrink-0">3</div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">State Authority Approves</h3>
                        <p class="text-slate-600 text-sm">State education board reviews and grants approval</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative flex justify-center lg:block">
                    <div class="flex flex-col items-center text-center animate-fade-in-up w-full" style="animation-delay: 0.3s;">
                        <div class="w-16 h-16 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-xl mb-6 shadow-lg shadow-emerald-500/50 relative z-10 flex-shrink-0">✓</div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Funds Disbursed</h3>
                        <p class="text-slate-600 text-sm">Scholarship funds are transferred directly to your account</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20 animate-fade-in-up">
                <h2 class="text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">Enterprise-Grade Architecture</h2>
                <p class="text-slate-600 text-lg">Designed to eradicate bureaucracy, our unified ecosystem ensures swift and uncompromised verification of student credentials across state lines.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="card-elevated p-10 card-hover group animate-fade-in-up" style="animation-delay: 0s;">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center mb-8 text-slate-700 group-hover:bg-emerald-50 group-hover:text-emerald-600 group-hover:border-emerald-100 transition-all duration-300 transform group-hover:scale-110">
                        <i data-lucide="fingerprint" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Cryptographic Verification</h3>
                    <p class="text-slate-600 leading-relaxed">Direct portal-to-portal handshake ensures all student enrollment records are verified securely by the host institution without manual paper handling.</p>
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <a href="#" class="inline-flex items-center gap-2 text-emerald-600 font-semibold hover:text-emerald-700">
                            Learn more
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Feature 2 -->
                <div class="card-elevated p-10 card-hover group animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center mb-8 text-slate-700 group-hover:bg-blue-50 group-hover:text-blue-600 group-hover:border-blue-100 transition-all duration-300 transform group-hover:scale-110">
                        <i data-lucide="activity" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Real-time Telemetry</h3>
                    <p class="text-slate-600 leading-relaxed">Granular tracking for both Students and State Authorities. Monitor the live status of applications from submission straight to final disbursement.</p>
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <a href="#" class="inline-flex items-center gap-2 text-emerald-600 font-semibold hover:text-emerald-700">
                            Learn more
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Feature 3 -->
                <div class="card-elevated p-10 card-hover group animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center mb-8 text-slate-700 group-hover:bg-purple-50 group-hover:text-purple-600 group-hover:border-purple-100 transition-all duration-300 transform group-hover:scale-110">
                        <i data-lucide="database" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Centralized Data Vault</h3>
                    <p class="text-slate-600 leading-relaxed">Upload, manage, and verify documents digitally. A fully centralized, redundant repository utilizing a robust NoSQL infrastructure.</p>
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <a href="#" class="inline-flex items-center gap-2 text-emerald-600 font-semibold hover:text-emerald-700">
                            Learn more
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Additional Features Grid -->
            <div class="mt-20 grid md:grid-cols-2 gap-8">
                <div class="flex gap-6 animate-fade-in-up" style="animation-delay: 0.3s;">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-emerald-100 text-emerald-600">
                            <i data-lucide="shield" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Bank-Level Security</h3>
                        <p class="text-slate-600">256-bit SSL encryption with compliance to GDPR, HIPAA, and government standards.</p>
                    </div>
                </div>

                <div class="flex gap-6 animate-fade-in-up" style="animation-delay: 0.4s;">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-blue-100 text-blue-600">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Lightning Fast</h3>
                        <p class="text-slate-600">Sub-second response times with 99.99% uptime SLA guarantee.</p>
                    </div>
                </div>

                <div class="flex gap-6 animate-fade-in-up" style="animation-delay: 0.5s;">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-purple-100 text-purple-600">
                            <i data-lucide="users" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">24/7 Support</h3>
                        <p class="text-slate-600">Dedicated support team available round-the-clock via chat, email, and phone.</p>
                    </div>
                </div>

                <div class="flex gap-6 animate-fade-in-up" style="animation-delay: 0.6s;">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-orange-100 text-orange-600">
                            <i data-lucide="mobile" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Mobile Optimized</h3>
                        <p class="text-slate-600">Fully responsive design works seamlessly on all devices and screen sizes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-slate-900 via-emerald-900 to-slate-900 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500 rounded-full blur-[80px] hero-glow"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6 animate-fade-in-up">Ready to Simplify Your Scholarship Journey?</h2>
            <p class="text-lg text-emerald-100 mb-10 max-w-2xl mx-auto animate-fade-in-up" style="animation-delay: 0.1s;">Join thousands of students who have successfully verified their scholarships across state lines using our platform.</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-up" style="animation-delay: 0.2s;">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-900 bg-white hover:bg-emerald-50 rounded-xl transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                    Get Started Now
                    <i data-lucide="arrow-right" class="w-5 h-5 ml-2"></i>
                </a>
                <a href="#" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white border-2 border-white hover:border-emerald-400 hover:text-emerald-400 rounded-xl transition-all duration-300">
                    Schedule a Demo
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 pt-16 pb-8 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <i data-lucide="shield-check" class="w-6 h-6 text-emerald-500"></i>
                        <span class="font-bold text-xl text-white">Scholar<span class="text-emerald-500">Verify</span></span>
                    </div>
                    <p class="text-slate-400 text-sm">Empowering students with seamless scholarship verification across states.</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-bold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-slate-400 text-sm">
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Features</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Blog</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h4 class="font-bold text-white mb-4">Legal</h4>
                    <ul class="space-y-2 text-slate-400 text-sm">
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition-colors">Cookie Policy</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-bold text-white mb-4">Get in Touch</h4>
                    <ul class="space-y-2 text-slate-400 text-sm">
                        <li class="flex items-center gap-2">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                            <a href="mailto:support@scholarverify.in" class="hover:text-emerald-500 transition-colors">support@scholarverify.in</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="phone" class="w-4 h-4"></i>
                            <a href="tel:+911234567890" class="hover:text-emerald-500 transition-colors">+91-1234-567890</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <p class="text-slate-400 text-sm text-center md:text-left">
                        &copy; {{ date('Y') }} National Inter-State Scholarship Portal. All rights reserved. Built for educational equity.
                    </p>
                    <div class="flex space-x-6 text-slate-400">
                        <a href="#" class="hover:text-emerald-500 transition-colors"><span class="sr-only">Twitter</span><i data-lucide="twitter" class="w-5 h-5"></i></a>
                        <a href="#" class="hover:text-emerald-500 transition-colors"><span class="sr-only">GitHub</span><i data-lucide="github" class="w-5 h-5"></i></a>
                        <a href="#" class="hover:text-emerald-500 transition-colors"><span class="sr-only">LinkedIn</span><i data-lucide="linkedin" class="w-5 h-5"></i></a>
                        <a href="#" class="hover:text-emerald-500 transition-colors"><span class="sr-only">Mail</span><i data-lucide="mail" class="w-5 h-5"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
