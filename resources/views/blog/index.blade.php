@extends('layouts.public')

@section('title', 'Blog - ' . (\App\Models\ShopSetting::value('name') ?? 'KiKodiron'))

@section('content')
    <section class="mx-auto max-w-5xl px-6 pb-8 pt-14 text-center">
        <p class="text-sm font-medium uppercase tracking-widest text-amber-800">Blog</p>
        <h1 class="mt-2 text-4xl font-semibold tracking-tight">Cerita dari balik secangkir kopi</h1>
        <p class="mx-auto mt-3 max-w-xl text-stone-500">
            Tips menyeduh, mengenal biji kopi, dan cerita seputar kedai kami.
        </p>
    </section>

    <div class="mx-auto max-w-5xl px-6 pb-20">

        @if ($featured && $blogs->currentPage() === 1)
            <a href="{{ route('blog.show', $featured->slug) }}"
                class="group mb-10 grid overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:shadow-lg md:grid-cols-2">
                @include('blog._cover', ['blog' => $featured, 'class' => 'h-64 w-full md:h-full'])

                <div class="flex flex-col justify-center p-8">
                    <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Artikel terbaru</span>
                    <h2 class="mt-2 text-2xl font-semibold leading-snug group-hover:text-amber-900">{{ $featured->title }}</h2>
                    <p class="mt-3 text-stone-600">{{ $featured->excerpt }}</p>
                    <p class="mt-5 text-sm text-stone-400">
                        {{ $featured->published_at->translatedFormat('d F Y') }} · {{ $featured->reading_time }} menit baca
                    </p>
                </div>
            </a>
        @endif

        @if ($blogs->count())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($blogs as $blog)
                    @include('blog._card', ['blog' => $blog])
                @endforeach
            </div>

            <div class="mt-10">{{ $blogs->links() }}</div>
        @elseif (!$featured)
            <p class="py-16 text-center text-stone-500">Belum ada artikel. Nantikan tulisan kami segera ☕</p>
        @endif
    </div>
@endsection