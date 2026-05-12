<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;

class BookingService
{
    /**
     * Check if a field is available for a given time slot.
     */
    public function isFieldAvailable($fieldId, $date, $startTime, $endTime)
    {
        $newStart = Carbon::parse($startTime)->toTimeString();
        $newEnd = Carbon::parse($endTime)->toTimeString();

        $overlapping = Booking::where('field_id', $fieldId)
            ->where('date', $date)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($newStart, $newEnd) {
                $query->where(function ($q) use ($newStart, $newEnd) {
                    $q->where('start_time', '<', $newEnd)
                      ->where('end_time', '>', $newStart);
                });
            })
            ->exists();

        return !$overlapping;
    }

    /**
     * Create a booking with validation and pricing.
     */
    public function createBooking(array $data)
    {
        $pricingService = new PricingService();

        if (!$this->isFieldAvailable($data['field_id'], $data['date'], $data['start_time'], $data['end_time'])) {
            throw new \Exception('The field is already booked for this time slot.');
        }

        $totalPrice = $pricingService->calculatePrice(
            $data['field_id'],
            $data['date'],
            $data['start_time'],
            $data['end_time']
        );

        return Booking::create(array_merge($data, [
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]));
    }
}
