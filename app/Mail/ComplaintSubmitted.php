<?php

namespace App\Mail;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ComplaintSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $complaint;
    public $supporting_file_url;
    public $supporting_image_url;

    /**
     * Create a new message instance.
     */
    public function __construct(Complaint $complaint)
    {
        $this->complaint = $complaint;

        // Generate full URLs if files exist
        $this->supporting_file_url = $complaint->supporting_file ? asset('storage/'.$complaint->supporting_file) : null;
        $this->supporting_image_url = $complaint->supporting_image ? asset('storage/'.$complaint->supporting_image) : null;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Complaint Submitted',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.complaint_submitted',
            with: [
                'complaint' => $this->complaint,
                'supporting_file_url' => $this->supporting_file_url,
                'supporting_image_url' => $this->supporting_image_url,
            ],
        );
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
