<?php

namespace App\Filament\Resources\Companies;

use App\Feed\FeedRepository;
use App\Feed\FieldSet;
use App\Feed\Transformer;
use App\Filament\Support\Standard;
use App\Models\Company;
use App\Support\CompanyEvents;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\HtmlString;

/** Header actions on the Company page (PLAN §8.3 "Extras"). */
class CompanyActions
{
    public static function generateKey(): Action
    {
        return Action::make('generateKey')
            ->label(fn (Company $record) => $record->api_key_hash ? 'Regenerate key' : 'Generate key')
            ->icon('heroicon-o-arrow-path')->color('warning')
            ->requiresConfirmation()
            ->modalHeading('Generate a new API key?')
            ->modalDescription('The old key stops working immediately. The company owners and the admin are emailed.')
            ->action(function (Company $record) {
                $plain = $record->generateApiKey();
                CompanyEvents::keyRegenerated($record, auth('web')->user(), 'admin');
                Notification::make()->success()->title('New key generated')
                    ->body(Standard::isSuperAdmin() ? new HtmlString('Key: <code class="font-mono select-all">'.e($plain).'</code>') : 'Ask a Super Admin, or the company owner in the portal, to copy it.')
                    ->persistent()->send();
            });
    }

    /** Staff cannot see API keys (decision #15). */
    public static function viewKey(): Action
    {
        return Action::make('viewKey')->label('View / copy key')->icon('heroicon-o-eye')->color('gray')
            ->visible(fn (Company $record) => Standard::isSuperAdmin() && $record->api_key_encrypted)
            ->modalHeading('API key')
            ->modalSubmitAction(false)->modalCancelActionLabel('Close')
            ->modalContent(function (Company $record) {
                CompanyEvents::log($record, auth('web')->user(), 'api_key_viewed', 'API key viewed (admin)');

                return view('filament.components.secret', ['value' => $record->plainApiKey(), 'note' => 'Never send keys by email. The customer can copy it in the portal.']);
            });
    }

    public static function testIp(): Action
    {
        return Action::make('testIp')->label('Test an IP')->icon('heroicon-o-shield-check')->color('gray')
            ->schema([TextInput::make('ip')->label('IP address')->required()->default(fn () => request()->ip())])
            ->action(function (Company $record, array $data) {
                $ip = trim($data['ip']);
                if (! filter_var($ip, FILTER_VALIDATE_IP)) {
                    Notification::make()->danger()->title("'$ip' is not a valid IP")->send();

                    return;
                }
                $ok = $record->ipAllowed($ip);
                Notification::make()->{$ok ? 'success' : 'danger'}()
                    ->title($ok ? "$ip is allowed" : "$ip would be blocked (403 IP_NOT_ALLOWED)")
                    ->body($record->ip_restriction ? 'Whitelist: '.(implode(', ', $record->allowedIpList()) ?: '(empty)') : 'IP restriction is off: every IP is allowed.')
                    ->send();
            });
    }

    /** "Preview response as this company" (§5 rule 5). */
    public static function preview(): Action
    {
        return Action::make('preview')->label('Preview response')->icon('heroicon-o-code-bracket')->color('gray')
            ->modalHeading(fn (Company $record) => 'GET /api/v1/products?per_page=3 as '.$record->company_name)
            ->modalWidth('4xl')->modalSubmitAction(false)->modalCancelActionLabel('Close')
            ->modalContent(function (Company $record) {
                $feed = app(FeedRepository::class);
                if (! $feed->available()) {
                    return new HtmlString('<p class="text-sm">No feed snapshot yet.</p>');
                }
                $fields = FieldSet::forCompany($record);
                $t = new Transformer($fields, $feed->columns(), true);
                $rows = array_map([$t, 'product'], array_slice($feed->products(), 0, 3, true));

                return view('filament.components.json', ['json' => [
                    'data' => array_values($rows),
                    'meta' => ['page' => 1, 'per_page' => 3, 'total' => count($feed->products()), 'feed_updated_at' => $feed->updatedAt()],
                ], 'note' => count($fields->fields).' fields. Stocks shown because include=stocks.']);
            });
    }

    /** Admin "Login as" a portal user (support). Signed, 1-minute link; banner + activity log. */
    public static function loginAs(): Action
    {
        return Action::make('loginAs')->label('Login as…')->icon('heroicon-o-user-circle')->color('gray')
            ->visible(fn (Company $record) => $record->users()->where('is_active', true)->exists())
            ->schema(fn (Company $record) => [
                Select::make('user_id')->label('Portal user')->required()
                    ->options($record->users()->where('is_active', true)->pluck('name', 'id')),
            ])
            ->action(function (Company $record, array $data) {
                $user = $record->users()->findOrFail($data['user_id']);
                CompanyEvents::log($record, auth('web')->user(), 'impersonated', "Admin logged in to the portal as {$user->email}");

                return redirect()->away(URL::temporarySignedRoute(
                    'portal.impersonate', now()->addMinute(), ['user' => $user->id, 'admin' => auth('web')->id()]
                ));
            });
    }
}
