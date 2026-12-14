<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class OperatingHour extends Model
{
    // Sesuai Carbon: 0 = Minggu ... 6 = Sabtu
    public const DAY_NAMES = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    protected $fillable = [
        'day_of_week',
        'open_time',
        'close_time',
        'is_closed',
    ];

    protected function casts(): array
    {
        return ['is_closed' => 'boolean'];
    }

    protected function dayName(): Attribute
    {
        return Attribute::get(fn() => self::DAY_NAMES[$this->day_of_week] ?? '-');
    }

    // Contoh: "08:00 – 22:00" atau "Tutup"
    protected function label(): Attribute
    {
        return Attribute::get(function () {
            if ($this->is_closed || !$this->open_time || !$this->close_time) {
                return 'Tutup';
            }

            return substr($this->open_time, 0, 5) . ' – ' . substr($this->close_time, 0, 5);
        });
    }

    public function isOpenAt(Carbon $time): bool
    {
        if ($this->is_closed || !$this->open_time || !$this->close_time) {
            return false;
        }

        $now = $time->format('H:i:s');

        // Jam tutup lewat tengah malam: anggap buka sampai akhir hari
        if ($this->close_time <= $this->open_time) {
            return $now >= $this->open_time;
        }

        return $now >= $this->open_time && $now < $this->close_time;
    }
}