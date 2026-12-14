<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class MenuController extends Controller
{
    public function index()
    {
        // Menu favorit tampil lebih dulu di tiap kategori
        $categories = Category::with(['products' => fn($q) => $q->orderByDesc('is_featured')->orderBy('name')])
            ->orderBy('id')
            ->get()
            ->filter(fn($category) => $category->products->isNotEmpty());

        return view('menu.index', compact('categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->with(['products' => fn($q) => $q->orderByDesc('is_featured')->orderBy('name')])
            ->firstOrFail();

        $categories = Category::orderBy('id')->get();

        return view('menu.category', compact('category', 'categories'));
    }

    public function show($category, $product)
    {
        $product = Product::where('slug', $product)
            ->whereHas('category', fn($q) => $q->where('slug', $category))
            ->with('category')
            ->firstOrFail();

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_featured')
            ->take(3)
            ->get();

        return view('menu.show', compact('product', 'related'));
    }
}