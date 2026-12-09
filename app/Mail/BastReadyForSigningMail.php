<?php

namespace App\Mail;

use App\Models\AssetBast;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BastReadyForSigningMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public AssetBast $bast,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "📋 Perlu Tanda Tangan: BAST {$this->bast->document_number}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $signLink = route('bast.sign-recipient-form', $this->bast);

        return new Content(
            markdown: 'emails.bast-ready-for-signing',
            with: [
                'recipient' => $this->bast->recipient,
                'bast' => $this->bast,
                'asset_name' => $this->bast->assetCodeRequest->asset_name,
                'sign_link' => $signLink,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
