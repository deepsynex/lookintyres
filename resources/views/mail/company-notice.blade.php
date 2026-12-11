<x-mail::message>
# {{ $subject }}

@foreach ($lines as $line)
{{ $line }}

@endforeach

@if (array_key_exists('portal', \Filament\Facades\Filament::getPanels()))
<x-mail::button :url="url('/dashboard')" color="primary">
Open the Customer Portal
</x-mail::button>
@endif

If you did not expect this change, contact {{ $support }} immediately.

Look In Tyres · {{ now()->format(\App\Support\DisplayDate::DATETIME) }} (Asia/Dubai)
</x-mail::message>
