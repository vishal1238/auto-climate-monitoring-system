<x-mail::message>
# New contact message

You received a message from the Auto Climate Monitoring System website.

**Name:** {{ $contact['name'] }}

**Email:** {{ $contact['email'] }}

**Message:**

{{ $contact['message'] }}

<x-mail::subcopy>
Reply directly to this email to respond to {{ $contact['name'] }}.
</x-mail::subcopy>
</x-mail::message>
