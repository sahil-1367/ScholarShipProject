<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ScholarVerify') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .sidebar-transition {
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .glassmorphism {
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(0, 0, 0, 0.05);
            }

            /* Smooth Page Transitions */
            @keyframes pageEnter {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            main {
                animation: pageEnter 0.4s ease-out;
            }

            /* Smooth Sidebar Animations */
            .sidebar-enter {
                animation: slideInLeft 0.3s ease-out;
            }

            /* Loading State */
            .page-loading {
                opacity: 0.6;
                pointer-events: none;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-slate-50 via-white to-slate-50 text-slate-800 selection:bg-emerald-200 selection:text-emerald-900" x-data="{ sidebarOpen: false }">
        
        <div class="flex h-screen overflow-hidden">
            
            <!-- Mobile Sidebar Backdrop -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="transition-opacity ease-linear duration-300" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-slate-900/40 z-40 lg:hidden backdrop-blur-sm" 
                 @click="sidebarOpen = false" x-cloak></div>

            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Area -->
            <div class="flex flex-col flex-1 w-full overflow-hidden">
                <!-- Premium Header -->
                @include('layouts.header')

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto bg-gradient-to-br from-slate-50 via-white to-slate-50 transition-all duration-300">
                    <div class="p-4 sm:p-8">
                        <div class="max-w-7xl mx-auto w-full transition-all duration-300 ease-in-out animate-fade-in-up">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
            
        </div>

        <script>
            // Add loading state management
            window.showLoadingState = () => {
                document.querySelector('main').classList.add('page-loading');
            };
            
            window.hideLoadingState = () => {
                document.querySelector('main').classList.remove('page-loading');
            };
        </script>
    </body>
</html>
