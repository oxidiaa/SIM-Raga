<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SportCategoryController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $categories = SportCategory::withCount('courts')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);

        $cat = SportCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'icon' => $data['icon'] ?? Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);

        $this->activityLogService->log('sport_category.created', $cat, "Menambahkan kategori {$cat->name}.");

        return back()->with('success', 'Kategori olahraga berhasil ditambahkan.');
    }

    public function update(Request $request, SportCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->activityLogService->log('sport_category.updated', $category, "Memperbarui kategori {$category->name}.");

        return back()->with('success', 'Kategori olahraga berhasil diperbarui.');
    }

    public function destroy(SportCategory $category): RedirectResponse
    {
        if ($category->courts()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih memiliki lapangan aktif.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori olahraga berhasil dihapus.');
    }
}
