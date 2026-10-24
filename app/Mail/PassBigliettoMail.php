<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class PassBigliettoMail extends Mailable
{
    use Queueable, SerializesModels;

    public Ticket $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'NOISE CARTEL - Il tuo biglietto d\'ingresso',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-email',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('emails.ticket-pdf', ['ticket' => $this->ticket]);

        return [
            Attachment::fromData(fn () => $pdf->output(), 'Biglietto-NoiseCartel-' . $this->ticket->ticket_code . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
