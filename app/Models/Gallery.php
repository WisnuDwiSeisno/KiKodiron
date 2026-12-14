<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'image',
        'description',
    ];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn() => Storage::url($this->image));
    }
}