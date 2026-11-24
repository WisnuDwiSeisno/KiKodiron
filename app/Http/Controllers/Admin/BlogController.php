<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stevebauman\Purify\Facades\Purify;

class BlogController extends Controller
{
    // Tag HTML yang boleh ada di isi artikel (sesuai tombol di editor Trix)
    private const PURIFY = [
        'HTML.Allowed' => 'h1,div,br,strong,em,del,blockquote,pre,ul,ol,li,a[href|title]',
    ];

    public function index()
    {
        $blogs = Blog::latest()->paginate(10);

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.form', ['blog' => new Blog(['status' => 'draft'])]);
    }

    public function store(Request $request)
    {
        $data = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['title']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->payload($request);

        if ($request->hasFile('thumbnail')) {
            $this->deleteThumbnail($blog);
            $data['thumbnail'] = $request->file('thumbnail')->store('blogs', 'public');
        } elseif ($request->boolean('remove_thumbnail')) {
            $this->deleteThumbnail($blog);
            $data['thumbnail'] = null;
        }

        // Slug sengaja tidak diubah supaya link artikel lama tidak rusak
        $blog->update($data);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Blog $blog)
    {
        $this->deleteThumbnail($blog);
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    // Pratinjau: tampil seperti halaman publik, walau masih draft
    public function preview(Blog $blog)
    {
        $related = Blog::published()
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', [
            'blog' => $blog,
            'related' => $related,
            'preview' => true,
        ]);
    }

    private function payload(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3064'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
        ], [
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'content.required' => 'Isi artikel wajib diisi.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Format thumbnail: JPG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $content = Purify::config(self::PURIFY)->clean($validated['content']);

        if (trim(strip_tags($content)) === '') {
            throw ValidationException::withMessages([
                'content' => 'Isi artikel wajib diisi.',
            ]);
        }

        // Terbit tanpa jadwal = tayang sekarang. Draft = tanpa tanggal tayang.
        $publishedAt = null;
        if ($validated['status'] === 'published') {
            $publishedAt = !empty($validated['published_at'])
                ? Carbon::parse($validated['published_at'])
                : now();
        }

        return [
            'title' => $validated['title'],
            'content' => $content,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ];
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $i = 2;

        while (Blog::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function deleteThumbnail(Blog $blog): void
    {
        if ($blog->thumbnail) {
            Storage::disk('public')->delete($blog->thumbnail);
        }
    }
}