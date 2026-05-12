<?php

namespace App\Services;

use App\Models\Field;
use App\Models\PriceRate;
use Carbon\Carbon;

class PricingService
{
    public function calculatePrice($fieldId, $date, $startTime, $endTime)
    {
        $field = Field::findOrFail($fieldId);
        $dateObj = Carbon::parse($date);
        $dayType = $dateObj->isWeekend() ? 'weekend' : 'weekday';
        $start = Carbon::parse($startTime);
        $end = Carbon::parse($endTime);

        $rates = PriceRate::where('field_type', $field->type)
            ->where('day_type', $dayType)
            ->get();

        $totalPrice = 0;

        // Iterate through each minute of the booking to find the matching rate
        // This is a simple but effective way to handle multiple slots
        // For better performance, we could intersect time ranges
        
        $current = $start->copy();
        while ($current->lt($end)) {
            $currentTime = $current->toTimeString();
            
            // Find rate that covers this specific time
            $rate = $rates->first(function ($r) use ($currentTime) {
                return $currentTime >= $r->start_time && $currentTime < $r->end_time;
            });

            if ($rate) {
                // Add price for 1 minute (hourly_rate / 60)
                $totalPrice += $rate->hourly_rate / 60;
            } else {
                // If no rate is found, we might want a default or throw an error
                // For now, let's assume a default of 0 or handled by validation
            }

            $current->addMinute();
        }

        return round($totalPrice, 0);
    }
}
