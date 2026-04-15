<?php

namespace App\Mail;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class RentalApprovedPDFMail extends Mailable
{
    use Queueable, SerializesModels;

    public $rental;

    public function __construct(Rental $rental)
    {
        $this->rental = $rental;
    }

    public function build()
    {
        // Generate PDF
        $pdf = Pdf::loadView('pdf.rental_approved', ['rental' => $this->rental]);

        return $this->subject('Peminjaman Disetujui')
                    ->view('emails.rentals.approved') // view isi email teks
                    ->attachData($pdf->output(), 'surat-peminjaman.pdf', [
                        'mime' => 'application/pdf'
                    ]);
    }
}
