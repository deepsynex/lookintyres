<x-mail::message>
# {{ $subject }}

{{ $body }}

<x-mail::button :url="url('/admin')" color="primary">
Open admin
</x-mail::button>

Look In Tyres API · {{ now()->format(\App\Support\DisplayDate::DATETIME) }} (Asia/Dubai)
</x-mail::message>
