<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\FeedbackEntry;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

/** Tells the team about a new feedback, with a team link to its page. */
final class FeedbackReceivedMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public FeedbackEntry $entry,
        public string $link,
        public CarbonImmutable $linkExpiresAt,
    ) {}

    public function envelope(): Envelope
    {
        $excerpt = Str::limit(Str::squish($this->entry->message), 60);

        return new Envelope(
            subject: "New feedback for {$this->entry->project->name}: {$excerpt}",
            replyTo: $this->senderAddress(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.feedback-received',
            text: 'mail.feedback-received-text',
            with: ['project' => $this->entry->project->name],
        );
    }

    /**
     * Replying to the mail answers the sender.
     *
     * @return list<Address>
     */
    private function senderAddress(): array
    {
        if (filter_var($this->entry->email, FILTER_VALIDATE_EMAIL) === false) {
            return [];
        }

        return [new Address($this->entry->email, (string) $this->entry->name)];
    }
}
