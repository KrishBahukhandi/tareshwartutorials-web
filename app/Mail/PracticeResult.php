<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PracticeResult extends Mailable
{
    public function __construct(
        public string $studentName,
        public string $practiceSubject,
        public string $testTitle,
        public int $score,
        public int $total,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your Class 12 practice result');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.practice-result');
    }
}
