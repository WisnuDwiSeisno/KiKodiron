@extends('layouts.public')

@section('title', $blog->title . ' - ' . (\App\Models\ShopSetting::value('name') ?? 'KiKodiron'))

@push('meta')
    <meta name="description" content="{{ $blog->excerpt }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $blog->title }}">
    <meta property="og:description" content="{{ $blog->excerpt }}">
    @if ($blog->thumbnail_url)
        <meta property="og:image" content="{{ url($blog->thumbnail_url) }}">
    @endif
@endpush

@section('content')
    @isset($preview)
        <div class="bg-amber-100 px-6 py-2 text-center text-sm text-amber-900">
            Mode pratinjau: artikel ini belum tentu tampil untuk pengunjung.
        </div>
    @endisset

    <article class="mx-auto max-w-3xl px-6 py-12">
        <a href="{{ route('blog.index') }}" class="text-sm text-stone-500 hover:text-amber-800">← Semua artikel</a>

        <h1 class="mt-4 text-4xl font-semibold leading-tight tracking-tight">{{ $blog->title }}</h1>

        <p class="mt-3 text-sm text-stone-500">
            {{ ($blog->published_at ?? $blog->created_at)->translatedFormat('d F Y') }}
            · {{ $blog->reading_time }} menit baca
        </p>

        @if ($blog->thumbnail_url)
            <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}"
                class="mt-8 aspect-video w-full rounded-3xl object-cover shadow-md">
        @endif

        {{-- Isi sudah disanitasi saat disimpan, jadi aman ditampilkan sebagai HTML --}}
        <div
            class="prose prose-stone mt-10 max-w-none prose-h1:text-2xl prose-h1:font-semibold prose-a:text-amber-800 prose-blockquote:border-amber-700">
            {!! $blog->content !!}
        </div>
    </article>

    @if ($related->count())
        <section class="border-t border-stone-200 bg-white/60">
            <div class="mx-auto max-w-5xl px-6 py-12">
                <h2 class="text-xl font-semibold">Artikel lainnya</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-3">
                    @foreach ($related as $item)
                        @include('blog._card', ['blog' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection