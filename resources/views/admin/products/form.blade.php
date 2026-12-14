@extends('layouts.admin')
@section('title', $product->exists ? 'Edit menu' : 'Tambah menu')
@section('content')
    <div class="mb-7 flex items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#9a8875]">Catalog management</p>
            <h1 class="mt-2 text-3xl text-[#40291f]">{{ $product->exists ? 'Edit menu' : 'Menu baru' }}</h1>
        </div><a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-[#806044]">← Kembali</a>
    </div>
    <form method="POST" enctype="multipart/form-data" class="grid gap-5 lg:grid-cols-3"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">@csrf
        @if($product->exists)@method('PUT')@endif
        <div class="admin-panel space-y-5 p-5 sm:p-7 lg:col-span-2">
            <div><label for="name" class="mb-2 block text-xs font-bold text-[#5f5348]">Nama menu</label><input id="name"
                    name="name" type="text" value="{{ old('name', $product->name) }}" required class="admin-field"
                    placeholder="Contoh: Gayo Latte">@error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="category_id" class="mb-2 block text-xs font-bold text-[#5f5348]">Kategori</label><select
                        id="category_id" name="category_id" required class="admin-field">
                        <option value="">Pilih kategori</option>@foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}
                        </option>@endforeach
                    </select>@error('category_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div><label for="price" class="mb-2 block text-xs font-bold text-[#5f5348]">Harga</label>
                    <div class="flex border border-[#ded6cb] bg-white"><span
                            class="flex items-center px-3 text-xs text-[#8e8174]">Rp</span><input id="price" name="price"
                            type="number" min="0" step="1" inputmode="numeric" required
                            value="{{ old('price', $product->exists ? (int) $product->price : '') }}"
                            class="min-w-0 flex-1 px-2 py-3 text-sm outline-none" placeholder="28000"></div>@error('price')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div><label for="description" class="mb-2 block text-xs font-bold text-[#5f5348]">Deskripsi</label><textarea
                    id="description" name="description" rows="5" class="admin-field"
                    placeholder="Ceritakan singkat tentang menu ini...">{{ old('description', $product->description) }}</textarea>@error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="border-t border-[#eee8df] pt-5">
                <p class="text-xs font-bold text-[#5f5348]">Link pembelian online</p>
                <p class="mt-1 text-[10px] leading-5 text-[#9a8c7e]">Opsional. Tombolnya muncul di halaman detail menu jika
                    diisi.</p>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div><label for="tokopedia_url" class="mb-2 block text-xs font-bold text-[#5f5348]">Link
                            Tokopedia</label><input id="tokopedia_url" name="tokopedia_url" type="url" maxlength="500"
                            value="{{ old('tokopedia_url', $product->tokopedia_url) }}" class="admin-field"
                            placeholder="https://www.tokopedia.com/...">@error('tokopedia_url')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div><label for="shopee_url" class="mb-2 block text-xs font-bold text-[#5f5348]">Link
                            Shopee</label><input id="shopee_url" name="shopee_url" type="url" maxlength="500"
                            value="{{ old('shopee_url', $product->shopee_url) }}" class="admin-field"
                            placeholder="https://shopee.co.id/...">@error('shopee_url')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>
        <aside class="space-y-5">
            <div class="admin-panel p-5"><label class="mb-3 block text-xs font-bold text-[#5f5348]">Foto menu</label><img
                    id="imgPreview" src="{{ $product->image_url }}" alt="Pratinjau foto menu"
                    class="mb-3 aspect-[4/3] w-full object-cover {{ $product->image_url ? '' : 'hidden' }}"><input id="imgInput"
                    type="file" name="image" accept="image/png,image/jpeg,image/webp"
                    class="block w-full text-xs text-[#766b60] file:mr-3 file:border-0 file:bg-[#eee7db] file:px-3 file:py-2 file:text-xs file:font-bold file:text-[#60452f]">
                <p class="mt-2 text-[10px] text-[#9a8c7e]">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>@error('image')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror @if($product->image)<label
                    class="mt-4 flex items-center gap-2 text-xs text-[#766b60]"><input type="checkbox" name="remove_image"
                value="1" class="accent-[#40291f]">Hapus foto saat ini</label>@endif
            </div>
            <div class="admin-panel space-y-4 p-5"><label class="flex items-center gap-3 text-xs text-[#5f5348]"><input
                        type="hidden" name="is_available" value="0"><input type="checkbox" name="is_available" value="1"
                        @checked(old('is_available', $product->is_available)) class="h-4 w-4 accent-[#40291f]">Tersedia (bisa
                    dipesan)</label><label class="flex items-center gap-3 text-xs text-[#5f5348]"><input type="hidden"
                        name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1"
                        @checked(old('is_featured', $product->is_featured)) class="h-4 w-4 accent-[#40291f]">Tandai sebagai
                    menu favorit</label></div><button type="submit" class="admin-btn w-full">Simpan menu</button>
        </aside>
    </form>
    <script>document.getElementById('imgInput')?.addEventListener('change', e => { const file = e.target.files?.[0]; if (!file) return; const img = document.getElementById('imgPreview'); if (img.dataset.objectUrl) URL.revokeObjectURL(img.dataset.objectUrl); img.dataset.objectUrl = URL.createObjectURL(file); img.src = img.dataset.objectUrl; img.classList.remove('hidden') });</script>
@endsection