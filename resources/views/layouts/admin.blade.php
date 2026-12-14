<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f2e9">
    <title>@yield('title', 'Admin') · {{ \App\Models\ShopSetting::value('name') ?? 'KiKodiron' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">@vite(['resources/css/app.css', 'resources/js/app.js'])@stack('head')
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f2ec;
            color: #302a25
        }

        h1,
        h2,
        h3 {
            font-family: 'Playfair Display', serif
        }

        .admin-field {
            width: 100%;
            border: 1px solid #ded6cb;
            background: #fff;
            padding: .7rem .85rem;
            font-size: .85rem;
            outline: none
        }

        .admin-field:focus {
            border-color: #806044;
            box-shadow: 0 0 0 3px #80604418
        }

        .admin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #40291f;
            color: white;
            padding: .7rem 1rem;
            font-size: .78rem;
            font-weight: 700
        }

        .admin-btn:hover {
            background: #2b1d17
        }

        .admin-panel {
            background: white;
            border: 1px solid #e9e2d8
        }
    </style>
</head>

<body class="min-h-screen">
    <header class="sticky top-0 z-30 border-b border-[#e8e0d5] bg-white/95 backdrop-blur">
        <div class="mx-auto flex min-h-[72px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8"><a
                href="{{ route('admin.dashboard') }}" class="flex items-center gap-3"><span
                    class="grid h-10 w-10 place-items-center bg-[#40291f] font-serif text-lg text-white">K.</span><span><strong
                        class="block text-sm">{{ \App\Models\ShopSetting::value('name') ?? 'KiKodiron' }}</strong><small
                        class="text-[9px] uppercase tracking-[.2em] text-[#988675]">Workspace</small></span></a>
            <nav class="hidden items-center gap-1 md:flex"><a href="{{ route('admin.dashboard') }}"
                    class="px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-[#eee7db] text-[#40291f]' : 'text-[#766b60] hover:bg-[#f5f2ec]' }}">Ringkasan</a><a
                    href="{{ route('admin.products.index') }}"
                    class="px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.products.*') ? 'bg-[#eee7db] text-[#40291f]' : 'text-[#766b60] hover:bg-[#f5f2ec]' }}">Menu</a><a
                    href="{{ route('admin.categories.index') }}"
                    class="px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.categories.*') ? 'bg-[#eee7db] text-[#40291f]' : 'text-[#766b60] hover:bg-[#f5f2ec]' }}">Kategori</a><a
                    href="{{ route('admin.blogs.index') }}"
                    class="px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.blogs.*') ? 'bg-[#eee7db] text-[#40291f]' : 'text-[#766b60] hover:bg-[#f5f2ec]' }}">Artikel</a><a
                    href="{{ route('admin.announcements.index') }}"
                    class="px-3 py-2 text-xs font-semibold {{ request()->routeIs('admin.announcements.*') ? 'bg-[#eee7db] text-[#40291f]' : 'text-[#766b60] hover:bg-[#f5f2ec]' }}">
                    Promo
                </a>
            </nav>
            <div class="flex items-center gap-3"><a href="{{ route('home') }}" target="_blank"
                    class="hidden text-xs font-semibold text-[#806044] hover:underline sm:block">Lihat website ↗</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button
                        class="border border-[#ded6cb] px-3 py-2 text-xs font-semibold text-[#62584e] hover:bg-[#f5f2ec]">Keluar</button>
                </form>
            </div>
        </div>
        <nav class="flex gap-1 overflow-x-auto border-t border-[#eee8df] px-4 py-2 md:hidden"><a
                href="{{ route('admin.dashboard') }}" class="shrink-0 px-3 py-2 text-xs font-semibold">Ringkasan</a><a
                href="{{ route('admin.products.index') }}" class="shrink-0 px-3 py-2 text-xs font-semibold">Menu</a><a
                href="{{ route('admin.categories.index') }}"
                class="shrink-0 px-3 py-2 text-xs font-semibold">Kategori</a><a href="{{ route('admin.blogs.index') }}"
                class="shrink-0 px-3 py-2 text-xs font-semibold">Artikel</a></nav>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">@if(session('success'))
        <div class="mb-6 border border-[#cbd8c3] bg-[#edf2e9] px-4 py-3 text-sm text-[#53634d]">{{ session('success') }}
    </div>@endif @if(session('error'))
            <div class="mb-6 border border-[#e8c9c1] bg-[#fbefec] px-4 py-3 text-sm text-[#963f31]">{{ session('error') }}
        </div>@endif @if($errors->any())
            <div class="mb-6 border border-[#e8c9c1] bg-[#fbefec] px-4 py-3 text-sm text-[#963f31]">{{ $errors->first() }}
        </div>@endif @yield('content')
    </main>
    <footer class="border-t border-[#e8e0d5] py-5 text-center text-[10px] tracking-wide text-[#a09282]">
        {{ \App\Models\ShopSetting::value('name') ?? 'KiKodiron' }} · ADMIN WORKSPACE
    </footer>
</body>

</html>