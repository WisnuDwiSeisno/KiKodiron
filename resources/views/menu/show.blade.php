@extends('layouts.public')

@section('title', $product->name . ' — ' . (\App\Models\ShopSetting::value('name') ?? 'KiKodiron'))

@push('meta')
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($product->description, 150) }}">
    <meta property="og:title" content="{{ $product->name }}">

    @if($product->image_url)
        <meta property="og:image" content="{{ url($product->image_url) }}">
    @endif
@endpush

@section('content')
    <main>
        {{-- Product Detail --}}
        <section class="site-wrap py-12 md:py-20">
            <a href="{{ route('menu.category', $product->category->slug) }}" class="text-xs font-semibold text-[#80684e]">
                ← Kembali ke {{ $product->category->name }}
            </a>

            <div class="mt-8 grid items-center gap-10 md:grid-cols-2 md:gap-16">
                {{-- Product Image --}}
                @include('menu._image', [
                    'product' => $product,
                    'class' => 'aspect-square w-full bg-[#e8dfd2]',
                ])

                {{-- Product Information --}}
                <div>
                    <p class="eyebrow">{{ $product->category->name }}</p>

                    <h1 class="mt-4 font-editorial text-5xl leading-tight text-[#40291f]">
                        {{ $product->name }}
                    </h1>

                    <p class="mt-6 text-2xl font-semibold text-[#684a32]">
                        {{ $product->price_formatted }}
                    </p>

                    {{-- Product Status --}}
                    <div class="mt-5 flex flex-wrap gap-2">
                        @if($product->is_featured)
                            <span
                                class="bg-[#e9dfce] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#684a32]">
                                Pilihan kedai
                            </span>
                        @endif

                        <span
                            class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider {{ $product->is_available ? 'bg-[#e1e7dc] text-[#53634d]' : 'bg-[#eee8df] text-[#786f66]' }}">
                            {{ $product->is_available ? 'Tersedia' : 'Sedang habis' }}
                        </span>
                    </div>

                    {{-- Product Description --}}
                    @if($product->description)
                        <p class="mt-7 max-w-lg text-sm leading-8 text-[#766b60]">
                            {{ $product->description }}
                        </p>
                    @endif

                    {{-- Purchase Links --}}
                    @if($product->is_available && ($product->tokopedia_url || $product->shopee_url))
                        <div class="mt-9 flex flex-wrap gap-3 border-t border-[#d9ccb8] pt-6">
                            @if($product->tokopedia_url)
                                <a href="{{ $product->tokopedia_url }}" target="_blank" rel="noopener noreferrer nofollow"
                                    class="btn-coffee">
                                    Beli di Tokopedia <span>↗</span>
                                </a>
                            @endif

                            @if($product->shopee_url)
                                <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener noreferrer nofollow"
                                    class="btn-coffee">
                                    Beli di Shopee <span>↗</span>
                                </a>
                            @endif
                        </div>
                    @elseif(!$product->is_available && ($product->tokopedia_url || $product->shopee_url))
                        <p class="mt-9 border-t border-[#d9ccb8] pt-6 text-xs leading-6 text-[#938577]">
                            Menu ini sedang habis, belum bisa dipesan.
                        </p>
                    @endif

                    {{-- Back to Menu --}}
                    <a href="{{ route('menu.index') }}" class="btn-outline mt-7">
                        Jelajahi menu lain ↗
                    </a>
                </div>
            </div>
        </section>

        {{-- Related Products --}}
        @if($related->isNotEmpty())
            <section class="bg-[#eee7db] py-16">
                <div class="site-wrap">
                    <p class="eyebrow">You may also like</p>

                    <h2 class="mt-2 font-editorial text-3xl text-[#40291f]">
                        Pilihan lainnya.
                    </h2>

                    <div class="mt-7 grid gap-5 sm:grid-cols-3">
                        @foreach($related as $item)
                            @include('menu._card', [
                                'product' => $item,
                                'category' => $product->category,
                            ])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection