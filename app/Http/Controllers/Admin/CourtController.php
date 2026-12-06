<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourtRequest;
use App\Http\Requests\StorePricingRuleRequest;
use App\Models\Court;
use App\Models\Gor;
use App\Models\PricingHistory;
use App\Models\PricingRule;
use App\Models\SportCategory;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourtController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $gorIds = Auth::user()->assignedGorIds();
        $query = Court::with(['gor', 'sportCategory'])->whereIn('gor_id', $gorIds);

        if ($request->filled('gor_id')) {
            $query->where('gor_id', $request->integer('gor_id'));
        }
        if ($request->filled('sport_category_id')) {
            $query->where('sport_category_id', $request->integer('sport_category_id'));
        }

        $courts = $query->orderBy('gor_id')->orderBy('name')->paginate(15)->withQueryString();
        $gors = Gor::whereIn('id', $gorIds)->get();
        $categories = SportCategory::active()->get();

        return view('admin.courts.index', compact('courts', 'gors', 'categories'));
    }

    public function create(): View
    {
        $gorIds = Auth::user()->assignedGorIds();
        $gors = Gor::whereIn('id', $gorIds)->get();
        $categories = SportCategory::active()->get();

        return view('admin.courts.form', [
            'court' => new Court(),
            'gors' => $gors,
            'categories' => $categories,
        ]);
    }

    public function store(StoreCourtRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (! in_array((int) $data['gor_id'], Auth::user()->assignedGorIds(), true)) {
            abort(403);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courts', 'public');
        }

        unset($data['images']);
        $court = Court::create($data);
        $this->storeImages($request, $court);
        $this->activityLogService->log('court.created', $court, "Menambahkan lapangan {$court->name} ({$court->code}).");

        return redirect()->route('admin.courts.index')->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function edit(Court $court): View
    {
        $this->authorize('update', $court);
        $gorIds = Auth::user()->assignedGorIds();
        $gors = Gor::whereIn('id', $gorIds)->get();
        $categories = SportCategory::active()->get();

        return view('admin.courts.form', compact('court', 'gors', 'categories'));
    }

    public function update(StoreCourtRequest $request, Court $court): RedirectResponse
    {
        $this->authorize('update', $court);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courts', 'public');
        }

        unset($data['images']);
        $this->storeImages($request, $court);
        $oldPrice = $court->base_price;
        $court->update($data);

        if ((float) $oldPrice !== (float) $court->base_price) {
            PricingHistory::create([
                'court_id' => $court->id,
                'changed_by' => Auth::id(),
                'old_price' => $oldPrice,
                'new_price' => $court->base_price,
                'reason' => 'Perubahan tarif dasar lapangan',
            ]);
        }

        $this->activityLogService->log('court.updated', $court, "Memperbarui lapangan {$court->name}.");

        return redirect()->route('admin.courts.index')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Court $court): RedirectResponse
    {
        $this->authorize('delete', $court);
        $court->delete();
        $this->activityLogService->log('court.deleted', $court, "Menghapus lapangan {$court->name}.");

        return redirect()->route('admin.courts.index')->with('success', 'Data lapangan berhasil dihapus.');
    }

    protected function storeImages(Request $request, Court $court): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $order = (int) $court->images()->max('sort_order');
        $hasPrimary = $court->images()->where('is_primary', true)->exists();

        foreach ($request->file('images') as $file) {
            $court->images()->create([
                'path' => $file->store('courts', 'public'),
                'is_primary' => ! $hasPrimary,
                'sort_order' => ++$order,
            ]);
            $hasPrimary = true;
        }
    }

    public function destroyImage(\App\Models\FacilityImage $image): RedirectResponse
    {
        $this->authorize('update', $image->court);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Foto fasilitas berhasil dihapus.');
    }

    public function pricingIndex(Request $request): View
    {
        $gorIds = Auth::user()->assignedGorIds();
        $courts = Court::with(['gor', 'sportCategory', 'pricingRules'])
            ->whereIn('gor_id', $gorIds)
            ->get();

        $histories = PricingHistory::with(['court.gor', 'changedBy'])
            ->whereHas('court', fn ($q) => $q->whereIn('gor_id', $gorIds))
            ->latest()
            ->take(20)
            ->get();

        return view('admin.pricing.index', compact('courts', 'histories'));
    }

    public function storePricingRule(StorePricingRuleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $court = Court::findOrFail($data['court_id']);
        $this->authorize('update', $court);

        $rule = PricingRule::create([
            'court_id' => $court->id,
            'name' => $data['name'],
            'day_type' => $data['day_type'],
            'start_time' => $data['start_time'] ? $data['start_time'] . ':00' : null,
            'end_time' => $data['end_time'] ? $data['end_time'] . ':00' : null,
            'price_per_hour' => $data['price_per_hour'],
            'extra_fee' => $data['extra_fee'] ?? 0,
            'discount_percent' => $data['discount_percent'] ?? 0,
            'priority' => $data['priority'] ?? 1,
            'is_active' => true,
        ]);

        PricingHistory::create([
            'court_id' => $court->id,
            'pricing_rule_id' => $rule->id,
            'changed_by' => Auth::id(),
            'old_price' => $court->base_price,
            'new_price' => $rule->price_per_hour,
            'reason' => $data['reason'] ?? "Aturan tarif baru: {$rule->name}",
        ]);

        $this->activityLogService->log('pricing_rule.created', $rule, "Aturan tarif {$rule->name} ditambahkan untuk {$court->name}.");

        return back()->with('success', 'Aturan tarif sewa berhasil ditambahkan.');
    }

    public function deletePricingRule(PricingRule $pricingRule): RedirectResponse
    {
        $this->authorize('update', $pricingRule->court);
        $pricingRule->delete();

        return back()->with('success', 'Aturan tarif berhasil dihapus.');
    }
}
