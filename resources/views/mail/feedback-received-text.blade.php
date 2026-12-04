New feedback for {!! $project !!}

{!! $entry->message !!}

Open feedback: {!! $link !!}

From: {!! $entry->name !== null ? $entry->name.', ' : '' !!}{!! $entry->email !!}
Page: {!! $entry->page_url !!}
Sent: {{ $entry->created_at->utc()->format('Y-m-d H:i') }} UTC

The link shows the screenshot and the technical details and can mark the feedback as completed.
It works without a login until {{ $linkExpiresAt->utc()->format('Y-m-d') }}, so forward it only to people who should see the feedback.
Reply to this mail to answer the sender.
