{{-- Guest layout for auth pages --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Sign in to your account')">

    <title>@yield('title', 'Welcome') — {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <script>
        (() => {
            const storedTheme = localStorage.getItem('theme');
            const theme = storedTheme === 'light' || storedTheme === 'dark'
                ? storedTheme
                : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

            document.documentElement.classList.toggle('dark', theme === 'dark');
            document.documentElement.dataset.theme = theme;
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-950 font-sans antialiased">

    {{-- Animated background --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-violet-600/20 blur-[128px] animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-fuchsia-600/20 blur-[128px] animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-indigo-600/10 blur-[100px] animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="fixed right-4 top-4 z-50 sm:right-6 sm:top-6">
        @include('components.theme-toggle')
    </div>

    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="mb-8 flex items-center gap-3 group">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 shadow-xl shadow-violet-500/30 transition-all group-hover:shadow-violet-500/50 group-hover:scale-105">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </div>
            <span class="text-2xl font-bold bg-gradient-to-r from-violet-400 to-fuchsia-400 bg-clip-text text-transparent">AuthApp</span>
        </a>

        {{-- Card --}}
        <div class="w-full max-w-md">
            <div class="rounded-2xl border border-white/10 bg-gray-900/70 p-8 shadow-2xl shadow-black/20 backdrop-blur-xl">
                @yield('content')
            </div>

            {{-- Footer links --}}
            @hasSection('footer')
                <div class="mt-6 text-center">
                    @yield('footer')
                </div>
            @endif
        </div>
    </div>

</body>
</html>
