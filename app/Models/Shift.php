<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'late_tolerance_minutes',
        'is_night_shift',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'late_tolerance_minutes' => 'integer',
            'is_night_shift' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function getFormattedScheduleAttribute(): string
    {
        return substr($this->start_time, 0, 5) . ' - ' . substr($this->end_time, 0, 5) . ' WIB';
    }

    /**
     * Calculate late minutes given a check in datetime
     */
    public function calculateLateMinutes(Carbon $checkIn): int
    {
        $startTime = Carbon::parse($checkIn->toDateString() . ' ' . $this->start_time);
        if ($this->is_night_shift && $checkIn->hour < 12) {
            $startTime->subDay();
        }
        $toleranceTime = (clone $startTime)->addMinutes($this->late_tolerance_minutes);

        if ($checkIn->gt($toleranceTime)) {
            return (int) $toleranceTime->diffInMinutes($checkIn);
        }

        return 0;
    }

    /**
     * Calculate early leave minutes given a check out datetime
     */
    public function calculateEarlyMinutes(Carbon $checkOut): int
    {
        $endTime = Carbon::parse($checkOut->toDateString() . ' ' . $this->end_time);
        if ($this->is_night_shift && $checkOut->hour >= 12) {
            $endTime->addDay();
        }

        if ($checkOut->lt($endTime)) {
            return (int) $checkOut->diffInMinutes($endTime);
        }

        return 0;
    }
}
