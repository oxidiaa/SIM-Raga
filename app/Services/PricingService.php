<?php

namespace App\Services;

use App\Models\Court;
use App\Models\PricingRule;
use App\Models\TimeSlot;
use Carbon\Carbon;

class PricingService
{
    public function calculateSlotPrice(Court $court, Carbon $date, TimeSlot $slot): array
    {
        $isWeekend = $date->isWeekend();
        $dayType = $isWeekend ? 'weekend' : 'weekday';

        $rules = PricingRule::where('court_id', $court->id)
            ->active()
            ->whereIn('day_type', [$dayType, 'all'])
            ->orderByDesc('priority')
            ->get();

        $matchedRule = $rules->first(function (PricingRule $rule) use ($slot) {
            if (! $rule->start_time || ! $rule->end_time) {
                return true;
            }

            return $slot->start_time >= $rule->start_time && $slot->end_time <= $rule->end_time;
        });

        $basePrice = $matchedRule ? (float) $matchedRule->price_per_hour : (float) $court->base_price;
        $discountPercent = $matchedRule ? (float) $matchedRule->discount_percent : 0.0;
        $extraFee = $matchedRule ? (float) $matchedRule->extra_fee : 0.0;

        $discountAmount = round($basePrice * ($discountPercent / 100), 2);
        $finalPrice = max(0, $basePrice - $discountAmount + $extraFee);

        return [
            'base_price' => $basePrice,
            'discount_amount' => $discountAmount,
            'extra_fee' => $extraFee,
            'final_price' => $finalPrice,
            'rule_name' => $matchedRule?->name ?? 'Tarif Dasar',
        ];
    }

    public function calculateMultipleSlots(Court $court, Carbon $date, iterable $slots): array
    {
        $subtotal = 0.0;
        $discountTotal = 0.0;
        $extraFeeTotal = 0.0;
        $grandTotal = 0.0;
        $breakdown = [];

        foreach ($slots as $slot) {
            $calc = $this->calculateSlotPrice($court, $date, $slot);
            $subtotal += $calc['base_price'];
            $discountTotal += $calc['discount_amount'];
            $extraFeeTotal += $calc['extra_fee'];
            $grandTotal += $calc['final_price'];
            $breakdown[$slot->id] = $calc;
        }

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discountTotal,
            'extra_fee_amount' => $extraFeeTotal,
            'total_amount' => $grandTotal,
            'breakdown' => $breakdown,
        ];
    }
}
