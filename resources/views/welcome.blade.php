<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Corporate Portal') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-fade-right {
            animation: fadeInRight 0.8s ease-out forwards;
        }

        .animate-scale {
            animation: scaleIn 1s ease-out forwards;
        }

        .delay-1 {
            animation-delay: 0.2s;
        }

        .delay-2 {
            animation-delay: 0.4s;
        }

        .delay-3 {
            animation-delay: 0.6s;
        }

        @keyframes iconHover {
            0% {
                transform: scale(1) translateY(0) translateX(0) rotate(0deg);
            }

            50% {
                transform: scale(1.15) translateY(-4px) translateX(2px) rotate(5deg);
            }

            100% {
                transform: scale(1.1) translateY(0) translateX(0) rotate(0deg);
            }
        }

        .group:hover .animate-icon {
            animation: iconHover 0.4s ease-in-out forwards;
        }
    </style>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="bg-white h-screen overflow-hidden font-sans relative text-gray-900 flex flex-col">

    <div class="fixed inset-0 z-0 overflow-hidden bg-white">
        <img src="{{ asset('dist/img/logopt.webp') }}"
            class="absolute top-1/2 left-1/2 w-[85%] max-w-[1200px] h-auto opacity-8 blur-md"
            style="transform: translate(-50%, -50%);" alt="Background Logo">

        <div class="absolute inset-0 bg-white/10"></div>
    </div>


    <div class="relative z-10 flex flex-col h-full w-full">
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between font-[Poppins]">

            <!-- LEFT -->
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 flex items-center justify-center p-1 bg-white rounded-xl">
                    <img src="{{ asset('dist/img/logo1.png') }}" class="w-full h-full object-contain" alt="Logo">
                </div>

                <div class="font-semibold text-xl md:text-2xl tracking-wide">
                    PT. LEUWIJAYA UTAMA TEXTILE
                </div>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 flex items-center justify-center p-1 bg-white rounded-xl">
                    <img src="{{ asset('dist/img/unnamed.png') }}" class="w-full h-full object-contain"
                        alt="Logo">
                </div>

                <div class="font-semibold text-xl md:text-2xl">
                    <span class="text-[#f53003]">CORPORATE UNIVERSITY</span>
                </div>
            </div>

        </header>
        <main class="flex-1 flex items-center">
            <div class="w-full max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">

                <div class="space-y-8 opacity-0 animate-fade-right">

                    <!-- Badge -->
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 border border-red-100 rounded text-[#f53003] text-xs font-bold uppercase tracking-[0.4em]">
                        Center of Excellence
                    </div>

                    <!-- Heading -->
                    <h1
                        class="text-6xl lg:text-7xl xl:text-8xl font-black leading-[0.9] tracking-tight uppercase text-gray-900">
                        GROWING <br>
                        <span class="text-[#f53003]">BEYOND</span>
                    </h1>

                    <!-- Paragraph -->
                    <p
                        class="text-lg lg:text-xl max-w-lg leading-relaxed text-gray-600 border-l-4 border-[#f53003] pl-6 font-medium">
                        Bersama kita bertransformasi dan mengembangkan kompetensi secara berkelanjutan dengan semangat
                        inovasi di PT Leuwijaya Utama Textile.
                    </p>

                </div>

                <div class="flex flex-col gap-6 pr-4">

                    <!-- TRAINING -->
                    <a href="/login"
                        class="opacity-0 animate-fade-up delay-1 group relative flex items-center p-8 bg-white/80 backdrop-blur-md 
        border border-black rounded-3xl 
        hover:border-[#f53003] hover:shadow-2xl transition-all duration-500 
        shadow-xl shadow-gray-200/50 hover:scale-105">

                        <div
                            class="flex-shrink-0 w-16 h-16 bg-red-600 text-white group-hover:bg-[#f53003] 
            rounded-2xl flex items-center justify-center transition-all duration-500 
            shadow-md group-hover:scale-105">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <div class="ml-6">
                            <h3 class="text-3xl font-black tracking-tight uppercase text-gray-900">
                                TRAINING
                            </h3>
                            <p class="text-gray-500 text-sm uppercase tracking-[0.25em] font-semibold mt-2">
                                LMS & Knowledge Base
                            </p>
                        </div>
                    </a>

                    <!-- ASSESSMENT -->
                    <a href="/training-center"
                        class="opacity-0 animate-fade-up delay-2 group relative flex items-center p-8 bg-white/80 backdrop-blur-md 
        border border-black rounded-3xl 
        hover:border-[#f53003] hover:shadow-2xl transition-all duration-500 
        shadow-xl shadow-gray-200/50 hover:scale-105">

                        <div
                            class="flex-shrink-0 w-16 h-16 bg-red-600 text-white group-hover:bg-[#f53003] 
            rounded-2xl flex items-center justify-center transition-all duration-500 
            shadow-md group-hover:scale-105">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <div class="ml-6">
                            <h3 class="text-3xl font-black tracking-tight uppercase text-gray-900">
                                ASSESSMENT
                            </h3>
                            <p class="text-gray-500 text-sm uppercase tracking-[0.25em] font-semibold mt-2">
                                Skill Testing & Feedback
                            </p>
                        </div>
                    </a>

                </div>
            </div>
        </main>

        <footer
            class="opacity-0 animate-fade-up delay-3 w-full max-w-7xl mx-auto px-6 py-6 border-t border-gray-100 flex justify-between items-center shrink-0">
            <div class="text-black-400 text-[9px] font-bold uppercase tracking-[0.3em]">
                &copy; {{ date('Y') }} PT. LEUWIJAYA UTAMA TEXTILE — INTERNAL SYSTEMS
            </div>
            <div class="flex gap-6 text-black-400 text-[9px] font-bold uppercase tracking-widest">
                <a href="#" class="hover:text-[#f53003] transition-colors">Documentation</a>
                <a href="#" class="hover:text-[#f53003] transition-colors border-l border-gray-200 pl-6">Support
                    Center</a>
            </div>
        </footer>
    </div>
</body>

</html>