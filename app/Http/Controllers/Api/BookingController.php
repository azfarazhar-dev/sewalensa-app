<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->query('year', date('Y'));
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Booking::with(['item', 'client'])
            ->where('booking_status', '!=', 'cancelled');

        if ($startDate && $endDate) {
            $query->where(function ($bookingQuery) use ($startDate, $endDate) {
                $bookingQuery
                    ->whereDate('start_date', '<=', $endDate)
                    ->whereDate('end_date', '>=', $startDate);
            });
        } elseif ($year) {
            $query->where(function ($bookingQuery) use ($year) {
                $bookingQuery
                    ->whereYear('start_date', $year)
                    ->orWhereYear('end_date', $year);
            });
        }

        $bookings = $query->get()->map(function (Booking $booking) {
            $booking->status = $booking->booking_status;
            return $booking;
        });

        return response()->json($bookings);
    }
}
