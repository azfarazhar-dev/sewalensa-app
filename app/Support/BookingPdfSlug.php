<?php

namespace App\Support;

use App\Models\Booking;
use Illuminate\Support\Str;

class BookingPdfSlug
{
    public static function for(Booking $booking): string
    {
        return Str::slug(($booking->client?->name ?? 'client').'-'.$booking->getKey());
    }

    public static function resolve(string $slug): Booking
    {
        if (ctype_digit($slug)) {
            return Booking::query()
                ->with(['client', 'item'])
                ->findOrFail((int) $slug);
        }

        if (! preg_match('/-(\d+)$/', $slug, $matches)) {
            abort(404);
        }

        $booking = Booking::query()
            ->with(['client', 'item'])
            ->findOrFail((int) $matches[1]);

        abort_unless(self::for($booking) === $slug, 404);

        return $booking;
    }
}
