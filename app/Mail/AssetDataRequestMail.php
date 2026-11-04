<?php

namespace App\Mail;

use App\Models\AssetDataRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AssetDataRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AssetDataRequest $assetDataRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Request Data Aset untuk Diagnosis IT - Ticket #' . $this->assetDataRequest->ticket->ticket_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.asset-data-request',
            with: [
                'assetDataRequest' => $this->assetDataRequest,
                'ticket' => $this->assetDataRequest->ticket,
                'asset' => $this->assetDataRequest->asset,
                'requestedBy' => $this->assetDataRequest->requestedBy,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

