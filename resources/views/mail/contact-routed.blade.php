New contact message routed to this inbox.

ID: {{ $contactMessage->id }}
Subject: {{ $contactMessage->subject }}
From: {{ $contactMessage->name }} <{{ $contactMessage->email }}>
Phone: {{ $contactMessage->phone }}
Routed to: {{ $contactMessage->routed_to_email }}

Message:
{{ $contactMessage->message }}
