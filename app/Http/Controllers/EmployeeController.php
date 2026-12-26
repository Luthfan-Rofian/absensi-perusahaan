<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $departmentId = $request->input('department_id');
        $branchId = $request->input('branch_id');
        $status = $request->input('status');

        $query = Employee::with(['user', 'department', 'branch', 'shift']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($status) {
            $query->where('employment_status', $status);
        }

        $employees = $query->latest()->paginate(15)->withQueryString();

        $departments = Department::all();
        $branches = Branch::where('is_active', true)->get();

        return view('employees.index', compact(
            'employees',
            'departments',
            'branches',
            'search',
            'departmentId',
            'branchId',
            'status'
        ));
    }

    public function create()
    {
        $departments = Department::all();
        $branches = Branch::where('is_active', true)->get();
        $shifts = Shift::where('is_active', true)->get();

        // Generate next employee code
        $count = Employee::count() + 1;
        $suggestedCode = 'EMP-' . date('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        return view('employees.create', compact('departments', 'branches', 'shifts', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:employee,manager,admin_hr,super_admin'],
            'employee_code' => ['required', 'string', 'max:30', 'unique:employees,employee_code'],
            'nip' => ['nullable', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:100'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'join_date' => ['nullable', 'date'],
            'employment_status' => ['required', 'in:tetap,kontrak,magang'],
            'gender' => ['required', 'in:L,P'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'annual_leave_quota' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'phone' => $validated['phone'] ?? null,
                'is_active' => true,
            ]);

            Employee::create([
                'user_id' => $user->id,
                'employee_code' => $validated['employee_code'],
                'nip' => $validated['nip'] ?? null,
                'position' => $validated['position'],
                'department_id' => $validated['department_id'] ?? null,
                'branch_id' => $validated['branch_id'] ?? null,
                'shift_id' => $validated['shift_id'] ?? null,
                'join_date' => $validated['join_date'] ?? now()->toDateString(),
                'employment_status' => $validated['employment_status'],
                'gender' => $validated['gender'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'annual_leave_quota' => $validated['annual_leave_quota'],
                'is_active' => true,
            ]);

            AuditLog::record('CREATE_EMPLOYEE', "Menambahkan karyawan baru: {$validated['name']} ({$validated['employee_code']})");
        });

        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['user', 'department', 'branch', 'shift']);

        $attendances = $employee->attendances()->latest('date')->take(20)->get();
        $leaves = $employee->leaves()->latest()->take(10)->get();
        $overtimes = $employee->overtimes()->latest()->take(10)->get();

        $totalPresent = $employee->attendances()->whereIn('status', ['present', 'late', 'wfh'])->count();
        $totalLate = $employee->attendances()->where('status', 'late')->count();

        return view('employees.show', compact('employee', 'attendances', 'leaves', 'overtimes', 'totalPresent', 'totalLate'));
    }

    public function edit(Employee $employee)
    {
        $employee->load('user');
        $departments = Department::all();
        $branches = Branch::where('is_active', true)->get();
        $shifts = Shift::where('is_active', true)->get();

        return view('employees.edit', compact('employee', 'departments', 'branches', 'shifts'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:employee,manager,admin_hr,super_admin'],
            'employee_code' => ['required', 'string', 'max:30', Rule::unique('employees', 'employee_code')->ignore($employee->id)],
            'nip' => ['nullable', 'string', 'max:50'],
            'position' => ['required', 'string', 'max:100'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'join_date' => ['nullable', 'date'],
            'employment_status' => ['required', 'in:tetap,kontrak,magang'],
            'gender' => ['required', 'in:L,P'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'annual_leave_quota' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        DB::transaction(function () use ($validated, $employee) {
            $userPayload = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'phone' => $validated['phone'] ?? null,
            ];

            if (!empty($validated['password'])) {
                $userPayload['password'] = Hash::make($validated['password']);
            }

            $employee->user->update($userPayload);

            $employee->update([
                'employee_code' => $validated['employee_code'],
                'nip' => $validated['nip'] ?? null,
                'position' => $validated['position'],
                'department_id' => $validated['department_id'] ?? null,
                'branch_id' => $validated['branch_id'] ?? null,
                'shift_id' => $validated['shift_id'] ?? null,
                'join_date' => $validated['join_date'] ?? $employee->join_date,
                'employment_status' => $validated['employment_status'],
                'gender' => $validated['gender'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'annual_leave_quota' => $validated['annual_leave_quota'],
            ]);

            AuditLog::record('UPDATE_EMPLOYEE', "Memperbarui data karyawan: {$validated['name']} ({$validated['employee_code']})");
        });

        return redirect()->route('employees.show', $employee)->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function toggleStatus(Employee $employee)
    {
        $newStatus = !$employee->is_active;
        $employee->update(['is_active' => $newStatus]);
        $employee->user->update(['is_active' => $newStatus]);

        $action = $newStatus ? 'mengaktifkan' : 'menonaktifkan';
        AuditLog::record('TOGGLE_STATUS', "Admin {$action} karyawan {$employee->user->name}");

        return back()->with('success', "Status karyawan {$employee->user->name} berhasil diubah.");
    }

    public function destroy(Employee $employee)
    {
        $name = $employee->user->name;
        $user = $employee->user;

        $employee->delete();
        $user->delete();

        AuditLog::record('DELETE_EMPLOYEE', "Menghapus karyawan {$name}");

        return redirect()->route('employees.index')->with('success', "Karyawan {$name} berhasil dihapus.");
    }
}
