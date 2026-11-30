<x-mail::message>
# New message from the website

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ trim($data['first_name'].' '.($data['last_name'] ?? '')) }} |
| **Email** | {{ $data['email'] }} |
| **Phone** | {{ $data['phone'] ?: '—' }} |
</x-mail::table>

**Comment**

{{ $data['message'] }}

Reply to this email to answer {{ $data['first_name'] }} directly.

Look In Tyres website · {{ now()->timezone('Asia/Dubai')->format('Y-m-d H:i') }} (Asia/Dubai){{ $ip ? ' · IP '.$ip : '' }}
</x-mail::message>
