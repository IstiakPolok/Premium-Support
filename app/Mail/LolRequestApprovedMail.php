<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\LolRequest;

class LolRequestApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lolRequest;
    protected $guestPdf;
    protected $itineraryPdf;
    protected $undertakingPdf;
    protected $moneyReceptPdf;

    /**
     * Create a new message instance.
     *
     * @param LolRequest $lolRequest
     * @param string $guestPdf
     * @param string|null $itineraryPdf
     * @param string|null $undertakingPdf
     * @param string|null $moneyReceptPdf
     */
    public function __construct($lolRequest, $guestPdf, $itineraryPdf = null, $undertakingPdf = null, $moneyReceptPdf = null)
    {
        $this->lolRequest = $lolRequest;
        $this->guestPdf = $guestPdf;
        $this->itineraryPdf = $itineraryPdf;
        $this->undertakingPdf = $undertakingPdf;
        $this->moneyReceptPdf = $moneyReceptPdf;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->subject('LOI Request Approved')
            ->view('emails.lol_approved')
            ->attachData($this->guestPdf, 'guest-info.pdf', [
                'mime' => 'application/pdf',
            ]);

        if ($this->itineraryPdf) {
            $email->attachData($this->itineraryPdf, 'itinerary.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        if ($this->undertakingPdf) {
            $email->attachData($this->undertakingPdf, 'undertaking.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        if ($this->moneyReceptPdf) {
            $email->attachData($this->moneyReceptPdf, 'money-receipt.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        return $email;
    }
}
