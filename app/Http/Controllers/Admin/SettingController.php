<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $settings = Setting::orderBy('group')->orderBy('id')->get();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $inputs = $request->input('settings', []);
        foreach ($inputs as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }

        $this->activityLogService->log('settings.updated', null, 'Pengaturan website SIM-RAGA diperbarui.');

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }

    public function activityLogs(): View
    {
        $logs = ActivityLog::with('user')->latest()->paginate(25);

        return view('admin.activity-logs.index', compact('logs'));
    }
}
