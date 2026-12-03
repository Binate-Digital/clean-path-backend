<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donation $donation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New donation '.$this->donation->receipt_number.' — $'.number_format((float) $this->donation->amount, 2),
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'mail.donation-received',
        );
    }
}
