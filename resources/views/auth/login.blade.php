<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - {{ \App\Models\ShopSetting::value('name') ?? 'KiKodiron' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-stone-200 flex items-center justify-center p-4 text-stone-800">

    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <div
                class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-900 text-2xl shadow-lg">
                ☕</div>
            <h1 class="text-2xl font-semibold tracking-tight">
                {{ \App\Models\ShopSetting::value('name') ?? 'KiKodiron' }}
            </h1>
            <p class="mt-1 text-sm text-stone-500">Masuk untuk mengelola website</p>
        </div>

        <div class="rounded-3xl bg-white/80 p-8 shadow-xl ring-1 ring-stone-200 backdrop-blur">

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-stone-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        autocomplete="email"
                        class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-amber-700 focus:ring-4 focus:ring-amber-700/10 @error('email') border-red-400 @enderror"
                        placeholder="admin@kikodiron.test">
                    @error('email')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-stone-700">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 pr-16 text-sm outline-none transition focus:border-amber-700 focus:ring-4 focus:ring-amber-700/10"
                            placeholder="••••••••">
                        <button type="button" id="togglePassword"
                            class="absolute inset-y-0 right-3 my-auto h-fit text-xs font-medium text-stone-500 hover:text-amber-800">
                            Tampilkan
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
                    Ingat saya
                </label>

                <button type="submit"
                    class="w-full rounded-xl bg-amber-900 px-4 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-amber-800 focus:outline-none focus:ring-4 focus:ring-amber-700/30">
                    Masuk
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm">
            <a href="/" class="text-stone-500 hover:text-amber-800">← Kembali ke website</a>
        </p>
    </div>

    <script>
        const pw = document.getElementById('password');
        const btn = document.getElementById('togglePassword');
        btn.addEventListener('click', () => {
            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
        });
    </script>
</body>

</html>