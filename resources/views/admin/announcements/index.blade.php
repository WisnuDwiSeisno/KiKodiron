@extends('layouts.admin')

@section('title', 'Promo')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#9a8875]">Site announcements</p>
            <h1 class="mt-2 text-3xl text-[#40291f]">Pengumuman &amp; promo</h1>
            <p class="mt-2 text-sm text-[#82766a]">Banner singkat di bagian atas website untuk promo atau kabar penting.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="admin-btn w-fit">＋ Buat pengumuman</a>
    </div>

    <p class="mt-7 border border-[#e8dcc7] bg-[#f7f0e2] px-4 py-3 text-xs leading-5 text-[#76563b]">
        Website hanya menampilkan <strong>satu</strong> pengumuman: yang aktif, sedang dalam periode tayang, dan paling baru
        dibuat.
    </p>

    <div class="mt-5 space-y-3">
        @forelse ($announcements as $announcement)
            @php
                $badge = match ($announcement->state) {
                    'running' => ['Sedang tayang', 'bg-[#e6eee2] text-[#53634d]'],
                    'scheduled' => ['Terjadwal', 'bg-[#e7edf2] text-[#526b7b]'],
                    'expired' => ['Berakhir', 'bg-[#f5ebdc] text-[#8a6a35]'],
                    default => ['Nonaktif', 'bg-[#eee8df] text-[#766b60]'],
                };
            @endphp

            <div class="admin-panel flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-sans text-sm font-bold text-[#3f3329]">{{ $announcement->title }}</h2>
                        <span
                            class="px-2 py-1 text-[9px] font-bold uppercase tracking-wider {{ $badge[1] }}">{{ $badge[0] }}</span>

                        @if ($announcement->id === $liveId)
                            <span class="bg-[#40291f] px-2 py-1 text-[9px] font-bold uppercase tracking-wider text-white">Tampil di
                                beranda</span>
                        @endif
                    </div>

                    <p class="mt-1.5 text-xs leading-5 text-[#82766a]">
                        {{ \Illuminate\Support\Str::limit($announcement->message, 140) }}</p>

                    <p class="mt-2 text-[10px] text-[#9a8c7e]">
                        @if ($announcement->start_at || $announcement->end_at)
                            {{ $announcement->start_at?->translatedFormat('d M Y, H:i') ?? 'Sekarang' }}
                            →
                            {{ $announcement->end_at?->translatedFormat('d M Y, H:i') ?? 'Tanpa batas' }}
                        @else
                            Tanpa batas waktu
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-1 text-xs">
                    <form method="POST" action="{{ route('admin.announcements.toggle', $announcement) }}">
                        @csrf @method('PATCH')
                        <button class="px-2 py-2 font-semibold text-[#766b60] hover:bg-[#f5f2ec]">
                            {{ $announcement->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>

                    <a href="{{ route('admin.announcements.edit', $announcement) }}"
                        class="px-3 py-2 font-bold text-[#76563b] hover:bg-[#f5f2ec]">Edit</a>

                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                        onsubmit="return confirm('Hapus pengumuman ini? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf @method('DELETE')
                        <button class="px-2 py-2 font-semibold text-[#a34d40] hover:bg-[#fbefec]">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="admin-panel p-12 text-center text-sm text-[#938577]">
                Belum ada pengumuman. Buat yang pertama untuk menampilkan promo di website.
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $announcements->links() }}</div>
@endsection