<!DOCTYPE html>
<html lang="en" dir="ltr" class="h-full">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ config('app.name', 'Portfolio') }}</title>

        <script>
            (() => {
                const saved = localStorage.getItem('theme');
                const prefersDark = window.matchMedia?.('(prefers-color-scheme: dark)')?.matches;
                const theme = saved ?? (prefersDark ? 'dark' : 'light');
                document.documentElement.classList.toggle('dark', theme === 'dark');
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-transparent text-stone-900 dark:text-stone-50">
        <div
            aria-hidden="true"
            class="pointer-events-none fixed inset-0 -z-10 bg-[radial-gradient(1200px_circle_at_20%_10%,rgba(245,230,200,0.85),transparent_45%),radial-gradient(900px_circle_at_80%_20%,rgba(230,210,170,0.85),transparent_50%),linear-gradient(to_bottom,theme(colors.amber.50),theme(colors.stone.100),theme(colors.amber.100))] dark:bg-[radial-gradient(1200px_circle_at_20%_10%,rgba(217,184,125,0.18),transparent_45%),radial-gradient(900px_circle_at_80%_20%,rgba(240,214,160,0.10),transparent_55%),linear-gradient(to_bottom,theme(colors.stone.950),theme(colors.stone.900),theme(colors.amber.950))]"
        ></div>
        <header class="sticky top-0 z-50">
            <div class="mx-auto max-w-6xl px-4 py-4">
                <div class="glass flex items-center justify-between gap-3 rounded-2xl px-4 py-3">
                    <a href="{{ route('portfolio.index') }}" class="flex items-center gap-2 font-semibold tracking-tight">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/30 text-xl dark:bg-white/10">A</span>
                        <span>{{ config('app.name', 'Portfolio') }}</span>
                    </a>

                    <nav class="hidden items-center gap-2 md:flex">
                        <a class="nav-link" href="#home">Home</a>
                        <a class="nav-link" href="#about">About</a>
                        <a class="nav-link" href="#projects">Projects</a>
                        <a class="nav-link" href="#contact">Contact</a>
                    </nav>

                    <div class="flex items-center gap-2">
                        <button type="button" data-theme-toggle class="glass-button">
                            <span class="hidden dark:inline">Light</span>
                            <span class="dark:hidden">Dark</span>
                        </button>
                        <a href="#contact" class="primary-button">Contact</a>
                    </div>
                </div>
            </div>
        </header>

        <main>
            @if (session('status'))
                <div class="mx-auto max-w-6xl px-4">
                    <div class="glass mb-6 rounded-2xl px-4 py-3 text-sm">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="mx-auto max-w-6xl px-4 pb-10 pt-14">
            <div class="glass rounded-2xl px-6 py-8 text-center text-sm text-stone-700 dark:text-stone-300">
                <p>© {{ now()->year }} {{ config('app.name', 'Portfolio') }}. All rights reserved.</p>
                <p class="mt-2">
                    <a class="underline decoration-stone-400/60 underline-offset-4 hover:decoration-stone-600 dark:decoration-stone-500/60 dark:hover:decoration-stone-300" href="{{ route('admin.login') }}">Dashboard</a>
                </p>
            </div>
        </footer>
    </body>
</html>
