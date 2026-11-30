New enquiry #{{ $e->enquiry_id }} from the Look In Tyres website
Received {{ $received }} (Dubai time)

@foreach ($rows as $label => $value)
{{ $label }}: {{ $value }}
@endforeach

@if (filled($e->message))
Message:
{{ $e->message }}
@endif

@if ($e->email)
Reply to this email to answer {{ $e->name ?: 'the customer' }} directly.
@endif
--
Saved as enquiry #{{ $e->enquiry_id }} ({{ $e->form_type }}){{ $ip ? ' · IP '.$ip : '' }}
