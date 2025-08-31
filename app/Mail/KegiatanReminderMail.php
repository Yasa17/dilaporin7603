<?php

namespace App\Mail;

use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KegiatanReminderMail extends Mailable
{

    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Kegiatan $kegiatan
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reminder: ' . $this->kegiatan->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.kegiatan-reminder',
        );
    }


}
