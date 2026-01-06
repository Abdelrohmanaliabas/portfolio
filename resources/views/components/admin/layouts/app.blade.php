<!DOCTYPE html>
<html lang="en" dir="ltr" class="h-full">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Admin - {{ config('app.name', 'Portfolio') }}</title>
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
    <body class="min-h-full bg-stone-50 text-stone-900 dark:bg-stone-950 dark:text-stone-50">
        <header class="border-b border-stone-200/70 dark:border-white/10">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
                <div class="flex items-center gap-3">
                    <a class="font-semibold" href="{{ route('admin.projects.index') }}">Dashboard</a>
                    <a class="text-sm text-stone-600 hover:underline dark:text-stone-300" href="{{ route('portfolio.index') }}">Website</a>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" data-theme-toggle class="glass-button">Toggle</button>
                    @auth
                        <form method="post" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="glass-button" type="submit">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8">
            @if (session('status'))
                <div class="glass mb-6 rounded-2xl px-4 py-3 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
