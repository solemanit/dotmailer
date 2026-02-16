<?php
// app/Mail/CustomEmail.php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class CustomEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $bodyContent;
    public $recipientName;
    public $attachmentPaths;

    public function __construct($subject, $bodyContent, $recipientName = null, $attachmentPaths = [])
    {
        $this->subject = $subject;
        $this->bodyContent = $bodyContent;
        $this->recipientName = $recipientName;
        $this->attachmentPaths = is_array($attachmentPaths) ? $attachmentPaths : [];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.custom',
            with: [
                'bodyContent' => $this->bodyContent,
                'recipientName' => $this->recipientName,
            ],
        );
    }

    public function attachments(): array
    {
        $attachments = [];

        if (!empty($this->attachmentPaths)) {
            foreach ($this->attachmentPaths as $attachmentPath) {
                if (file_exists($attachmentPath)) {
                    $attachments[] = Attachment::fromPath($attachmentPath);
                }
            }
        }

        return $attachments;
    }
}
