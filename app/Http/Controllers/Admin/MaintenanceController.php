<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaintenanceRequest;
use App\Models\Court;
use App\Models\MaintenanceSchedule;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $gorIds = Auth::user()->assignedGorIds();

        $schedules = MaintenanceSchedule::with(['court.gor', 'creator'])
            ->whereHas('court', fn ($q) => $q->whereIn('gor_id', $gorIds))
            ->orderByDesc('maintenance_date')
            ->paginate(15);

        $courts = Court::with('gor')->whereIn('gor_id', $gorIds)->get();

        return view('admin.maintenance.index', compact('schedules', 'courts'));
    }

    public function store(StoreMaintenanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $court = Court::findOrFail($data['court_id']);
        $this->authorize('update', $court);

        $schedule = MaintenanceSchedule::create([
            'court_id' => $court->id,
            'maintenance_date' => $data['maintenance_date'],
            'start_time' => $data['start_time'] . ':00',
            'end_time' => $data['end_time'] . ':00',
            'reason_type' => $data['reason_type'],
            'description' => $data['description'] ?? null,
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        $this->activityLogService->log('maintenance.created', $schedule, "Jadwal maintenance dibuat untuk {$court->name} pada {$data['maintenance_date']}.");

        return back()->with('success', 'Jadwal maintenance berhasil ditambahkan dan slot otomatis diblokir.');
    }

    public function destroy(MaintenanceSchedule $maintenance): RedirectResponse
    {
        $this->authorize('update', $maintenance->court);
        $maintenance->delete();
        $this->activityLogService->log('maintenance.deleted', $maintenance, "Jadwal maintenance dihapus.");

        return back()->with('success', 'Jadwal maintenance berhasil dihapus.');
    }
}
