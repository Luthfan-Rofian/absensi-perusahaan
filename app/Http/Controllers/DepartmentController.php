<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')->latest()->get();
        return view('departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Department::create($validated);
        AuditLog::record('CREATE_DEPARTMENT', "Menambahkan departemen baru: {$validated['name']} ({$validated['code']})");

        return back()->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', Rule::unique('departments', 'code')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $department->update($validated);
        AuditLog::record('UPDATE_DEPARTMENT', "Memperbarui departemen: {$validated['name']}");

        return back()->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->count() > 0) {
            return back()->with('error', 'Departemen tidak dapat dihapus karena masih memiliki data karyawan.');
        }

        $name = $department->name;
        $department->delete();
        AuditLog::record('DELETE_DEPARTMENT', "Menghapus departemen: {$name}");

        return back()->with('success', "Departemen {$name} berhasil dihapus.");
    }
}
