<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingStatusMail extends Mailable
{
    use SerializesModels;

    public Booking $booking;
    public string $oldStatus;

    public function __construct(Booking $booking, string $oldStatus)
    {
        $this->booking = $booking;
        $this->oldStatus = $oldStatus;
    }

    public function envelope(): Envelope
    {
        $statusMessages = [
            'confirmed' => 'Table Booking Confirmed! ✅',
            'cancelled' => 'Table Booking Cancelled ❌',
            'pending' => 'Booking Status Update',
        ];

        return new Envelope(
            subject: $statusMessages[$this->booking->status] ?? 'Booking Status Update - Feane Restaurant',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-status',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
