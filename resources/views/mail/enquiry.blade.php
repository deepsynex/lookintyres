{{-- New website enquiry (App\Mail\EnquiryMail) in the shared branded layout. --}}
@php
    $links = [];
    foreach ($rows as $label => $value) {
        $links[$label] = match ($label) {
            'Email' => [$value, 'mailto:'.$value],
            'Phone' => [$value, 'tel:'.preg_replace('/[^0-9+]/', '', $value)],
            default => $value,
        };
    }
@endphp
@include('mail.branded', [
    'preheader' => 'New enquiry from '.$e->name.': '.\Illuminate\Support\Str::limit((string) $e->message, 90),
    'tag' => 'Enquiry #'.$e->enquiry_id,
    'eyebrow' => 'Website · Contact Us',
    'title' => 'New enquiry from '.($e->name ?: 'a visitor'),
    'subtitle' => 'Received '.$received.' (Dubai time)',
    'rows' => $links,
    'messageLabel' => 'Message',
    'messageText' => $e->message,
    'button' => $e->email ? ['Reply to '.($e->name ?: 'the customer'), 'mailto:'.$e->email.'?subject='.rawurlencode('Re: your enquiry to Look In Tyres')] : null,
    'buttonNote' => $e->email ? 'Or just press Reply: this email replies to the customer.' : null,
    'footer' => 'Look In Tyres website · saved as enquiry #'.$e->enquiry_id.' ('.$e->form_type.')'.($ip ? ' · IP '.$ip : ''),
])
