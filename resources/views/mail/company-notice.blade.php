<x-mail::message>
# {{ $subject }}

@foreach ($lines as $line)
{{ $line }}

@endforeach

<x-mail::button :url="url('/portal')" color="primary">
Open the Customer Portal
</x-mail::button>

If you did not expect this change, contact {{ $support }} immediately.

Klever · {{ now()->format('Y-m-d H:i') }} (Asia/Dubai)
</x-mail::message>
