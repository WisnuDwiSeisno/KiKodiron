<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'message',
        'start_at',
        'end_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    // Aktif dan sedang dalam periode tayang (tanggal kosong = tanpa batas)
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn($q) => $q->whereNull('start_at')->orWhere('start_at', '<=', now()))
            ->where(fn($q) => $q->whereNull('end_at')->orWhere('end_at', '>=', now()));
    }

    // inactive | scheduled | expired | running
    protected function state(): Attribute
    {
        return Attribute::get(function () {
            if (!$this->is_active) {
                return 'inactive';
            }
            if ($this->start_at && $this->start_at->isFuture()) {
                return 'scheduled';
            }
            if ($this->end_at && $this->end_at->isPast()) {
                return 'expired';
            }

            return 'running';
        });
    }
}