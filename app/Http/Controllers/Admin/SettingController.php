<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\OfficeSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $setting = OfficeSetting::current();

        return view('admin.pengaturan.index', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'work_start' => ['required', 'date_format:H:i'],
            'late_limit' => ['required', 'date_format:H:i'],
            'work_end' => ['required', 'date_format:H:i'],
            'working_days' => ['required', 'array', 'min:1'],
            'working_days.*' => ['integer', 'between:1,7'],
            'office_lat' => ['required', 'numeric', 'between:-90,90'],
            'office_lng' => ['required', 'numeric', 'between:-180,180'],
            'radius_meter' => ['required', 'integer', 'min:10', 'max:10000'],
            'require_location' => ['nullable', 'boolean'],
        ]);

        $setting = OfficeSetting::current();
        $setting->update([
            'work_start' => $validated['work_start'].':00',
            'late_limit' => $validated['late_limit'].':00',
            'work_end' => $validated['work_end'].':00',
            'working_days' => array_map('intval', $validated['working_days']),
            'office_lat' => $validated['office_lat'],
            'office_lng' => $validated['office_lng'],
            'radius_meter' => $validated['radius_meter'],
            'require_location' => $request->boolean('require_location'),
        ]);

        ActivityLog::record($request->user()->id, 'settings_updated', 'Memperbarui pengaturan jam kerja, hari kerja, dan lokasi kantor.');

        return redirect()->route('admin.pengaturan.index')->with('success', 'Pengaturan kantor berhasil disimpan.');
    }
}
