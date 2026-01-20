<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        $locale = $this->booking->language->code ?? 'tr';
        
        return $this->subject('Rezervasyon Onayı - Marmaris Tours')
                    ->view('emails.booking-confirmation')
                    ->with([
                        'booking' => $this->booking,
                        'locale' => $locale
                    ]);
    }
}
