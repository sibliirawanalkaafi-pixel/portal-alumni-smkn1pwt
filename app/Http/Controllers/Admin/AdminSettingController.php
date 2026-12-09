<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SchoolSetting::allMap(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'school_npsn' => ['required', 'string', 'max:30'],
            'school_tagline' => ['required', 'string', 'max:255'],
            'school_address' => ['required', 'string', 'max:300'],
            'school_email' => ['required', 'email', 'max:150'],
            'school_phone' => ['required', 'string', 'max:50'],
            'service_hours' => ['required', 'string', 'max:100'],
            'principal_name' => ['required', 'string', 'max:150'],
            'hero_description' => ['required', 'string', 'max:500'],
        ]);

        SchoolSetting::setMany($validated);

        AuditLog::record($request->user()->id, 'school_settings.updated', SchoolSetting::class, null, [
            'school_name' => $validated['school_name'],
        ]);

        return back()->with('status', 'Pengaturan identitas & konten website sekolah berhasil disimpan.');
    }
}
