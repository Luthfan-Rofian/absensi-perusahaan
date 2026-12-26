<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::withCount('employees')->latest()->get();
        return view('shifts.index', compact('shifts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'late_tolerance_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'is_night_shift' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['is_night_shift'] = $request->boolean('is_night_shift');
        $validated['is_active'] = true;

        Shift::create($validated);
        AuditLog::record('CREATE_SHIFT', "Menambahkan jadwal shift: {$validated['name']}");

        return back()->with('success', 'Jadwal shift berhasil ditambahkan.');
    }

    public function update(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'late_tolerance_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'is_night_shift' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_night_shift'] = $request->boolean('is_night_shift');
        $validated['is_active'] = $request->boolean('is_active');

        $shift->update($validated);
        AuditLog::record('UPDATE_SHIFT', "Memperbarui jadwal shift: {$validated['name']}");

        return back()->with('success', 'Jadwal shift berhasil diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        if ($shift->employees()->count() > 0) {
            return back()->with('error', 'Shift tidak dapat dihapus karena masih digunakan oleh karyawan.');
        }

        $name = $shift->name;
        $shift->delete();
        AuditLog::record('DELETE_SHIFT', "Menghapus jadwal shift: {$name}");

        return back()->with('success', "Shift {$name} berhasil dihapus.");
    }
}
