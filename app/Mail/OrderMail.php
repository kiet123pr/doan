<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $items;
    public $total;
    public $user;

    public function __construct($items, $total, $user)
    {
        $this->items = $items;
        $this->total = $total;
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('LUMIERE - Order confirmation')
            ->view('mail.order-mail');
    }
}