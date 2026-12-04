<?php

declare(strict_types=1);

use App\Mail\FeedbackReceivedMail;
use App\Models\FeedbackEntry;
use App\Models\FeedbackProject;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;

beforeEach(function (): void {
    config(['feedback.notify.mail' => ['team@beispiel.ch', 'support@beispiel.ch']]);
});

it('queues a mail with a team link for every new feedback', function (): void {
    Mail::fake();
    $project = FeedbackProject::factory()->create(['name' => 'Beispiel Website', 'allowed_origins' => [TEST_ORIGIN]]);

    postFeedback($project)->assertCreated();

    $entry = FeedbackEntry::query()->sole();

    Mail::assertQueued(FeedbackReceivedMail::class, function (FeedbackReceivedMail $mail) use ($entry): bool {
        return $mail->hasTo('team@beispiel.ch')
            && $mail->hasTo('support@beispiel.ch')
            && $mail->entry->is($entry)
            && str_contains($mail->link, "/v1/feedback/{$entry->id}")
            && str_contains($mail->link, 'manage=1');
    });
    Mail::assertQueuedCount(1);
});

it('links to a page that opens and can complete the feedback', function (): void {
    Mail::fake();
    $project = FeedbackProject::factory()->create(['allowed_origins' => [TEST_ORIGIN]]);

    postFeedback($project)->assertCreated();

    $link = '';
    Mail::assertQueued(FeedbackReceivedMail::class, function (FeedbackReceivedMail $mail) use (&$link): bool {
        $link = $mail->link;

        return true;
    });

    test()->get($link)->assertOk()->assertSee('Mark as completed');
});

it('renders the message, the sender and the link, and replies to the sender', function (): void {
    $entry = FeedbackEntry::factory()->create([
        'name' => 'Anna Muster',
        'email' => 'anna@beispiel.ch',
        'message' => "Die Schaltfläche <b>Speichern</b>\nreagiert nicht.",
        'page_url' => 'https://www.beispiel.ch/konto',
    ]);
    $link = 'https://feedback.beispiel.ch/f/abc?manage=1&signature=xyz';

    $mail = new FeedbackReceivedMail($entry, $link, now()->addDays(30)->toImmutable());

    $mail->assertHasSubject("New feedback for {$entry->project->name}: Die Schaltfläche <b>Speichern</b> reagiert nicht.");
    $mail->assertHasReplyTo('anna@beispiel.ch', 'Anna Muster');
    $mail->assertSeeInHtml('Die Schaltfläche <b>Speichern</b>');
    $mail->assertSeeInHtml('Anna Muster, anna@beispiel.ch');
    $mail->assertSeeInHtml('https://www.beispiel.ch/konto');
    $mail->assertSeeInHtml($link);
    $mail->assertSeeInText('Die Schaltfläche <b>Speichern</b>');
    $mail->assertSeeInText("Open feedback: {$link}");
});

it('has no reply-to when the sender address is not valid', function (): void {
    $entry = FeedbackEntry::factory()->create(['email' => 'keine adresse']);

    $mail = new FeedbackReceivedMail($entry, 'https://feedback.beispiel.ch/f/abc', now()->addDays(30)->toImmutable());

    expect($mail->envelope()->replyTo)->toBe([]);
});

it('sends nothing without recipients', function (): void {
    Mail::fake();
    config(['feedback.notify.mail' => []]);
    $project = FeedbackProject::factory()->create(['allowed_origins' => [TEST_ORIGIN]]);

    postFeedback($project)->assertCreated();

    Mail::assertNothingOutgoing();
});

it('sends one mail when the widget retries with the same idempotency key', function (): void {
    Mail::fake();
    $project = FeedbackProject::factory()->create(['allowed_origins' => [TEST_ORIGIN]]);
    $headers = ['Idempotency-Key' => '7c0e8f0a-3f0e-4c58-9a51-0d2f0c1f8a11'];

    postFeedback($project, [], $headers)->assertCreated();
    postFeedback($project, [], $headers)->assertSuccessful();

    Mail::assertQueuedCount(1);
});

it('stores the feedback and reports the error when the mail cannot be queued', function (): void {
    Exceptions::fake();
    Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('queue is down'));
    $project = FeedbackProject::factory()->create(['allowed_origins' => [TEST_ORIGIN]]);

    postFeedback($project)->assertCreated();

    expect(FeedbackEntry::query()->count())->toBe(1);
    Exceptions::assertReported(fn (RuntimeException $e): bool => $e->getMessage() === 'queue is down');
});
