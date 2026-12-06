<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Court;
use App\Models\MaintenanceSchedule;
use App\Models\OperatingHour;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function __construct(
        protected PricingService $pricingService
    ) {}

    public function getSlotsForCourtAndDate(Court $court, Carbon $date): array
    {
        $gor = $court->gor;
        $dayOfWeek = $date->dayOfWeek;
        $operatingHour = OperatingHour::where('gor_id', $gor->id)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if ($gor->status !== 'active' || $court->status !== 'active' || ($operatingHour && $operatingHour->is_closed)) {
            return [
                'is_open' => false,
                'reason' => $court->status !== 'active'
                    ? 'Lapangan sedang dalam status ' . $court->status . '.'
                    : 'GOR tutup pada hari tersebut.',
                'slots' => [],
            ];
        }

        $timeSlots = TimeSlot::where('gor_id', $gor->id)
            ->active()
            ->orderBy('start_time')
            ->get();

        $maintenances = MaintenanceSchedule::where('court_id', $court->id)
            ->whereDate('maintenance_date', $date->toDateString())
            ->active()
            ->get();

        $activeBookedDetails = BookingDetail::query()
            ->where('court_id', $court->id)
            ->whereDate('slot_date', $date->toDateString())
            ->whereIn('slot_status', [BookingDetail::SLOT_LOCKED, BookingDetail::SLOT_CONFIRMED])
            ->whereHas('booking', function ($q) {
                $q->whereIn('status', [
                    Booking::STATUS_CONFIRMED,
                    Booking::STATUS_CHECKED_IN,
                    Booking::STATUS_COMPLETED,
                ])->orWhere(function ($pendingQ) {
                    $pendingQ->where('status', Booking::STATUS_PENDING)
                        ->where(function ($dl) {
                            $dl->whereNull('payment_deadline')
                                ->orWhere('payment_deadline', '>', now());
                        });
                });
            })
            ->with('booking:id,status')
            ->get()
            ->keyBy('time_slot_id');

        $now = now();
        $isToday = $date->isToday();
        $isPastDate = $date->lt(today());

        $resultSlots = $timeSlots->map(function (TimeSlot $slot) use (
            $court,
            $date,
            $operatingHour,
            $maintenances,
            $activeBookedDetails,
            $now,
            $isToday,
            $isPastDate
        ) {
            if ($operatingHour && ($slot->start_time < $operatingHour->open_time || $slot->end_time > $operatingHour->close_time)) {
                return null;
            }

            $priceInfo = $this->pricingService->calculateSlotPrice($court, $date, $slot);

            $status = 'available';
            $statusLabel = 'Tersedia';

            if ($isPastDate || ($isToday && Carbon::parse($date->toDateString() . ' ' . $slot->start_time)->lte($now))) {
                $status = 'past';
                $statusLabel = 'Lewat';
            } elseif ($this->isSlotInMaintenance($slot, $maintenances)) {
                $status = 'maintenance';
                $statusLabel = 'Maintenance';
            } elseif ($activeBookedDetails->has($slot->id)) {
                $detail = $activeBookedDetails->get($slot->id);
                if ($detail->booking?->status === Booking::STATUS_PENDING) {
                    $status = 'pending';
                    $statusLabel = 'Menunggu Pembayaran';
                } else {
                    $status = 'booked';
                    $statusLabel = 'Terpesan';
                }
            }

            return [
                'id' => $slot->id,
                'label' => $slot->label,
                'start_time' => substr($slot->start_time, 0, 5),
                'end_time' => substr($slot->end_time, 0, 5),
                'is_peak_hour' => $slot->is_peak_hour,
                'status' => $status,
                'status_label' => $statusLabel,
                'is_selectable' => $status === 'available',
                'price' => $priceInfo['final_price'],
                'base_price' => $priceInfo['base_price'],
                'discount_amount' => $priceInfo['discount_amount'],
                'extra_fee' => $priceInfo['extra_fee'],
                'rule_name' => $priceInfo['rule_name'],
            ];
        })->filter()->values()->all();

        return [
            'is_open' => true,
            'reason' => null,
            'slots' => $resultSlots,
        ];
    }

    public function getCalendarEvents(
        ?int $gorId,
        ?int $sportCategoryId,
        ?int $courtId,
        Carbon $start,
        Carbon $end,
        bool $includeCustomerName = false
    ): array {
        $events = [];

        $detailsQuery = BookingDetail::query()
            ->whereBetween('slot_date', [$start->toDateString(), $end->toDateString()])
            ->whereIn('slot_status', [BookingDetail::SLOT_LOCKED, BookingDetail::SLOT_CONFIRMED])
            ->whereHas('booking', function ($q) use ($gorId) {
                if ($gorId) {
                    $q->where('gor_id', $gorId);
                }
                $q->whereIn('status', [
                    Booking::STATUS_CONFIRMED,
                    Booking::STATUS_CHECKED_IN,
                    Booking::STATUS_COMPLETED,
                ])->orWhere(function ($pendingQ) {
                    $pendingQ->where('status', Booking::STATUS_PENDING)
                        ->where(function ($dl) {
                            $dl->whereNull('payment_deadline')
                                ->orWhere('payment_deadline', '>', now());
                        });
                });
            })
            ->whereHas('court', function ($q) use ($gorId, $sportCategoryId, $courtId) {
                if ($gorId) {
                    $q->where('gor_id', $gorId);
                }
                if ($sportCategoryId) {
                    $q->where('sport_category_id', $sportCategoryId);
                }
                if ($courtId) {
                    $q->where('id', $courtId);
                }
            })
            ->with(['court.gor', 'court.sportCategory', 'booking']);

        foreach ($detailsQuery->get() as $detail) {
            $isPending = $detail->booking?->status === Booking::STATUS_PENDING;
            $title = $detail->court->name;
            if ($includeCustomerName && $detail->booking) {
                $title .= ' - ' . $detail->booking->customer_name;
            } else {
                $title .= $isPending ? ' (Menunggu Bayar)' : ' (Terpesan)';
            }

            $events[] = [
                'id' => 'booking-' . $detail->id,
                'title' => $title,
                'start' => $detail->slot_date->toDateString() . 'T' . $detail->start_time,
                'end' => $detail->slot_date->toDateString() . 'T' . $detail->end_time,
                'backgroundColor' => $isPending ? '#d97706' : '#2563eb',
                'borderColor' => $isPending ? '#b45309' : '#1d4ed8',
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'type' => $isPending ? 'pending' : 'confirmed',
                    'gor' => $detail->court->gor->name ?? '',
                    'sport' => $detail->court->sportCategory->name ?? '',
                    'court' => $detail->court->name,
                ],
            ];
        }

        $maintenanceQuery = MaintenanceSchedule::query()
            ->whereBetween('maintenance_date', [$start->toDateString(), $end->toDateString()])
            ->active()
            ->whereHas('court', function ($q) use ($gorId, $sportCategoryId, $courtId) {
                if ($gorId) {
                    $q->where('gor_id', $gorId);
                }
                if ($sportCategoryId) {
                    $q->where('sport_category_id', $sportCategoryId);
                }
                if ($courtId) {
                    $q->where('id', $courtId);
                }
            })
            ->with(['court.gor']);

        foreach ($maintenanceQuery->get() as $m) {
            $events[] = [
                'id' => 'maint-' . $m->id,
                'title' => $m->court->name . ' (Maintenance: ' . ucfirst(str_replace('_', ' ', $m->reason_type)) . ')',
                'start' => $m->maintenance_date->toDateString() . 'T' . $m->start_time,
                'end' => $m->maintenance_date->toDateString() . 'T' . $m->end_time,
                'backgroundColor' => '#64748b',
                'borderColor' => '#475569',
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'type' => 'maintenance',
                    'gor' => $m->court->gor->name ?? '',
                    'court' => $m->court->name,
                ],
            ];
        }

        return $events;
    }

    protected function isSlotInMaintenance(TimeSlot $slot, Collection $maintenances): bool
    {
        foreach ($maintenances as $m) {
            if ($slot->start_time < $m->end_time && $slot->end_time > $m->start_time) {
                return true;
            }
        }

        return false;
    }
}
