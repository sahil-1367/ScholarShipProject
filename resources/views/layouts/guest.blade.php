<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-slate-50">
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
            .pattern-bg {
                background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
                background-size: 24px 24px;
            }
        </style>
    </head>
    <body class="font-sans text-slate-800 antialiased selection:bg-emerald-200 selection:text-emerald-900">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50 relative overflow-hidden">
            <div class="absolute inset-0 pattern-bg opacity-[0.3]"></div>
            
            <!-- Subtle gradient orb -->
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-[600px] h-[300px] bg-emerald-100/60 rounded-full blur-[80px] pointer-events-none"></div>

            <div class="relative z-10 mb-8">
                <a href="/" class="flex items-center gap-2 group">
                    <div class="bg-slate-900 p-2 rounded-lg group-hover:bg-emerald-600 transition-colors duration-300 shadow-md">
                        <i data-lucide="shield-check" class="w-8 h-8 text-white"></i>
                    </div>
                    <span class="font-bold text-3xl tracking-tight text-slate-900">Scholar<span class="text-emerald-600">Verify</span></span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-8 bg-white shadow-xl shadow-slate-200/50 border border-slate-100 sm:rounded-2xl relative z-10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
