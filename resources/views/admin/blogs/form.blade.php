@extends('layouts.admin')

@section('title', $blog->exists ? 'Edit artikel' : 'Tulis artikel')

@push('head')
    @vite('resources/js/admin.js')
    <style>
        .trix-button-group--file-tools {
            display: none;
        }
    </style>
@endpush

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">{{ $blog->exists ? 'Edit artikel' : 'Tulis artikel' }}</h1>
        <a href="{{ route('admin.blogs.index') }}" class="text-sm text-stone-500 hover:text-amber-800">← Kembali</a>
    </div>

    <form method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3"
        action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}">
        @csrf
        @if ($blog->exists) @method('PUT') @endif

        {{-- Kolom kiri: judul + isi --}}
        <div class="space-y-5 lg:col-span-2">
            <div>
                <label for="title" class="mb-1.5 block text-sm font-medium text-stone-700">Judul</label>
                <input id="title" name="title" type="text" value="{{ old('title', $blog->title) }}" required
                    class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-lg outline-none transition focus:border-amber-700 focus:ring-4 focus:ring-amber-700/10"
                    placeholder="Contoh: Arabika vs Robusta, apa bedanya?">
                @error('title')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-stone-700">Isi artikel</label>
                <input id="content" type="hidden" name="content" value="{{ old('content', $blog->content) }}">
                <trix-editor input="content"
                    class="prose prose-stone min-h-72 max-w-none rounded-xl border border-stone-300 bg-white px-4 py-3"></trix-editor>
                @error('content')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Kolom kanan: status, jadwal, thumbnail --}}
        <aside class="space-y-5">
            <div class="space-y-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-stone-700">Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-amber-700 focus:ring-4 focus:ring-amber-700/10">
                        <option value="draft" @selected(old('status', $blog->status) === 'draft')>Draft (belum tayang)
                        </option>
                        <option value="published" @selected(old('status', $blog->status) === 'published')>Terbit</option>
                    </select>
                </div>

                <div>
                    <label for="published_at" class="mb-1.5 block text-sm font-medium text-stone-700">Jadwal tayang</label>
                    <input id="published_at" name="published_at" type="datetime-local"
                        value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-amber-700 focus:ring-4 focus:ring-amber-700/10">
                    <p class="mt-1.5 text-xs text-stone-400">Kosongkan untuk tayang sekarang. Hanya berlaku jika status
                        "Terbit".</p>
                    @error('published_at')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <label class="mb-2 block text-sm font-medium text-stone-700">Thumbnail</label>

                <img id="thumbPreview" src="{{ $blog->thumbnail_url }}" alt=""
                    class="mb-3 h-36 w-full rounded-xl object-cover {{ $blog->thumbnail_url ? '' : 'hidden' }}">

                <input id="thumbInput" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp"
                    class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-amber-900 hover:file:bg-amber-200">
                <p class="mt-1.5 text-xs text-stone-400">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @error('thumbnail')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror

                @if ($blog->thumbnail)
                    <label class="mt-3 flex items-center gap-2 text-sm text-stone-600">
                        <input type="checkbox" name="remove_thumbnail" value="1"
                            class="h-4 w-4 rounded border-stone-300 text-red-600">
                        Hapus thumbnail saat ini
                    </label>
                @endif
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 rounded-xl bg-amber-900 px-4 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-amber-800">
                    Simpan
                </button>
                @if ($blog->exists)
                    <a href="{{ route('admin.blogs.preview', $blog) }}" target="_blank"
                        class="rounded-xl border border-stone-300 px-4 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-100">
                        Pratinjau
                    </a>
                @endif
            </div>
        </aside>
    </form>

    <script>
        document.getElementById('thumbInput').addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const img = document.getElementById('thumbPreview');
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
        });
    </script>
@endsection