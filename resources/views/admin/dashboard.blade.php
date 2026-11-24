@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-semibold">Halo, {{ auth()->user()->name }} 👋</h1>
    <p class="mt-1 text-stone-500">Kamu berhasil masuk ke halaman admin.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('admin.blogs.index') }}"
            class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 transition hover:ring-amber-700">
            <p class="text-sm text-stone-500">Blog</p>
            <p class="mt-1 text-2xl font-semibold">{{ \App\Models\Blog::count() }}</p>
            <p class="text-sm text-stone-400">artikel</p>
        </a>

        @foreach (['Menu', 'Galeri'] as $item)
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                <p class="text-sm text-stone-500">{{ $item }}</p>
                <p class="mt-1 text-sm font-medium text-stone-400">Segera hadir</p>
            </div>
        @endforeach
    </div>
@endsection