<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);

        // Pengumuman yang saat ini tampil di landing page
        $liveId = Announcement::current()->latest()->value('id');

        return view('admin.announcements.index', compact('announcements', 'liveId'));
    }

    public function create()
    {
        return view('admin.announcements.form', [
            'announcement' => new Announcement(['is_active' => true]),
        ]);
    }

    public function store(Request $request)
    {
        Announcement::create($this->payload($request));

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($this->payload($request));

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    // Tombol cepat: aktifkan / nonaktifkan
    public function toggle(Announcement $announcement)
    {
        $announcement->update(['is_active' => !$announcement->is_active]);

        return back()->with('success', $announcement->is_active
            ? 'Pengumuman diaktifkan.'
            : 'Pengumuman dinonaktifkan.');
    }

    private function payload(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:300'],
            'start_at' => ['nullable', 'date'],
            'end_at' => ['nullable', 'date'],
        ], [
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'message.required' => 'Isi pengumuman wajib diisi.',
            'message.max' => 'Isi pengumuman maksimal 300 karakter agar muat di banner.',
            'start_at.date' => 'Tanggal mulai tidak valid.',
            'end_at.date' => 'Tanggal berakhir tidak valid.',
        ]);

        $start = !empty($validated['start_at']) ? Carbon::parse($validated['start_at']) : null;
        $end = !empty($validated['end_at']) ? Carbon::parse($validated['end_at']) : null;

        if ($start && $end && $end->lt($start)) {
            throw ValidationException::withMessages([
                'end_at' => 'Tanggal berakhir harus setelah tanggal mulai.',
            ]);
        }

        return [
            'title' => $validated['title'],
            'message' => $validated['message'],
            'start_at' => $start,
            'end_at' => $end,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}