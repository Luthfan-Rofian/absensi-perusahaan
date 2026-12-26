<?php

namespace App\Models;

use App\Casts\DateOnlyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'branch_id',
        'shift_id',
        'employee_code',
        'nip',
        'position',
        'join_date',
        'employment_status',
        'gender',
        'phone',
        'address',
        'annual_leave_quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'join_date' => DateOnlyCast::class,
            'annual_leave_quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    public function overtimes()
    {
        return $this->hasMany(Overtime::class);
    }

    public function todayAttendance()
    {
        return $this->hasOne(Attendance::class)->where('date', Carbon::today()->toDateString());
    }

    public function getRemainingLeaveQuotaAttribute(): int
    {
        $usedLeaves = $this->leaves()
            ->where('type', 'cuti')
            ->where('status', 'approved')
            ->whereYear('start_date', Carbon::now()->year)
            ->sum('total_days');

        return max(0, $this->annual_leave_quota - $usedLeaves);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->employment_status) {
            'tetap' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded text-xs font-semibold">Karyawan Tetap</span>',
            'kontrak' => '<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5 rounded text-xs font-semibold">Kontrak</span>',
            'magang' => '<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5 rounded text-xs font-semibold">Magang</span>',
            default => '<span class="badge bg-secondary-subtle text-secondary px-2 py-0.5 rounded text-xs">Lainnya</span>',
        };
    }
}
