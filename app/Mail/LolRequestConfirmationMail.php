<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\LolRequest;

class LolRequestConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lolRequest;
    public $firstGuest;

    public function __construct(LolRequest $lolRequest)
    {
        $this->lolRequest = $lolRequest;
        $this->firstGuest = $lolRequest->LolRequestGuests->first();
    }

    public function build()
    {
        return $this->subject('LOI Request Confirmation')
            ->view('emails.lol_request_confirmation');
    }
}
