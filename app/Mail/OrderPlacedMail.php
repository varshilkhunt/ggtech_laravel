<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;

class OrderPlacedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function envelope(): Envelope
    {   
        return new Envelope(
            subject: 'Order Confirmation - Thank You!',
        );
    }

    public function content(): Content
    {
         return new Content(
            view: 'emails.order_placed',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
