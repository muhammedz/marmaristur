<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Support\Collection;

class BookingsExport
{
    protected $bookings;

    public function __construct($bookings)
    {
        $this->bookings = $bookings;
    }

    public function export()
    {
        $filename = 'bookings_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'ID',
                'Tur Adı',
                'Müşteri Adı',
                'E-posta',
                'Telefon',
                'Ülke',
                'Otel',
                'Oda No',
                'Tur Tarihi',
                'Yetişkin',
                'Çocuk',
                'Toplam Fiyat',
                'Para Birimi',
                'Ödeme Yöntemi',
                'Ödeme Durumu',
                'Rezervasyon Durumu',
                'Notlar',
                'Oluşturma Tarihi'
            ], ';');

            foreach ($this->bookings as $booking) {
                fputcsv($file, [
                    $booking->id,
                    $booking->tour->translations->first()->name ?? '',
                    $booking->customer_name,
                    $booking->customer_email,
                    $booking->customer_phone,
                    $booking->customer_country,
                    $booking->hotel_name,
                    $booking->room_number,
                    $booking->booking_date,
                    $booking->number_of_adults,
                    $booking->number_of_children,
                    $booking->total_price,
                    $booking->currency,
                    $booking->payment_method,
                    $booking->payment_status,
                    $booking->booking_status,
                    $booking->notes,
                    $booking->created_at->format('Y-m-d H:i:s')
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
