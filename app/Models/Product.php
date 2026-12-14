<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'tokopedia_url',
        'shopee_url',
        'is_available',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn() => $this->image ? Storage::url($this->image) : null
        );
    }

    // Contoh: "Rp 28.000"
    protected function priceFormatted(): Attribute
    {
        return Attribute::get(
            fn() => 'Rp ' . number_format((float) $this->price, 0, ',', '.')
        );
    }
}