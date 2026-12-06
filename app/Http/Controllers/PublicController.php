<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Gor;
use App\Models\SportCategory;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    public function index(): View
    {
        $gors = Gor::orderBy('code')
            ->withCount(['courts' => fn ($q) => $q->active()])
            ->with(['courts' => fn ($q) => $q->active()->with('sportCategory')])
            ->get();

        $categories = SportCategory::active()
            ->whereHas('courts', fn ($q) => $q->active())
            ->withCount(['courts' => fn ($q) => $q->active()])
            ->get();

        $popularCourts = Court::active()
            ->with(['gor', 'sportCategory'])
            ->with('images')
            ->withCount('bookingDetails')
            ->orderByDesc('booking_details_count')
            ->take(6)
            ->get();

        $announcements = Announcement::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $stats = [
            'total_gor' => Gor::count(),
            'total_categories' => SportCategory::active()->whereHas('courts', fn ($q) => $q->active())->count(),
            'total_courts' => Court::active()->count(),
            'total_bookings' => Booking::count(),
        ];

        return view('public.home', compact('gors', 'categories', 'popularCourts', 'announcements', 'stats'));
    }

    public function gors(): View
    {
        $gors = Gor::orderBy('code')
            ->withCount(['courts' => fn ($q) => $q->active()])
            ->with(['courts.sportCategory', 'operatingHours'])
            ->get();

        return view('public.gors.index', compact('gors'));
    }

    public function gorDetail(Gor $gor): View
    {
        $gor->load([
            'courts' => fn ($q) => $q->with(['sportCategory', 'pricingRules' => fn ($pr) => $pr->active()]),
            'operatingHours',
            'reviews' => fn ($q) => $q->where('is_visible', true)->with('user')->latest()->take(6),
        ]);

        $categories = SportCategory::active()->get();

        return view('public.gors.show', compact('gor', 'categories'));
    }

    public function facilities(Request $request): View
    {
        $query = Court::active()->with(['gor.operatingHours', 'sportCategory', 'images']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%")
                    ->orWhere('floor_type', 'like', "%{$q}%")
                    ->orWhereHas('gor', fn ($g) => $g->where('name', 'like', "%{$q}%")->orWhere('address', 'like', "%{$q}%"))
                    ->orWhereHas('sportCategory', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }
        if ($request->filled('gor_id')) {
            $query->where('gor_id', $request->integer('gor_id'));
        }
        if ($request->filled('category_id')) {
            $query->where('sport_category_id', $request->integer('category_id'));
        }

        $courts = $query->orderBy('gor_id')->orderBy('sport_category_id')->paginate(12)->withQueryString();
        $gors = Gor::active()->withCount(['courts' => fn ($q) => $q->active()])->get();
        $categories = SportCategory::active()
            ->whereHas('courts', fn ($q) => $q->active())
            ->withCount(['courts' => fn ($q) => $q->active()])->get();

        return view('public.facilities', compact('courts', 'gors', 'categories'));
    }

    public function calendar(): View
    {
        $gors = Gor::active()->get();
        $categories = SportCategory::active()->get();
        $courts = Court::active()->with('gor')->get();

        return view('public.calendar', compact('gors', 'categories', 'courts'));
    }

    public function calendarEvents(Request $request): JsonResponse
    {
        $start = Carbon::parse($request->input('start', now()->startOfMonth()->toDateString()));
        $end = Carbon::parse($request->input('end', now()->endOfMonth()->toDateString()));

        $events = $this->availabilityService->getCalendarEvents(
            $request->filled('gor_id') ? $request->integer('gor_id') : null,
            $request->filled('sport_category_id') ? $request->integer('sport_category_id') : null,
            $request->filled('court_id') ? $request->integer('court_id') : null,
            $start,
            $end,
            false
        );

        return response()->json($events);
    }

    public function announcements(): View
    {
        $announcements = Announcement::published()->latest('published_at')->paginate(9);

        return view('public.announcements', compact('announcements'));
    }
}
