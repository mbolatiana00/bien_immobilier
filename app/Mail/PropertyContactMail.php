<?php

namespace App\Mail;

use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PropertyContactMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Property $property,
        public string $senderName,
        public string $senderEmail,
        public string $messageBody
    )
    {

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $label = [
            'visite_panifiee' => 'Visite panifiée',
            'dossier_valide'  => 'Dossier validé',
            'contrat_signe'   => 'Contrat signé',
            'refuse'          => 'Demande refusée'
        ];

        return new Envelope(
            subject: 'Demande de  Contact ' . $this->property->title,
            replyTo: [
                new \Illuminate\Mail\Mailables\Address(
                    $this->senderEmail, 
                    $this->senderName),
            ]
            );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.property-contact',
            with: [
                'property' => $this->property,
                'senderName' => $this->senderName,
                'senderEmail' => $this->senderEmail,
                'messageBody' => $this->messageBody,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
