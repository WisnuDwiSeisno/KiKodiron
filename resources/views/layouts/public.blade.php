<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f6f2e9">
    <title>@yield('title', $shop->name ?? 'KiKodiron — Coffee & Stories')</title>
    @stack('meta')
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{--coffee:#40291f;--coffee-deep:#2b1d17;--cream:#f6f2e9;--sand:#e9dfce;--sage:#78816b;--ink:#282522}
        html{scroll-padding-top:6rem}body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--ink)}
        h1,h2,h3,.font-editorial{font-family:'Playfair Display',Georgia,serif}
        .site-wrap{width:min(1160px,calc(100% - 3rem));margin-inline:auto}
        .eyebrow{font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;font-weight:700;color:#88715d}
        .btn-coffee{display:inline-flex;align-items:center;justify-content:center;gap:.6rem;background:var(--coffee);color:white;padding:.9rem 1.35rem;border-radius:3px;font-size:.82rem;font-weight:700;transition:background .2s,transform .2s}
        .btn-coffee:hover{background:var(--coffee-deep);transform:translateY(-1px)}
        .btn-outline{display:inline-flex;align-items:center;justify-content:center;padding:.85rem 1.3rem;border:1px solid #bdb2a3;color:var(--coffee);border-radius:3px;font-size:.82rem;font-weight:700;transition:.2s}
        .btn-outline:hover{background:#fff}
        .product-card{background:#fff;transition:transform .25s,box-shadow .25s}.product-card:hover{transform:translateY(-4px);box-shadow:0 18px 35px #34251a12}
        .product-card img{transition:transform .5s}.product-card:hover img{transform:scale(1.035)}
        .editorial-link{ text-decoration:underline;text-decoration-color:#c9b9a5;text-underline-offset:5px }
        .nav-link{font-size:.78rem;font-weight:600;color:#625b53;transition:color .2s}.nav-link:hover{color:var(--coffee)}
        .prose-coffee{color:#554e46;line-height:1.9}.prose-coffee h2,.prose-coffee h3{font-family:'Playfair Display',serif;color:var(--coffee);margin-top:2rem}
        .prose-coffee img{border-radius:4px}.prose-coffee a{color:#805a3f;text-decoration:underline}
        @media(max-width:640px){.site-wrap{width:min(100% - 2rem,1160px)}}
    </style>
    @stack('head')
</head>
<body class="min-h-screen antialiased">
    @if(isset($announcement))
        <div class="bg-[#40291f] px-4 py-2 text-center text-xs tracking-wide text-[#f6f2e9]"><strong>{{ $announcement->title }}</strong><span class="mx-2 opacity-50">/</span>{{ $announcement->message }}</div>
    @endif
    <header class="sticky top-0 z-40 border-b border-[#e6dfd4] bg-[#f8f5ee]/95 backdrop-blur">
        <div class="site-wrap flex min-h-[76px] items-center justify-between gap-5">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-[#40291f]" aria-label="{{ $shop->name ?? 'KiKodiron' }} - Beranda">
                <span class="grid h-10 w-10 place-items-center border border-[#b9a58d] font-editorial text-xl">K.</span>
                <span><span class="block font-editorial text-lg font-semibold leading-none">{{ $shop->name ?? 'KiKodiron' }}</span><span class="mt-1 block text-[9px] tracking-[.23em] text-[#887b6c]">COFFEE & STORIES</span></span>
            </a>
            <button type="button" id="mobileMenuButton" class="inline-flex h-10 w-10 items-center justify-center border border-[#ded5c8] text-[#40291f] md:hidden" aria-label="Buka navigasi" aria-expanded="false"><svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
            <nav id="siteNavigation" class="absolute left-0 right-0 top-full hidden border-b border-[#e6dfd4] bg-[#f8f5ee] px-6 py-5 md:static md:flex md:items-center md:gap-9 md:border-0 md:bg-transparent md:p-0">
                <a class="nav-link block py-2 md:py-0" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link block py-2 md:py-0" href="{{ route('menu.index') }}">Menu</a>
                <a class="nav-link block py-2 md:py-0" href="{{ route('blog.index') }}">Cerita</a>
                <a class="nav-link block py-2 md:py-0" href="{{ route('home') }}#kunjungi">Lokasi</a>
                <a class="btn-coffee mt-3 md:mt-0" href="{{ route('menu.index') }}">Jelajahi menu <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="mt-20 bg-[#2f211a] text-[#eee6d9]">
        <div class="site-wrap grid gap-12 py-14 md:grid-cols-[1.4fr_.8fr_.8fr] md:py-20">
            <div><a href="{{ route('home') }}" class="font-editorial text-3xl">{{ $shop->name ?? 'KiKodiron' }}</a><p class="mt-4 max-w-sm text-sm leading-7 text-[#c0b5a8]">{{ !empty($shop?->description) ? \Illuminate\Support\Str::limit($shop->description, 150) : 'Secangkir kopi yang baik, ruang untuk berhenti sejenak, dan cerita yang selalu punya tempat.' }}</p></div>
            <div><p class="eyebrow !text-[#bca78e]">Jelajahi</p><ul class="mt-5 space-y-3 text-sm text-[#d2c8bc]"><li><a href="{{ route('menu.index') }}" class="hover:text-white">Menu kami</a></li><li><a href="{{ route('blog.index') }}" class="hover:text-white">Cerita & jurnal</a></li><li><a href="{{ route('home') }}#kunjungi" class="hover:text-white">Lokasi & jam buka</a></li></ul></div>
            <div><p class="eyebrow !text-[#bca78e]">Temukan kami</p><ul class="mt-5 space-y-3 text-sm text-[#d2c8bc]">
                @if(!empty($shop?->address))<li>{{ $shop->address }}</li>@endif
                @if(!empty($shop?->phone))<li><a href="tel:{{ preg_replace('/[^0-9+]/','',$shop->phone) }}" class="hover:text-white">{{ $shop->phone }}</a></li>@endif
                @if(!empty($shop?->email))<li><a href="mailto:{{ $shop->email }}" class="hover:text-white">{{ $shop->email }}</a></li>@endif
                @if(isset($socials) && $socials->isNotEmpty())<li class="flex flex-wrap gap-3 pt-1">@foreach($socials as $social)<a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4 hover:text-white">{{ ucfirst($social->platform) }}</a>@endforeach</li>@endif
            </ul></div>
        </div>
        <div class="border-t border-white/10"><div class="site-wrap flex flex-col gap-2 py-5 text-xs text-[#a99b8d] sm:flex-row sm:items-center sm:justify-between"><span>© {{ date('Y') }} {{ $shop->name ?? 'KiKodiron' }}. Dibuat untuk momen yang lebih hangat.</span><span>Good coffee, good company.</span></div></div>
    </footer>
    <script>
        (()=>{const button=document.getElementById('mobileMenuButton');const nav=document.getElementById('siteNavigation');if(!button||!nav)return;button.addEventListener('click',()=>{const opened=!nav.classList.contains('hidden');nav.classList.toggle('hidden',opened);button.setAttribute('aria-expanded',String(!opened));});nav.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>{if(window.innerWidth<768){nav.classList.add('hidden');button.setAttribute('aria-expanded','false');}}));})();
    </script>
</body></html>
