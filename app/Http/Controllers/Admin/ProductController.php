<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('category'), fn($q) => $q->where('category_id', $request->category))
            ->when($request->filled('q'), fn($q) => $q->where('name', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        if (Category::count() === 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Buat kategori terlebih dahulu sebelum menambah menu.');
        }

        return view('admin.products.form', [
            'product' => new Product(['is_available' => true, 'is_featured' => false]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($product);
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($product);
            $data['image'] = null;
        }

        // Slug sengaja tidak diubah supaya link menu lama tidak rusak
        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    // Tombol cepat: tandai menu tersedia / habis
    public function toggle(Product $product)
    {
        $product->update(['is_available' => !$product->is_available]);

        return back()->with('success', $product->is_available
            ? "{$product->name} ditandai tersedia."
            : "{$product->name} ditandai habis.");
    }

    private function payload(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'integer', 'min:0', 'max:99999999'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tokopedia_url' => ['nullable', 'url:http,https', 'max:500'],
            'shopee_url' => ['nullable', 'url:http,https', 'max:500'],
        ], [
            'category_id.required' => 'Pilih kategori menu.',
            'category_id.exists' => 'Kategori tidak valid.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.max' => 'Nama menu maksimal 150 karakter.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat (tanpa titik atau koma).',
            'price.min' => 'Harga tidak boleh negatif.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar: JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'tokopedia_url.url' => 'Link Tokopedia harus diawali http:// atau https://.',
            'shopee_url.url' => 'Link Shopee harus diawali http:// atau https://.',
            'tokopedia_url.max' => 'Link Tokopedia maksimal 500 karakter.',
            'shopee_url.max' => 'Link Shopee maksimal 500 karakter.',
        ]);

        return [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
            'tokopedia_url' => $validated['tokopedia_url'] ?? null,
            'shopee_url' => $validated['shopee_url'] ?? null,
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'menu';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
    }
}