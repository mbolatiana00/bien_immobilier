<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Property;
use App\Models\PropertyRequest;

class ClientRequestDecisionMail extends Mailable
{
    use Queueable, SerializesModels;

    public PropertyRequest $propertyRequest;

    /**
     * Create a new message instance.
     */
    public function __construct(PropertyRequest $propertyRequest)
    {
        $this->propertyRequest = $propertyRequest;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {  $labels = [
        'visite_panifiee' => 'Visite panifiée',
        'dossier_valide'  => 'Dossier validé',
        'contrat_signe'   => 'Contrat signé',
        'refuse'          => 'Demande refusée'
    ];
        return new Envelope(
            
            subject: ($labels[$this->propertyRequest->status] ?? 'Mise à jour')
            . " — {$this->propertyRequest->property->title}",
        );
    }

    /**
     * Get the message content definition.
     */
 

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
