<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Mail\FormSubmissionReceived;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use function Illuminate\Support\defer;

class FormData extends Model
{
    use SoftDeletes;

    protected $table = 'form_datas';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'product_name',
        'message',
        'page_source',
        'page_url',
    ];

    protected static function booted(): void
    {
        // Email every new website submission to the addresses set in Site Information.
        // Sent after the response so visitors aren't kept waiting on the mail server.
        static::created(function (FormData $submission) {
            defer(function () use ($submission) {
                $recipients = SiteSetting::first()?->notificationEmailList() ?? [];
                if ($recipients === []) {
                    return;
                }

                try {
                    Mail::to($recipients)->send(new FormSubmissionReceived($submission));
                } catch (\Throwable $e) {
                    Log::error('Form submission email failed', [
                        'form_data_id' => $submission->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            });
        });
    }
}
