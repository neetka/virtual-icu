<?php

namespace App\Mail;

use App\Models\VisitRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VisitRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public VisitRequest $visitRequest;

    public function __construct(VisitRequest $visitRequest)
    {
        $this->visitRequest = $visitRequest;
    }

    public function build()
    {
        return $this->subject('New ICU Visit Request Submitted')
            ->view('emails.visit-request-submitted')
            ->with([
                'visitRequest' => $this->visitRequest,
                'patient' => $this->visitRequest->patient,
                'family' => $this->visitRequest->familyMember,
                'doctor' => $this->visitRequest->patient->doctor,
            ]);
    }
}
