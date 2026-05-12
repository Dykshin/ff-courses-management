<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Field;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $bookings = Booking::with(['customer', 'field'])->orderBy('date', 'desc')->paginate(15);
        $customers = Customer::orderBy('name')->get();
        $fields = Field::where('status', 'active')->orderBy('name')->get();
        return view('bookings.index', compact('bookings', 'customers', 'fields'));
    }

    public function create()
    {
        $customers = Customer::all();
        $fields = Field::where('status', 'active')->get();
        return view('bookings.create', compact('customers', 'fields'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'field_id' => 'required|exists:fields,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):(00|30)$/'],
            'end_time' => ['required', 'after:start_time', 'regex:/^([01][0-9]|2[0-3]):(00|30|59)$/'],
        ]);

        $start = \Carbon\Carbon::parse($validated['start_time']);
        $end = \Carbon\Carbon::parse($validated['end_time']);
        if ($end->diffInMinutes($start) >= 60) {
            return back()->withInput()->with('error', 'Thời gian đặt sân tối thiểu là 1 tiếng.');
        }

        try {
            $this->bookingService->createBooking($validated);
            return redirect()->route('bookings.index')->with('success', 'Đã đặt sân thành công.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Booking $booking)
    {
        return view('bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,paid,completed,cancelled',
        ]);

        $booking->update($validated);

        // Logic for total_spent update if paid
        if ($validated['status'] === 'paid' || $validated['status'] === 'completed') {
             $customer = $booking->customer;
             $customer->increment('total_spent', $booking->total_price);
        }

        return back()->with('success', 'Đã cập nhật trạng thái đặt sân.');
    }

    public function calculatePrice(Request $request)
    {
        $validated = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'date' => 'required|date',
            'start_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):(00|30)$/'],
            'end_time' => ['required', 'after:start_time', 'regex:/^([01][0-9]|2[0-3]):(00|30|59)$/'],
        ]);

        $start = \Carbon\Carbon::parse($validated['start_time']);
        $end = \Carbon\Carbon::parse($validated['end_time']);
        if ($end->diffInMinutes($start) >= 60) {
            return response()->json(['error' => 'Tối thiểu 1 tiếng'], 422);
        }

        $pricingService = app(\App\Services\PricingService::class);
        $price = $pricingService->calculatePrice(
            $validated['field_id'],
            $validated['date'],
            $validated['start_time'],
            $validated['end_time']
        );

        return response()->json(['price' => $price]);
    }

    public function events()
    {
        $bookings = Booking::with(['customer', 'field'])
            ->where('status', '!=', 'cancelled')
            ->get();

        $events = $bookings->map(function ($booking) {
            $color = match($booking->status) {
                'pending' => '#f59e0b', // Amber
                'confirmed' => '#4f46e5', // Indigo
                'paid', 'completed' => '#10b981', // Emerald
                default => '#9ca3af'
            };

            return [
                'id' => $booking->id,
                'title' => $booking->customer->name . " (" . $booking->field->name . ")",
                'start' => $booking->date . 'T' . $booking->start_time,
                'end' => $booking->date . 'T' . $booking->end_time,
                'color' => $color,
                'url' => route('bookings.show', $booking),
                'extendedProps' => [
                    'customer' => $booking->customer->name,
                    'phone' => $booking->customer->phone,
                    'field' => $booking->field->name,
                    'type' => $booking->field->type,
                    'status' => $booking->status,
                    'price' => number_format($booking->total_price, 0, ',', '.') . ' ₫',
                    'date' => \Carbon\Carbon::parse($booking->date)->format('d/m/Y'),
                    'time' => \Carbon\Carbon::parse($booking->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($booking->end_time)->format('H:i')
                ]
            ];
        });

        return response()->json($events);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Đã xóa lịch đặt sân.');
    }
}
