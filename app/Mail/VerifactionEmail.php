<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class VerifactionEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */


    public $email;
    public $code;

    public function __construct( $email,$code)
    {

        $this->email =  $email;
        $this->code = $code;

    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->subject('Verifaction Email')
                    ->view('emails.verify'); // Create a corresponding view file in resources/views/emails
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
