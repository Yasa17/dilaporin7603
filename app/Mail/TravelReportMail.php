<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class TravelReportMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * [
     *   'subject'       => string,
     *   'application'   => \App\Models\SuratPernyataan, // kamu pakai model ini di controller
     *   'customMessage' => ?string,
     *   'senderName'    => ?string,
     * ]
     */
    public array $emailData;

    public function __construct(array $emailData)
    {
        $this->emailData = $emailData;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailData['subject'] ?? 'Travel Report Mail'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.travel-report',
            with: [
                'application' => $this->emailData['application'],
                'customMessage' => $this->emailData['customMessage'] ?? null,
                'senderName' => $this->emailData['senderName'] ?? null,
            ]
        );
    }

    public function attachments(): array
    {
        $app = $this->emailData['application'];
        $attachments = [];

        $DOCX_MIME = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        $disk = 'public'; // karena file di storage/app/public/...

        $usernameSafe = str_replace(' ', '_', $app->user->name ?? 'User');

        // Normalisasi: ubah path absolut/ber-prefix menjadi relatif terhadap disk 'public'
        $normalizePublicPath = function (?string $path): ?string {
            if (!$path)
                return null;
            // Contoh yang sering terjadi:
            // 'storage/app/public/sppd/file.docx' -> 'sppd/file.docx'
            // 'app/public/sppd/file.docx'         -> 'sppd/file.docx'
            // 'public/sppd/file.docx'             -> 'sppd/file.docx'
            // '/full/abs/path/..../storage/app/public/sppd/file.docx' -> 'sppd/file.docx'
            $patterns = [
                '#^/?storage/app/public/#i',
                '#^/?app/public/#i',
                '#^/?public/#i',
            ];
            $normalized = $path;
            foreach ($patterns as $p) {
                $normalized = preg_replace($p, '', $normalized, 1);
            }
            return ltrim($normalized, '/');
        };

        $spRel = $normalizePublicPath($app->sp_path ?? null);
        $sppdRel = $normalizePublicPath(optional($app->sppd)->sppd_path ?? null);

        // SP (DOCX)
        if ($spRel && Storage::disk($disk)->exists($spRel)) {
            $attachments[] = Attachment::fromStorageDisk($disk, $spRel)
                ->as("SP_{$usernameSafe}.docx")
                ->withMime($DOCX_MIME);
        } elseif (!empty($app->sp_path) && is_file($app->sp_path)) {
            // fallback kalau ternyata disimpan absolute path
            $attachments[] = Attachment::fromPath($app->sp_path)
                ->as("SP_{$usernameSafe}.docx")
                ->withMime($DOCX_MIME);
        }

        // SPPD (DOCX)
        if ($sppdRel && Storage::disk($disk)->exists($sppdRel)) {
            $attachments[] = Attachment::fromStorageDisk($disk, $sppdRel)
                ->as("SPPD_{$usernameSafe}.docx")
                ->withMime($DOCX_MIME);
        } elseif (!empty(optional($app->sppd)->sppd_path) && is_file($app->sppd->sppd_path)) {
            $attachments[] = Attachment::fromPath($app->sppd->sppd_path)
                ->as("SPPD_{$usernameSafe}.docx")
                ->withMime($DOCX_MIME);
        }

        return $attachments;
    }
}
