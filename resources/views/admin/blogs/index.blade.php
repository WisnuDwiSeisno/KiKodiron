@extends('layouts.admin')

@section('title', 'Blog')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Blog</h1>
            <p class="text-sm text-stone-500">Kelola artikel tentang kopi.</p>
        </div>
        <a href="{{ route('admin.blogs.create') }}"
            class="rounded-xl bg-amber-900 px-4 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-amber-800">
            + Tulis artikel
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
        @forelse ($blogs as $blog)
            @php
                $badge = match ($blog->state) {
                    'published' => ['Terbit', 'bg-emerald-100 text-emerald-800'],
                    'scheduled' => ['Terjadwal', 'bg-sky-100 text-sky-800'],
                    default => ['Draft', 'bg-stone-200 text-stone-700'],
                };
            @endphp

            <div class="flex items-center gap-4 border-b border-stone-100 p-4 last:border-0">
                @include('blog._cover', ['blog' => $blog, 'class' => 'h-16 w-24 shrink-0 rounded-lg text-xl'])

                <div class="min-w-0 flex-1">
                    <p class="truncate font-medium">{{ $blog->title }}</p>
                    <p class="mt-1 flex items-center gap-2 text-xs text-stone-500">
                        <span class="rounded-full px-2 py-0.5 font-medium {{ $badge[1] }}">{{ $badge[0] }}</span>
                        {{ ($blog->published_at ?? $blog->created_at)->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-1 text-sm">
                    <a href="{{ route('admin.blogs.preview', $blog) }}" target="_blank"
                        class="rounded-lg px-3 py-1.5 text-stone-600 hover:bg-stone-100">Pratinjau</a>
                    <a href="{{ route('admin.blogs.edit', $blog) }}"
                        class="rounded-lg px-3 py-1.5 text-amber-800 hover:bg-amber-50">Edit</a>

                    <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}"
                        onsubmit="return confirm('Hapus artikel ini? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg px-3 py-1.5 text-red-600 hover:bg-red-50">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-10 text-center text-stone-500">
                Belum ada artikel. Klik "Tulis artikel" untuk memulai.
            </p>
        @endforelse
    </div>

    <div class="mt-6">{{ $blogs->links() }}</div>
@endsection

