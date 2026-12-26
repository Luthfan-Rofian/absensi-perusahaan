<?php

namespace App\Models;

use App\Casts\DateOnlyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'branch_id',
        'shift_id',
        'date',
        'check_in_at',
        'check_out_at',
        'in_latitude',
        'in_longitude',
        'in_distance_meters',
        'in_photo',
        'in_notes',
        'out_latitude',
        'out_longitude',
        'out_distance_meters',
        'out_photo',
        'out_notes',
        'status',
        'late_minutes',
        'early_leave_minutes',
        'work_duration_minutes',
        'ip_address',
        'device_info',
    ];

    protected function casts(): array
    {
        return [
            'date' => DateOnlyCast::class,
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
            'in_latitude' => 'float',
            'in_longitude' => 'float',
            'in_distance_meters' => 'integer',
            'out_latitude' => 'float',
            'out_longitude' => 'float',
            'out_distance_meters' => 'integer',
            'late_minutes' => 'integer',
            'early_leave_minutes' => 'integer',
            'work_duration_minutes' => 'integer',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'present' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800"><span class="w-1.5 h-1.5 mr-1.5 bg-emerald-500 rounded-full"></span>Tepat Waktu</span>',
            'late' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800"><span class="w-1.5 h-1.5 mr-1.5 bg-amber-500 rounded-full"></span>Terlambat (' . $this->late_minutes . 'm)</span>',
            'early_leave' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800"><span class="w-1.5 h-1.5 mr-1.5 bg-orange-500 rounded-full"></span>Pulang Cepat</span>',
            'wfh' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"><span class="w-1.5 h-1.5 mr-1.5 bg-blue-500 rounded-full"></span>WFH</span>',
            'leave' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800"><span class="w-1.5 h-1.5 mr-1.5 bg-purple-500 rounded-full"></span>Cuti</span>',
            'sick' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-pink-100 text-pink-800"><span class="w-1.5 h-1.5 mr-1.5 bg-pink-500 rounded-full"></span>Sakit</span>',
            'permission' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800"><span class="w-1.5 h-1.5 mr-1.5 bg-indigo-500 rounded-full"></span>Izin</span>',
            'absent' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800"><span class="w-1.5 h-1.5 mr-1.5 bg-rose-500 rounded-full"></span>Alpa</span>',
            default => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">' . ucfirst($this->status) . '</span>',
        };
    }

    public function getWorkDurationFormattedAttribute(): string
    {
        if (!$this->work_duration_minutes) {
            return '-';
        }

        $hours = floor($this->work_duration_minutes / 60);
        $minutes = $this->work_duration_minutes % 60;

        return "{$hours}j {$minutes}m";
    }

    public function getCheckInTimeFormattedAttribute(): string
    {
        return $this->check_in_at ? $this->check_in_at->format('H:i') : '-';
    }

    public function getCheckOutTimeFormattedAttribute(): string
    {
        return $this->check_out_at ? $this->check_out_at->format('H:i') : '-';
    }
}
