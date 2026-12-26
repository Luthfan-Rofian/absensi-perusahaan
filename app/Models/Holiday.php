<?php

namespace App\Models;

use App\Casts\DateOnlyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'date' => DateOnlyCast::class,
        ];
    }

    public static function isHoliday(string|Carbon $date): bool
    {
        $d = is_string($date) ? $date : $date->toDateString();
        return self::where('date', $d)->exists();
    }
}
