<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\FeedbackReceived;
use App\Mail\FeedbackReceivedMail;
use App\Support\FeedbackLink;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Mails the team (FEEDBACK_NOTIFY_MAIL) a link to every new feedback. The
 * link is built here, inside the widget's request, so it carries the public
 * host; the mail itself goes through the queue.
 */
final readonly class SendFeedbackNotification
{
    public function handle(FeedbackReceived $event): void
    {
        /** @var list<string> $recipients */
        $recipients = config('feedback.notify.mail');

        if ($recipients === []) {
            return;
        }

        try {
            $expires = now()->addMinutes(FeedbackLink::MAX_MINUTES);
            $link = FeedbackLink::page($event->entry, $expires, manage: true, by: 'Mail');

            Mail::to($recipients)->queue(new FeedbackReceivedMail($event->entry, $link, $expires->toImmutable()));
        } catch (Throwable $e) {
            // The feedback is stored; a failing notification must not turn the widget's request into an error.
            report($e);
        }
    }
}
