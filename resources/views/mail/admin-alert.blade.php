<x-mail::message>
# {{ $subject }}

{{ $body }}

<x-mail::button :url="url('/dashboard')" color="primary">
Open admin
</x-mail::button>

Klever Item API · {{ now()->format('Y-m-d H:i') }} (Asia/Dubai)
</x-mail::message>
