<?php

namespace App\Mail;

use App\Models\FormData;
use App\Models\SiteSetting;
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
        return new Envelope(
            subject: 'New ' . $this->formLabel() . ' from ' . $this->submission->name,
            replyTo: filter_var($this->submission->email, FILTER_VALIDATE_EMAIL)
                ? [new Address($this->submission->email, (string) $this->submission->name)]
                : [],
        );
    }

    public function content(): Content
    {
        $settings = SiteSetting::first();

        return new Content(
            view: 'emails.form-submission',
            with: [
                'settings' => $settings,
                'companyName' => $settings?->company_name ?: config('app.name', 'Cariox'),
                'logoPath' => $this->logoPath($settings),
                'formLabel' => $this->formLabel(),
                'adminUrl' => $this->submission->id
                    ? route('admin.form_data.view', $this->submission->id)
                    : null,
            ],
        );
    }

    /**
     * Human-friendly name of the form, e.g. "contact enquiry", "brochure request".
     */
    protected function formLabel(): string
    {
        $source = strtolower((string) $this->submission->page_source);

        return match (true) {
            $source === 'contact' => 'contact enquiry',
            str_contains($source, 'brochure') => 'brochure request',
            str_contains($source, 'service') => 'service enquiry',
            str_contains($source, 'product') => 'product enquiry',
            default => 'enquiry',
        };
    }

    /**
     * Local path of the site logo, embedded in the email so it shows without
     * depending on remote images. Gmail and Outlook don't display SVG, so an
     * SVG logo falls back to the bundled PNG.
     */
    protected function logoPath(?SiteSetting $settings): ?string
    {
        $candidates = [];
        if ($settings?->logo) {
            $candidates[] = storage_path('app/public/' . $settings->logo);
        }
        $candidates[] = public_path('assets/images/logo.png');

        foreach ($candidates as $path) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (is_file($path) && in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp'], true)) {
                return $path;
            }
        }

        return null;
    }
}
