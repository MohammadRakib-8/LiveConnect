<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>LiveConnect - Real-time Chat</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Scripts & Styles (Tailwind via Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    
    <!-- Body with a subtle background pattern and centering -->
    <body class="bg-slate-50 dark:bg-slate-950 font-sans antialiased">
        
        <!-- Main Container -->
        <div class="relative flex min-h-screen flex-col items-center justify-center p-6 selection:bg-green-200 dark:selection:bg-green-800">
            
            <!-- Background Decorative Elements (Optional visual flair) -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-green-100 dark:bg-green-900/20 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-100 dark:bg-blue-900/20 rounded-full blur-3xl opacity-50"></div>
            </div>

            <!-- Content Wrapper -->
            <div class="relative w-full max-w-4xl mx-auto">
                
                <!-- Navigation -->
                <header class="flex items-center justify-between mb-16">
                    <!-- Logo -->
                    <div class="flex items-center gap-2">
                        <!-- Online Indicator Dot -->
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                        <span class="text-xl font-bold text-slate-800 dark:text-white">
                            LiveConnect
                        </span>
                    </div>

                    <!-- Auth Buttons -->
                    <nav class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition-colors">
                                Dashboard
                            </a>
                            <!-- Or link directly to chat if you have a route -->
                            <a href="{{ route('chat.index') ?? url('/chat') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-green-600 rounded-full hover:bg-green-700 transition-colors shadow-md">
                                Open Chat
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition-colors">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-green-600 rounded-full hover:bg-green-700 transition-colors shadow-md">
                                    Get Started
                                </a>
                            @endif
                        @endauth
                    </nav>
                </header>

                <!-- Hero Section -->
                <main class="text-center mb-16">
                    <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight mb-6">
                        Welcome to <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-emerald-400">LiveConnect</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto mb-10">
                        Connect instantly with friends and colleagues. Fast, secure, and real-time messaging designed for the modern web.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        @auth
                            <a href="{{ route('chat.index') ?? url('/chat') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3 text-base font-semibold text-white bg-green-600 rounded-full hover:bg-green-700 transition-all transform hover:-translate-y-0.5 shadow-lg hover:shadow-green-500/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                Start Chatting
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3 text-base font-semibold text-white bg-green-600 rounded-full hover:bg-green-700 transition-all transform hover:-translate-y-0.5 shadow-lg hover:shadow-green-500/30">
                                Create Account
                            </a>
                            <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 text-base font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow">
                                I already have an account
                            </a>
                        @endauth
                    </div>
                </main>

                <!-- Feature Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Feature 1: Real-Time -->
                    <div class="group p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-green-200 dark:hover:border-green-800 transition-all">
                        <div class="w-12 h-12 flex items-center justify-center bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-xl mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-1">Lightning Fast</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">Powered by WebSockets for instant message delivery without refreshing.</p>
                    </div>

                    <!-- Feature 2: Secure -->
                    <div class="group p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-green-200 dark:hover:border-green-800 transition-all">
                        <div class="w-12 h-12 flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-1">Secure & Private</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">Private conversations that only you and your friends can see.</p>
                    </div>

                    <!-- Feature 3: History -->
                    <div class="group p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-green-200 dark:hover:border-green-800 transition-all">
                        <div class="w-12 h-12 flex items-center justify-center bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-1">Chat History</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">Your messages are saved securely so you never lose a conversation.</p>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <footer class="relative mt-16 text-center text-sm text-slate-400">
                &copy; {{ date('Y') }} LiveConnect.
            </footer>
        </div>
    </body>
</html>