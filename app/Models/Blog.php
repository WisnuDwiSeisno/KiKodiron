<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'content',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    // Hanya artikel terbit yang jam tayangnya sudah lewat
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(
            fn() => $this->thumbnail ? Storage::url($this->thumbnail) : null
        );
    }

    protected function excerpt(): Attribute
    {
        return Attribute::get(fn() => Str::limit($this->plainText(), 160));
    }

    protected function readingTime(): Attribute
    {
        return Attribute::get(function () {
            $words = count(preg_split('/\s+/u', $this->plainText(), -1, PREG_SPLIT_NO_EMPTY));

            return max(1, (int) ceil($words / 200));
        });
    }

    // draft | scheduled | published
    protected function state(): Attribute
    {
        return Attribute::get(function () {
            if ($this->status !== 'published') {
                return 'draft';
            }

            return $this->published_at && $this->published_at->isFuture()
                ? 'scheduled'
                : 'published';
        });
    }

    private function plainText(): string
    {
        $text = strip_tags(str_replace('<', ' <', $this->content ?? ''));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}