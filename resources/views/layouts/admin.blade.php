<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="min-h-screen bg-stone-100 text-stone-800">

    <header class="border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-900 text-lg">☕</span>
                    <span class="font-semibold">Admin Panel</span>
                </a>

                <nav class="flex gap-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                        class="rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-amber-100 text-amber-900' : 'text-stone-600 hover:bg-stone-100' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.blogs.index') }}"
                        class="rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.blogs.*') ? 'bg-amber-100 text-amber-900' : 'text-stone-600 hover:bg-stone-100' }}">
                        Blog
                    </a>
                </nav>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-100">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">
        @if (session('success'))
            <div class="mb-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>