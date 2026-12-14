@extends('layouts.admin')

@section('title', $announcement->exists ? 'Edit pengumuman' : 'Buat pengumuman')

@section('content')
    <div class="mb-7 flex items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#9a8875]">Site announcements</p>
            <h1 class="mt-2 text-3xl text-[#40291f]">
                {{ $announcement->exists ? 'Edit pengumuman' : 'Buat pengumuman baru' }}</h1>
        </div>
        <a href="{{ route('admin.announcements.index') }}" class="text-xs font-semibold text-[#806044]">← Kembali</a>
    </div>

    {{-- Pratinjau: sama persis dengan banner di bagian atas website --}}
    <div class="admin-panel mb-5 p-5">
        <p class="mb-3 text-xs font-bold text-[#5f5348]">Pratinjau banner di website</p>
        <div class="bg-[#40291f] px-4 py-2 text-center text-xs tracking-wide text-[#f6f2e9]">
            <strong id="pvTitle">Judul pengumuman</strong>
            <span class="mx-2 opacity-50">/</span>
            <span id="pvMessage">Isi pengumuman akan tampil di sini</span>
        </div>
    </div>

    <form method="POST" class="grid gap-5 lg:grid-cols-3"
        action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
        @csrf
        @if ($announcement->exists) @method('PUT') @endif

        {{-- Kiri: isi pengumuman --}}
        <div class="admin-panel space-y-5 p-5 sm:p-7 lg:col-span-2">
            <div>
                <label for="title" class="mb-2 block text-xs font-bold text-[#5f5348]">Judul</label>
                <input id="title" name="title" type="text" maxlength="200" required
                    value="{{ old('title', $announcement->title) }}" class="admin-field text-base"
                    placeholder="Contoh: Promo pekan ini">
                @error('title')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="message" class="mb-2 block text-xs font-bold text-[#5f5348]">Isi pengumuman</label>
                <textarea id="message" name="message" rows="4" maxlength="300" required class="admin-field"
                    placeholder="Contoh: Diskon 10% untuk semua menu kopi.">{{ old('message', $announcement->message) }}</textarea>
                <p class="mt-2 text-[10px] text-[#9a8c7e]"><span id="msgCount">0</span>/300 karakter</p>
                @error('message')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Kanan: jadwal + status --}}
        <aside class="space-y-5">
            <div class="admin-panel space-y-4 p-5">
                <div>
                    <label for="start_at" class="mb-2 block text-xs font-bold text-[#5f5348]">Mulai tayang</label>
                    <input id="start_at" name="start_at" type="datetime-local"
                        value="{{ old('start_at', $announcement->start_at?->format('Y-m-d\TH:i')) }}" class="admin-field">
                    <p class="mt-2 text-[10px] leading-5 text-[#9a8c7e]">Kosongkan untuk langsung tayang.</p>
                    @error('start_at')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="end_at" class="mb-2 block text-xs font-bold text-[#5f5348]">Berakhir</label>
                    <input id="end_at" name="end_at" type="datetime-local"
                        value="{{ old('end_at', $announcement->end_at?->format('Y-m-d\TH:i')) }}" class="admin-field">
                    <p class="mt-2 text-[10px] leading-5 text-[#9a8c7e]">Kosongkan jika tanpa batas waktu.</p>
                    @error('end_at')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="admin-panel p-5">
                <label class="flex items-center gap-3 text-xs text-[#5f5348]">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="accent-[#40291f]" @checked(old('is_active', $announcement->is_active))>
                    Aktif (tayang sesuai jadwal)
                </label>
            </div>

            <button type="submit" class="admin-btn w-full">Simpan pengumuman</button>
        </aside>
    </form>

    <script>
        const title = document.getElementById('title');
        const message = document.getElementById('message');
        const pvTitle = document.getElementById('pvTitle');
        const pvMessage = document.getElementById('pvMessage');
        const count = document.getElementById('msgCount');

        function refresh() {
            pvTitle.textContent = title.value.trim() || 'Judul pengumuman';
            pvMessage.textContent = message.value.trim() || 'Isi pengumuman akan tampil di sini';
            count.textContent = message.value.length;
        }

        title.addEventListener('input', refresh);
        message.addEventListener('input', refresh);
        refresh();
    </script>
@endsection