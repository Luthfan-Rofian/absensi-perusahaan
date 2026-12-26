<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    /**
     * Process Check In with Selfie & GPS Geofence
     */
    public function checkIn(Employee $employee, array $data): Attendance
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        // Check if already checked in today
        $existing = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if ($existing && $existing->check_in_at) {
            throw ValidationException::withMessages([
                'attendance' => 'Anda sudah melakukan absen masuk hari ini pukul ' . $existing->check_in_at->format('H:i') . ' WIB.',
            ]);
        }

        // Branch Geofence Check
        $branch = $employee->branch;
        $inDistance = null;

        if ($branch && isset($data['latitude'], $data['longitude'])) {
            $lat = (float) $data['latitude'];
            $lng = (float) $data['longitude'];
            $inDistance = (int) round($branch->calculateDistance($lat, $lng));

            $maxRadius = $branch->radius_meters;
            $strictGps = CompanySetting::get('strict_gps', '1');

            if ($strictGps === '1' && $inDistance > $maxRadius) {
                throw ValidationException::withMessages([
                    'location' => "Lokasi Anda berada di luar radius kantor {$branch->name}. Jarak Anda: {$inDistance} meter (Maksimal: {$maxRadius} meter).",
                ]);
            }
        }

        // Process Selfie Photo
        $photoPath = null;
        if (!empty($data['photo'])) {
            $photoPath = $this->saveBase64Image($data['photo'], 'checkin');
        } elseif (CompanySetting::get('require_photo', '1') === '1') {
            throw ValidationException::withMessages([
                'photo' => 'Foto selfie wajib diambil saat absen masuk.',
            ]);
        }

        // Shift and Late Detection
        $shift = $employee->shift ?? Shift::first();
        $lateMinutes = 0;
        $status = 'present';

        if ($shift) {
            $lateMinutes = $shift->calculateLateMinutes($now);
            if ($lateMinutes > 0) {
                $status = 'late';
            }
        }

        // If WFH mode is flagged in request
        if (!empty($data['is_wfh']) && $data['is_wfh'] == true) {
            $status = 'wfh';
        }

        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => $today,
            ],
            [
                'branch_id' => $branch?->id,
                'shift_id' => $shift?->id,
                'check_in_at' => $now,
                'in_latitude' => $data['latitude'] ?? null,
                'in_longitude' => $data['longitude'] ?? null,
                'in_distance_meters' => $inDistance,
                'in_photo' => $photoPath,
                'in_notes' => $data['notes'] ?? null,
                'status' => $status,
                'late_minutes' => $lateMinutes,
                'ip_address' => request()->ip(),
                'device_info' => request()->userAgent(),
            ]
        );

        AuditLog::record('CHECK_IN', "Karyawan {$employee->user->name} melakukan check-in ({$status})");

        return $attendance;
    }

    /**
     * Process Check Out with Selfie & GPS Geofence
     */
    public function checkOut(Employee $employee, array $data): Attendance
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in_at) {
            throw ValidationException::withMessages([
                'attendance' => 'Anda belum melakukan absen masuk hari ini.',
            ]);
        }

        if ($attendance->check_out_at) {
            throw ValidationException::withMessages([
                'attendance' => 'Anda sudah melakukan absen pulang hari ini pukul ' . $attendance->check_out_at->format('H:i') . ' WIB.',
            ]);
        }

        // Branch Geofence Check
        $branch = $employee->branch;
        $outDistance = null;

        if ($branch && isset($data['latitude'], $data['longitude'])) {
            $lat = (float) $data['latitude'];
            $lng = (float) $data['longitude'];
            $outDistance = (int) round($branch->calculateDistance($lat, $lng));

            $maxRadius = $branch->radius_meters;
            $strictGps = CompanySetting::get('strict_gps', '1');

            if ($strictGps === '1' && $outDistance > $maxRadius) {
                throw ValidationException::withMessages([
                    'location' => "Lokasi Anda berada di luar radius kantor {$branch->name}. Jarak Anda: {$outDistance} meter (Maksimal: {$maxRadius} meter).",
                ]);
            }
        }

        // Process Selfie Photo
        $photoPath = null;
        if (!empty($data['photo'])) {
            $photoPath = $this->saveBase64Image($data['photo'], 'checkout');
        }

        // Calculate early leave minutes & work duration
        $shift = $attendance->shift ?? $employee->shift;
        $earlyMinutes = 0;

        if ($shift) {
            $earlyMinutes = $shift->calculateEarlyMinutes($now);
        }

        $durationMinutes = (int) $attendance->check_in_at->diffInMinutes($now);

        // Keep 'late' status if was late, otherwise if left early set to 'early_leave'
        $status = $attendance->status;
        if ($status === 'present' && $earlyMinutes > 15) {
            $status = 'early_leave';
        }

        $attendance->update([
            'check_out_at' => $now,
            'out_latitude' => $data['latitude'] ?? null,
            'out_longitude' => $data['longitude'] ?? null,
            'out_distance_meters' => $outDistance,
            'out_photo' => $photoPath,
            'out_notes' => $data['notes'] ?? null,
            'status' => $status,
            'early_leave_minutes' => $earlyMinutes,
            'work_duration_minutes' => $durationMinutes,
        ]);

        AuditLog::record('CHECK_OUT', "Karyawan {$employee->user->name} melakukan check-out. Total kerja: {$durationMinutes} menit.");

        return $attendance;
    }

    /**
     * Save base64 encoded photo to public storage
     */
    protected function saveBase64Image(string $base64String, string $prefix): ?string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
            $data = substr($base64String, strpos($base64String, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, jpeg
            if (!in_array($type, ['jpg', 'jpeg', 'png', 'webp'])) {
                $type = 'jpg';
            }
            $data = base64_decode($data);
            if ($data === false) {
                return null;
            }

            $fileName = $prefix . '_' . date('Ymd_His') . '_' . Str::random(8) . '.' . $type;
            $path = 'attendances/' . date('Y/m') . '/' . $fileName;

            Storage::disk('public')->put($path, $data);
            return $path;
        }

        return null;
    }
}
