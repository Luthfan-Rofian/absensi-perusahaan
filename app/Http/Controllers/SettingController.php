<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CompanySetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'company_name' => CompanySetting::get('company_name', 'PT Nusantara Solusindo Mandiri'),
            'company_email' => CompanySetting::get('company_email', 'hr@nusantara-tech.co.id'),
            'company_phone' => CompanySetting::get('company_phone', '021-5559876'),
            'company_address' => CompanySetting::get('company_address', 'Menara Kuningan Lt. 18, Jl. HR Rasuna Said, Jakarta Selatan'),
            'strict_gps' => CompanySetting::get('strict_gps', '1'),
            'require_photo' => CompanySetting::get('require_photo', '1'),
            'default_leave_quota' => CompanySetting::get('default_leave_quota', '12'),
        ];

        $auditLogs = AuditLog::with('user')->latest('created_at')->take(50)->get();

        return view('settings.index', compact('settings', 'auditLogs'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_email' => ['required', 'email'],
            'company_phone' => ['nullable', 'string', 'max:50'],
            'company_address' => ['nullable', 'string', 'max:500'],
            'strict_gps' => ['nullable'],
            'require_photo' => ['nullable'],
            'default_leave_quota' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        CompanySetting::set('company_name', $validated['company_name']);
        CompanySetting::set('company_email', $validated['company_email']);
        CompanySetting::set('company_phone', $validated['company_phone'] ?? '');
        CompanySetting::set('company_address', $validated['company_address'] ?? '');
        CompanySetting::set('strict_gps', $request->has('strict_gps') ? '1' : '0');
        CompanySetting::set('require_photo', $request->has('require_photo') ? '1' : '0');
        CompanySetting::set('default_leave_quota', $validated['default_leave_quota']);

        AuditLog::record('UPDATE_SETTINGS', 'Memperbarui pengaturan perusahaan.');

        return back()->with('success', 'Pengaturan perusahaan berhasil disimpan.');
    }
}
