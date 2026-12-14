@extends('layouts.admin')
@section('title', 'Ringkasan')
@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#9a8875]">Your coffee corner</p>
            <h1 class="mt-2 text-3xl text-[#40291f] sm:text-4xl">Selamat datang, {{ auth()->user()->name }}.</h1>
            <p class="mt-2 text-sm text-[#82766a]">Kelola cerita dan menu kedai dari satu tempat.</p>
        </div><a href="{{ route('home') }}" target="_blank" class="admin-btn w-fit">Buka website ↗</a>
    </div>
    <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-4"><a href="{{ route('admin.products.index') }}"
            class="admin-panel group p-6 transition hover:border-[#b8a48e]">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#84796d]">Total
                    menu</span><span class="text-xl text-[#806044]">↗</span></div>
            <p class="mt-5 font-editorial text-4xl text-[#40291f]">{{ \App\Models\Product::count() }}</p>
            <p class="mt-2 text-xs text-[#9a8c7e]">Item dalam katalog</p>
        </a><a href="{{ route('admin.blogs.index') }}" class="admin-panel group p-6 transition hover:border-[#b8a48e]">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-[#84796d]">Total
                    artikel</span><span class="text-xl text-[#806044]">↗</span></div>
            <p class="mt-5 font-editorial text-4xl text-[#40291f]">{{ \App\Models\Blog::count() }}</p>
            <p class="mt-2 text-xs text-[#9a8c7e]">Cerita yang tersimpan</p>
        </a><a href="{{ route('admin.categories.index') }}" class="admin-panel group p-6 transition hover:border-[#b8a48e]">
            <div class="flex items-center justify-between"><span
                    class="text-xs font-semibold text-[#84796d]">Kategori</span><span
                    class="text-xl text-[#806044]">↗</span></div>
            <p class="mt-5 font-editorial text-4xl text-[#40291f]">{{ \App\Models\Category::count() }}</p>
            <p class="mt-2 text-xs text-[#9a8c7e]">Atur pengelompokan menu</p>
        </a><a href="{{ route('admin.announcements.index') }}" class="admin-panel group p-6 transition hover:border-[#b8a48e]">
            <div class="flex items-center justify-between"><span
                    class="text-xs font-semibold text-[#84796d]">Promo</span><span
                    class="text-xl text-[#806044]">↗</span></div>
            <p class="mt-5 font-editorial text-4xl text-[#40291f]">{{ \App\Models\Announcement::current()->count() }}</p>
            <p class="mt-2 text-xs text-[#9a8c7e]">Sedang Tayang</p>
        </a>
    </div>
    <div class="mt-8 grid gap-4 md:grid-cols-2">
        <div class="admin-panel p-6">
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#9a8875]">Quick action</p>
            <h2 class="mt-2 text-2xl text-[#40291f]">Perbarui etalase.</h2>
            <p class="mt-2 text-sm leading-6 text-[#82766a]">Tambahkan produk baru atau tandai menu favorit agar pengunjung
                lebih mudah menemukannya.</p><a href="{{ route('admin.products.create') }}"
                class="mt-5 inline-flex text-xs font-bold text-[#76563b] underline underline-offset-4">Tambah menu ↗</a>
        </div>
        <div class="admin-panel p-6">
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#9a8875]">Keep in touch</p>
            <h2 class="mt-2 text-2xl text-[#40291f]">Bagikan cerita.</h2>
            <p class="mt-2 text-sm leading-6 text-[#82766a]">Tulis artikel tentang kopi, proses racik, atau kabar terbaru
                dari kedai.</p><a href="{{ route('admin.blogs.create') }}"
                class="mt-5 inline-flex text-xs font-bold text-[#76563b] underline underline-offset-4">Tulis artikel ↗</a>
        </div>
</div>@endsection