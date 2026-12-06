<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $announcements = Announcement::with('author')->latest()->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $ann = Announcement::create([
            'title' => $data['title'],
            'category' => $data['category'],
            'content' => $data['content'],
            'is_published' => $request->boolean('is_published', true),
            'published_at' => now(),
            'created_by' => Auth::id(),
        ]);

        $this->activityLogService->log('announcement.created', $ann, "Pengumuman '{$ann->title}' diterbitkan.");

        return back()->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
