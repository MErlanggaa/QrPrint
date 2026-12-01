<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationTicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public Participant $participant;
    public Event $event;

    /**
     * Create a new message instance.
     */
    public function __construct(Participant $participant, Event $event)
    {
        $this->participant = $participant;
        $this->event = $event;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $tpl = $this->event->resolved_email_template;
        $subject = str_replace(
            ['{name}', '{event}', '{ticket_code}'],
            [$this->participant->name, $this->event->title, $this->participant->ticket_code],
            $tpl['subject'] ?? ('E-Tiket & Barcode Registrasi ' . $this->event->title . ' - ' . $this->participant->name)
        );

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket_registration',
            text: 'emails.ticket_registration_plain',
            with: [
                'participant' => $this->participant,
                'event' => $this->event,
                'template' => $this->event->resolved_email_template,
                'qrUrl' => 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&margin=10&data=' . urlencode($this->participant->ticket_code),
                'ticketUrl' => route('public.ticket', [
                    'slug' => $this->event->slug,
                    'ticket_code' => $this->participant->ticket_code
                ]),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
