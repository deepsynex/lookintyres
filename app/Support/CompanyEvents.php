<?php

namespace App\Support;

use App\Mail\CompanyNoticeMail;
use App\Models\Company;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Self-service / admin safeguards (PLAN §8.4): key and IP changes email all company owners
 * and the admin, and are written to the activity log with actor, IP and before/after values.
 */
class CompanyEvents
{
    public static function keyRegenerated(Company $company, ?Model $actor, string $source): void
    {
        self::log($company, $actor, 'api_key_regenerated', 'API key regenerated', [
            'source' => $source,
            'new_prefix' => $company->api_key_prefix,
        ]);

        self::notify($company, 'Your API key was regenerated', [
            "A new API key was generated for {$company->company_name} by ".self::who($actor, $source).'.',
            'The previous key stopped working immediately. Update your systems with the new key, which you can view and copy in the Look In Tyres Customer Portal.',
            'New key prefix: '.$company->api_key_prefix,
        ]);
    }

    public static function ipsChanged(Company $company, ?Model $actor, string $source, array $before, array $after, bool $restrictionBefore, bool $restrictionAfter): void
    {
        if ($before === $after && $restrictionBefore === $restrictionAfter) {
            return;
        }
        self::log($company, $actor, 'ip_whitelist_changed', 'IP whitelist changed', [
            'source' => $source,
            'old' => ['ip_restriction' => $restrictionBefore, 'allowed_ips' => $before],
            'attributes' => ['ip_restriction' => $restrictionAfter, 'allowed_ips' => $after],
        ]);

        self::notify($company, 'Your API IP whitelist was changed', [
            "The IP whitelist for {$company->company_name} was changed by ".self::who($actor, $source).'.',
            'IP restriction: '.($restrictionBefore ? 'on' : 'off').' → '.($restrictionAfter ? 'on' : 'off'),
            'Before: '.(implode(', ', $before) ?: '(empty)'),
            'After: '.(implode(', ', $after) ?: '(empty)'),
        ]);
    }

    public static function log(Company $company, ?Model $actor, string $event, string $description, array $properties = []): void
    {
        activity('Company')
            ->performedOn($company)
            ->causedBy($actor)
            ->event($event)
            ->withProperties($properties + ['ip' => request()?->ip(), 'company_id' => $company->id])
            ->log($description);
    }

    private static function who(?Model $actor, string $source): string
    {
        return ($actor?->name ?? 'the system').($source === 'portal' ? ' (customer portal)' : ' (Look In Tyres admin)');
    }

    private static function notify(Company $company, string $subject, array $lines): void
    {
        $to = $company->owners()->pluck('email')->all();
        $admin = Settings::get('alert_email');
        try {
            foreach (array_unique(array_filter([...$to, $admin])) as $email) {
                Mail::to($email)->queue(new CompanyNoticeMail($subject, $lines));
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}
