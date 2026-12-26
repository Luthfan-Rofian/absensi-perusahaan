<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount('employees')->latest()->get();
        return view('branches.index', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:branches,code'],
            'address' => ['nullable', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:10000'],
        ]);

        Branch::create($validated);
        AuditLog::record('CREATE_BRANCH', "Menambahkan kantor cabang: {$validated['name']} ({$validated['code']})");

        return back()->with('success', 'Lokasi kantor cabang berhasil ditambahkan.');
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', Rule::unique('branches', 'code')->ignore($branch->id)],
            'address' => ['nullable', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $branch->update($validated);
        AuditLog::record('UPDATE_BRANCH', "Memperbarui kantor cabang: {$validated['name']}");

        return back()->with('success', 'Lokasi kantor cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch)
    {
        if ($branch->employees()->count() > 0) {
            return back()->with('error', 'Kantor cabang tidak dapat dihapus karena masih ada karyawan yang terdaftar.');
        }

        $name = $branch->name;
        $branch->delete();
        AuditLog::record('DELETE_BRANCH', "Menghapus kantor cabang: {$name}");

        return back()->with('success', "Kantor cabang {$name} berhasil dihapus.");
    }
}
