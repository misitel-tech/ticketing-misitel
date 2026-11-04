<?php

namespace App\Mail;

use App\Models\AssetDataRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AssetDataCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AssetDataRequest $assetDataRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Data Aset Telah Lengkap - Ticket #' . $this->assetDataRequest->ticket->ticket_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.asset-data-completed',
            with: [
                'assetDataRequest' => $this->assetDataRequest,
                'ticket' => $this->assetDataRequest->ticket,
                'asset' => $this->assetDataRequest->asset,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
