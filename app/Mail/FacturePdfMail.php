<?php

namespace App\Mail;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FacturePdfMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Commande $commande,
        public string $cheminAbsoluPdf
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre facture QTL n°' . $this->commande->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.facture',
            with: ['commande' => $this->commande],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->cheminAbsoluPdf)
                ->as('facture-' . $this->commande->id . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
