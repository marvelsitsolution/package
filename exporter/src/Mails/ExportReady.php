<?php

namespace SaiAshirwadInformatia\Exporter\Mails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class ExportReady extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(public string $title, public string $filename, public int $count, public string $updated_subject = '')
    {

        if (!$this->updated_subject) {
            $this->subject = 'Export ready for ' . str($this->title)->headline() . ' Data';
        } else {
            $this->subject = $this->updated_subject;
        }
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        $signedUrl = URL::signedRoute('export.download', [
            'filename' => encrypt($this->filename)
        ]);
        return (new Content(
            markdown: 'exporter::emails.export-ready',
        ))->with('signedUrl', $signedUrl);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
