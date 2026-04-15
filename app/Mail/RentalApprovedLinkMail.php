<?php

namespace App\Mail;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RentalApprovedLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public $rental;
    public $pdfUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(Rental $rental, string $pdfUrl)
    {
        $this->rental = $rental;
        $this->pdfUrl = $pdfUrl;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Peminjaman Disetujui')
                    ->view('emails.rentals.approved-link') // blade email
                    ->with([
                        'rental' => $this->rental,
                        'pdfUrl' => $this->pdfUrl,
                    ]);
    }
}
