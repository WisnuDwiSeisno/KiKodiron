<a href="{{ route('blog.show', $blog->slug) }}"
    class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:-translate-y-1 hover:shadow-lg">
    @include('blog._cover', ['blog' => $blog, 'class' => 'h-44 w-full'])

    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs text-stone-400">
            {{ $blog->published_at->translatedFormat('d F Y') }} · {{ $blog->reading_time }} menit baca
        </p>
        <h3 class="mt-2 font-semibold leading-snug group-hover:text-amber-900">{{ $blog->title }}</h3>
        <p class="mt-2 line-clamp-3 text-sm text-stone-600">{{ $blog->excerpt }}</p>
    </div>
</a>