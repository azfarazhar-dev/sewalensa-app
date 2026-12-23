<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use RuntimeException;

class ReceiptController extends Controller
{
    public function generate(Booking $booking)
    {
        // Eager-load relations to avoid N+1 queries
        $booking->load(['client', 'item']);

        $fontCachePath = storage_path('fonts');
        File::ensureDirectoryExists($fontCachePath);

        if (! is_dir($fontCachePath) || ! is_writable($fontCachePath)) {
            throw new RuntimeException('The PDF font cache directory is not writable.');
        }

        $pdf = Pdf::loadView('pdf.receipt', compact('booking'))
            ->setPaper('a4', 'portrait');

        // Stream opens the PDF directly in the browser window
        return $pdf->stream("Receipt_Booking_{$booking->client->name}.pdf");
    }
}
