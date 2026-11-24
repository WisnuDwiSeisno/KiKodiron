@if ($blog->thumbnail_url)
    <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}" class="{{ $class }} object-cover">
@else
    <div class="{{ $class }} flex items-center justify-center bg-gradient-to-br from-amber-200 to-amber-800/80 text-4xl">☕
    </div>
@endif