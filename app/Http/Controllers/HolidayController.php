<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('date', 'asc')->get();
        return view('holidays.index', compact('holidays'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date', 'unique:holidays,date'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Holiday::create($validated);
        AuditLog::record('CREATE_HOLIDAY', "Menambahkan hari libur: {$validated['name']} ({$validated['date']})");

        return back()->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function update(Request $request, Holiday $holiday)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date', Rule::unique('holidays', 'date')->ignore($holiday->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $holiday->update($validated);
        AuditLog::record('UPDATE_HOLIDAY', "Memperbarui hari libur: {$validated['name']}");

        return back()->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(Holiday $holiday)
    {
        $name = $holiday->name;
        $holiday->delete();
        AuditLog::record('DELETE_HOLIDAY', "Menghapus hari libur: {$name}");

        return back()->with('success', "Hari libur {$name} berhasil dihapus.");
    }
}
