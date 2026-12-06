<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGorRequest;
use App\Models\Gor;
use App\Models\OperatingHour;
use App\Models\TimeSlot;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GorController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $gorIds = Auth::user()->assignedGorIds();
        $gors = Gor::whereIn('id', $gorIds)->withCount('courts')->get();

        return view('admin.gor.index', compact('gors'));
    }

    public function create(): View
    {
        $this->authorize('create', Gor::class);

        return view('admin.gor.form', ['gor' => new Gor()]);
    }

    public function store(StoreGorRequest $request): RedirectResponse
    {
        $this->authorize('create', Gor::class);
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('gors', 'public');
        }

        $gor = Gor::create($data);

        for ($day = 0; $day <= 6; $day++) {
            OperatingHour::create([
                'gor_id' => $gor->id,
                'day_of_week' => $day,
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'is_closed' => false,
            ]);
        }

        for ($hour = 8; $hour < 22; $hour++) {
            TimeSlot::create([
                'gor_id' => $gor->id,
                'start_time' => sprintf('%02d:00:00', $hour),
                'end_time' => sprintf('%02d:00:00', $hour + 1),
                'label' => sprintf('%02d.00 - %02d.00', $hour, $hour + 1),
                'is_peak_hour' => $hour >= 17,
                'is_active' => true,
            ]);
        }

        $this->activityLogService->log('gor.created', $gor, "Menambahkan GOR {$gor->name}.");

        return redirect()->route('admin.gor.index')->with('success', 'Data GOR berhasil ditambahkan.');
    }

    public function edit(Gor $gor): View
    {
        $this->authorize('update', $gor);
        $gor->load(['operatingHours', 'timeSlots']);

        return view('admin.gor.form', compact('gor'));
    }

    public function update(StoreGorRequest $request, Gor $gor): RedirectResponse
    {
        $this->authorize('update', $gor);
        $data = $request->validated();

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('gors', 'public');
        }

        $gor->update($data);
        $this->activityLogService->log('gor.updated', $gor, "Memperbarui GOR {$gor->name}.");

        return redirect()->route('admin.gor.index')->with('success', 'Data GOR berhasil diperbarui.');
    }

    public function destroy(Gor $gor): RedirectResponse
    {
        $this->authorize('delete', $gor);
        $gor->delete();
        $this->activityLogService->log('gor.deleted', $gor, "Menghapus GOR {$gor->name}.");

        return redirect()->route('admin.gor.index')->with('success', 'Data GOR berhasil dihapus.');
    }

    public function schedules(Request $request): View
    {
        $gorIds = Auth::user()->assignedGorIds();
        $gors = Gor::whereIn('id', $gorIds)->with(['operatingHours', 'timeSlots'])->get();
        $selectedGor = $request->filled('gor_id')
            ? $gors->firstWhere('id', $request->integer('gor_id'))
            : $gors->first();

        return view('admin.schedules.index', compact('gors', 'selectedGor'));
    }

    public function updateOperatingHours(Request $request, Gor $gor): RedirectResponse
    {
        $this->authorize('update', $gor);

        $hours = $request->input('hours', []);
        foreach ($hours as $day => $row) {
            OperatingHour::updateOrCreate(
                ['gor_id' => $gor->id, 'day_of_week' => (int) $day],
                [
                    'open_time' => $row['open_time'] ?? '08:00',
                    'close_time' => $row['close_time'] ?? '22:00',
                    'is_closed' => isset($row['is_closed']),
                ]
            );
        }

        $this->activityLogService->log('gor.operating_hours_updated', $gor, "Jam operasional {$gor->name} diperbarui.");

        return back()->with('success', 'Jam operasional berhasil disimpan.');
    }

    public function storeTimeSlot(Request $request, Gor $gor): RedirectResponse
    {
        $this->authorize('update', $gor);

        $data = $request->validate([
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'label' => ['nullable', 'string', 'max:50'],
            'is_peak_hour' => ['nullable', 'boolean'],
        ]);

        TimeSlot::updateOrCreate(
            [
                'gor_id' => $gor->id,
                'start_time' => $data['start_time'] . ':00',
                'end_time' => $data['end_time'] . ':00',
            ],
            [
                'label' => $data['label'] ?: str_replace(':', '.', $data['start_time']) . ' - ' . str_replace(':', '.', $data['end_time']),
                'is_peak_hour' => $request->boolean('is_peak_hour'),
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Slot waktu berhasil ditambahkan.');
    }

    public function toggleTimeSlot(TimeSlot $timeSlot): RedirectResponse
    {
        $this->authorize('update', $timeSlot->gor);
        $timeSlot->update(['is_active' => ! $timeSlot->is_active]);

        return back()->with('success', 'Status slot waktu diperbarui.');
    }
}
