<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\ReportExport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ScheduledReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly ReportExport $export) {}

    public function envelope(): Envelope
    {
        $label = $this->export->scheduledReport?->name ?? $this->export->report_type->getLabel();

        return new Envelope(subject: 'Scheduled report: '.$label);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.scheduled-report', with: ['export' => $this->export]);
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        if (! filled($this->export->file_path) || ! Storage::disk('local')->exists($this->export->file_path)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('local', $this->export->file_path)
                ->as('report.'.$this->export->format->extension()),
        ];
    }
}
