<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BookingsReportExport;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Gor;
use App\Models\SportCategory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $this->filteredQuery($request)->get();
        $gorIds = Auth::user()->assignedGorIds();

        $summary = [
            'total_bookings' => $bookings->count(),
            'confirmed_bookings' => $bookings->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN, Booking::STATUS_COMPLETED])->count(),
            'cancelled_bookings' => $bookings->whereIn('status', [Booking::STATUS_CANCELLED, Booking::STATUS_EXPIRED])->count(),
            'total_revenue' => $bookings->filter(fn ($b) => $b->latestPayment?->status === 'paid')->sum('total_amount'),
        ];

        $sportBreakdown = DB::table('booking_details')
            ->join('bookings', 'booking_details.booking_id', '=', 'bookings.id')
            ->join('courts', 'booking_details.court_id', '=', 'courts.id')
            ->join('sport_categories', 'courts.sport_category_id', '=', 'sport_categories.id')
            ->whereIn('bookings.gor_id', $gorIds)
            ->when($request->filled('start_date'), fn ($q) => $q->whereDate('bookings.booking_date', '>=', $request->input('start_date')))
            ->when($request->filled('end_date'), fn ($q) => $q->whereDate('bookings.booking_date', '<=', $request->input('end_date')))
            ->select('sport_categories.name', DB::raw('COUNT(*) as total_slots'), DB::raw('SUM(booking_details.price) as total_amount'))
            ->groupBy('sport_categories.name')
            ->get();

        $gors = Gor::whereIn('id', $gorIds)->get();
        $categories = SportCategory::active()->get();

        return view('admin.reports.index', compact('bookings', 'summary', 'sportBreakdown', 'gors', 'categories'));
    }

    public function exportPdf(Request $request)
    {
        $bookings = $this->filteredQuery($request)->get();
        $pdf = Pdf::loadView('pdf.report', [
            'bookings' => $bookings,
            'startDate' => $request->input('start_date'),
            'endDate' => $request->input('end_date'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-SIM-RAGA-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $bookings = $this->filteredQuery($request)->get();

        return Excel::download(
            new BookingsReportExport($bookings),
            'Laporan-SIM-RAGA-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    protected function filteredQuery(Request $request)
    {
        $gorIds = Auth::user()->assignedGorIds();

        return Booking::with(['gor', 'details.court.sportCategory', 'latestPayment'])
            ->whereIn('gor_id', $gorIds)
            ->when($request->filled('gor_id'), fn ($q) => $q->where('gor_id', $request->integer('gor_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('sport_category_id'), function ($q) use ($request) {
                $q->whereHas('details.court', fn ($cq) => $cq->where('sport_category_id', $request->integer('sport_category_id')));
            })
            ->when($request->filled('start_date'), fn ($q) => $q->whereDate('booking_date', '>=', $request->input('start_date')))
            ->when($request->filled('end_date'), fn ($q) => $q->whereDate('booking_date', '<=', $request->input('end_date')))
            ->orderByDesc('booking_date');
    }
}
