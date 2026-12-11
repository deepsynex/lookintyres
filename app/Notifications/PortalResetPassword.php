<?php

namespace App\Notifications;

use App\Support\Settings;
use Filament\Facades\Filament;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Portal password link. Used both for the first-time invitation (set your own
 * password, valid 48 h) and for "forgot password". No password is ever emailed (PLAN §8.4).
 */
class PortalResetPassword extends Notification
{
    use Queueable;

    public function __construct(public string $token, public bool $invitation = false) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Filament's reset route is signed; let the portal panel build the URL.
        $url = Filament::getPanel('portal')->getResetPasswordUrl($this->token, $notifiable);

        $support = Settings::get('support_email');

        if ($this->invitation) {
            return (new MailMessage)
                ->subject('Your Look In Tyres portal account')
                ->greeting('Welcome, '.$notifiable->name)
                ->line('An account has been created for you on the Look In Tyres Customer Portal for **'.$notifiable->company?->company_name.'**.')
                ->line('Set your own password to log in. In the portal you can view and copy your API key, manage your IP whitelist and check your usage.')
                ->action('Set your password', $url)
                ->line('This link is valid for 48 hours.')
                ->line('API base URL: '.url('/api/v1'))
                ->line('Documentation: '.url('/docs'))
                ->salutation("Need help? Contact $support");
        }

        return (new MailMessage)
            ->subject('Reset your Look In Tyres portal password')
            ->line('We received a request to reset your password.')
            ->action('Reset password', $url)
            ->line('If you did not request this, you can ignore this email.')
            ->salutation("Look In Tyres · $support");
    }
}
