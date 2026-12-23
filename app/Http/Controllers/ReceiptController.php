<?php

namespace App\Http\Controllers;

use App\Support\BookingPdfSlug;
use App\Support\DompdfFontCache;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function generate(string $bookingSlug)
    {
        $booking = BookingPdfSlug::resolve($bookingSlug);

        $fontCachePath = DompdfFontCache::path();

        $pdf = Pdf::loadView('pdf.receipt', compact('booking'))
            ->setOption('fontDir', $fontCachePath)
            ->setOption('fontCache', $fontCachePath)
            ->setPaper('a4', 'portrait');

        // Stream opens the PDF directly in the browser window
        return $pdf->stream('Receipt_'.BookingPdfSlug::for($booking).'.pdf');
    }
}
