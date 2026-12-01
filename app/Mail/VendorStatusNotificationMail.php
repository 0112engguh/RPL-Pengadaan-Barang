<?php

namespace App\Mail;

use App\Models\VendorRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendorStatusNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public VendorRegistration $registration,
        public string $statusType, // approved, revision_required, rejected
        public ?string $messageNote = null,
        public ?string $actionUrl = null
    ) {}

    public function envelope(): Envelope
    {
        $subjects = [
            'approved' => 'Selamat! Pendaftaran Vendor Anda Telah Disetujui',
            'revision_required' => 'Pemberitahuan: Permintaan Revisi Pendaftaran Vendor',
            'rejected' => 'Pemberitahuan Status Pendaftaran Vendor',
        ];

        return new Envelope(
            subject: ($subjects[$this->statusType] ?? 'Update Status Pendaftaran Vendor') . ' - ' . $this->registration->registration_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.vendor-status-notification',
        );
    }
}
