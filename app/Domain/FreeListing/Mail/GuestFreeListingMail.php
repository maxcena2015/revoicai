<?php

namespace App\Domain\FreeListing\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GuestFreeListingMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var string
     */
    public $from_email;

    /**
     * @var string
     */
    public $content;

    /**
     * Create a new message instance.
     *
     * @param  string  $from_email
     * @param  string  $content
     * @return void
     */
    public function __construct($from_email, $content)
    {
        $this->from_email = $from_email;
        $this->content = $content;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from($this->from_email)
            ->markdown(
                'emails.guest-free-listing', [
                    'content' => $this->content,
                ]
            )
            ->subject(__('email/freeListing.emailSubject'));
    }
}
