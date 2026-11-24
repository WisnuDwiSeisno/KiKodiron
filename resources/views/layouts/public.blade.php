<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KiKodiron')</title>
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-amber-50/40 text-stone-800 antialiased">

    <header class="border-b border-stone-200 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
            <a href="/" class="flex items-center gap-2 font-semibold">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-900 text-base">☕</span>
                {{ \App\Models\ShopSetting::value('name') ?? 'KiKodiron' }}
            </a>
            <nav class="flex gap-6 text-sm font-medium text-stone-600">
                <a href="/menu" class="hover:text-amber-800">Menu</a>
                <a href="{{ route('blog.index') }}" class="hover:text-amber-800">Blog</a>
            </nav>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="border-t border-stone-200 py-8 text-center text-sm text-stone-400">
        © {{ date('Y') }} {{ \App\Models\ShopSetting::value('name') ?? 'KiKodiron' }}
    </footer>
</body>

</html>