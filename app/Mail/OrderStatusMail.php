<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use SerializesModels;

    public Order $order;
    public string $oldStatus;

    public function __construct(Order $order, string $oldStatus)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
    }

    public function envelope(): Envelope
    {
        $statusMessages = [
            'processing' => 'Your Order is Being Prepared! 🍳',
            'completed' => 'Your Order is Ready! ✅',
            'delivered' => 'Order Delivered Successfully! 🎉',
            'cancelled' => 'Order Cancelled ❌',
            'pending' => 'Order Status Update',
        ];

        return new Envelope(
            subject: $statusMessages[$this->order->status] ?? 'Order Status Update - Feane Restaurant',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
