<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\OperatingHour;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Models\SocialLink;

class HomeController extends Controller
{
    public function index()
    {
        $shop = ShopSetting::first();

        // Pengumuman aktif yang masih dalam periode tayang
        // $announcement = Announcement::where('is_active', true)
        //     ->where(fn($q) => $q->whereNull('start_at')->orWhere('start_at', '<=', now()))
        //     ->where(fn($q) => $q->whereNull('end_at')->orWhere('end_at', '>=', now()))
        //     ->latest()
        //     ->first();

        $announcement = Announcement::current()->latest()->first();

        // Menu favorit; kalau belum ada yang ditandai, tampilkan menu terbaru
        $hasFeatured = Product::where('is_featured', true)->exists();

        $products = Product::with('category')
            ->when($hasFeatured, fn($q) => $q->where('is_featured', true))
            ->orderByDesc('is_available')
            ->latest()
            ->take(6)
            ->get();

        // Jam buka, urut Senin sampai Minggu
        $byDay = OperatingHour::all()->keyBy('day_of_week');
        $hours = collect([1, 2, 3, 4, 5, 6, 0])
            ->map(fn($day) => $byDay->get($day))
            ->filter();

        $today = $byDay->get(now()->dayOfWeek);
        $isOpenNow = $today?->isOpenAt(now()) ?? false;

        $posts = Blog::published()->latest('published_at')->take(3)->get();
        $galleries = Gallery::latest()->take(6)->get();

        $socials = SocialLink::where('is_active', true)
            ->where('url', '!=', '#')   // sembunyikan link placeholder
            ->get();

        return view('home', compact(
            'shop',
            'announcement',
            'products',
            'hasFeatured',
            'hours',
            'today',
            'isOpenNow',
            'posts',
            'galleries',
            'socials'
        ));
    }
}