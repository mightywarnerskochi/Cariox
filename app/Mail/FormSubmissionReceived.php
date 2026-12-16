<?php

namespace App\Mail;

use App\Models\FormData;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class FormSubmissionReceived extends Mailable
{
    public function __construct(public FormData $submission)
    {
    }

    public function envelope(): Envelope
    {
        $source = str_replace('_', ' ', (string) $this->submission->page_source);

        return new Envelope(
            subject: 'New ' . ($source !== '' ? $source . ' ' : '') . 'enquiry from ' . $this->submission->name,
            replyTo: filter_var($this->submission->email, FILTER_VALIDATE_EMAIL)
                ? [new Address($this->submission->email, (string) $this->submission->name)]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.form-submission');
    }
}
