<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusPendaftaranSantriMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $nama;
    public string $status;
    public string $pesan;
    public string $urlDashboard;

    public function __construct(string $nama, string $status, string $pesan, string $urlDashboard)
    {
        $this->nama = $nama;
        $this->status = $status;
        $this->pesan = $pesan;
        $this->urlDashboard = $urlDashboard;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan Status Pendaftaran Santri'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.status-pendaftaran-santri',
        );
    }
}
