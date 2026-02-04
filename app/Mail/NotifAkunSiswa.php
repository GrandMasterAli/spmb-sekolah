<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifAkunSiswa extends Mailable
{
    use Queueable, SerializesModels;

    // Nama variabel harus konsisten, kita gunakan $pendaftar
    public $pendaftar;

    /**
     * Create a new message instance.
     */
    public function __construct($pendaftar)
    {
        $this->pendaftar = $pendaftar;
    }

    /**
     * Get the message envelope (Subjek Email).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Informasi Akun Pendaftaran Siswa Baru',
        );
    }

    /**
     * Get the message content definition (Template Blade).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notif-akun-siswa', // Pastikan file resources/views/emails/notif-akun-siswa.blade.php ada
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