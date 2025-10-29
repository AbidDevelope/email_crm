<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use App\Models\Lead;

class FollowUpEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
     
     protected $lead;
     protected $subjectLine;
     protected $bodyContent;
     protected $attachment;
     protected $messageId;
     
    public function __construct($lead, $subjectLine, $bodyContent, $attachment = null)
    {
        $this->attachment = $attachment;
        $this->lead = $lead;
        $this->subjectLine = $subjectLine;
        $this->bodyContent = $bodyContent;
        
       if ($lead->message_id) {
            $this->messageId = $lead->message_id;
        } else {
            $this->messageId = "lead-{$lead->id}@technotipsolutions.com";
            $lead->message_id = $this->messageId;
            $lead->save();
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $status = $this->lead->status == 'abstract' ? 'Abstract' : 'Registration';
        $formattedDate = \Carbon\Carbon::parse($this->lead->last_followup_sent_at)->format('d M Y');
    
        return new Envelope(
             subject: "Your Followup is Pending",
        );
    }
    
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'users.mail.followup',
            with: [
                'bodyContent' => $this->bodyContent,
                'lead' => $this->lead,
                'subjectLine' => $this->subjectLine,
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
        $attachments = [];

        if ($this->attachment) {
            $filePath = public_path('templates/attachments/' . $this->attachment);

            if (file_exists($filePath)) {
                $attachments[] = Attachment::fromPath($filePath);
            }
        }

        return $attachments;
    }
    
   public function headers(): \Illuminate\Mail\Mailables\Headers
    {
        return new \Illuminate\Mail\Mailables\Headers(
            messageId: $this->messageId,
            references: [$this->messageId],
            text: [
                'In-Reply-To' => $this->messageId
            ]
        );
    }

}
