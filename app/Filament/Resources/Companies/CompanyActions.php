<?php

namespace App\Filament\Resources\Companies;

use App\Feed\FeedRepository;
use App\Filament\Support\Standard;
use App\Mail\DealerApprovedMail;
use App\Models\Company;
use App\Support\CompanyEvents;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\HtmlString;
use Throwable;

/** Header actions on the Company page (PLAN §8.3 "Extras"). */
class CompanyActions
{
    public static function generateKey(): Action
    {
        return Action::make('generateKey')
            ->label(fn (Company $record) => $record->api_key_hash ? 'Regenerate key' : 'Generate key')
            ->icon('heroicon-o-arrow-path')->color('warning')
            ->visible(fn (Company $record) => $record->hasApiAccess())
            ->requiresConfirmation()
            ->modalHeading('Generate a new API key?')
            ->modalDescription('The old key stops working immediately. The company owners and the admin are emailed.')
            ->action(function (Company $record) {
                $plain = $record->generateApiKey();
                CompanyEvents::keyRegenerated($record, auth('web')->user(), 'admin');
                self::keyNotification($plain, 'New key generated')->send();
            });
    }

    /**
     * Persistent notification showing a freshly created key with a Copy button (Super Admin only —
     * Staff cannot see API keys, decision #15). Used after "Create company" and "Regenerate key".
     */
    public static function keyNotification(string $plain, string $title): Notification
    {
        if (! Standard::isSuperAdmin()) {
            return Notification::make()->success()->title($title)
                ->body('A key was generated. A Super Admin, or the company owner in the customer portal, can view and copy it.');
        }

        return Notification::make()->success()->title($title)->persistent()
            ->body(new HtmlString(
                '<code class="block break-all rounded-md bg-gray-100 px-2 py-1.5 font-mono text-xs text-gray-950 select-all dark:bg-white/10 dark:text-white">'.e($plain).'</code>'
                .'<span class="mt-1.5 block text-xs text-gray-500 dark:text-gray-400">Copy it now and share it securely (never by email). It can be viewed again later with “View / copy key”.</span>'
            ))
            ->actions([
                Action::make('copyKey')->label('Copy key')->icon('heroicon-o-clipboard-document')->button()
                    // keys are [A-Za-z0-9_] only (Company::isValidApiKeyFormat), so single-quoting is safe
                    ->alpineClickHandler("window.navigator.clipboard.writeText('".preg_replace('/[^A-Za-z0-9_]/', '', $plain)."'); \$el.innerText = 'Copied ✓'"),
            ]);
    }

    /** Staff cannot see API keys (decision #15). */
    public static function viewKey(): Action
    {
        return Action::make('viewKey')->label('View / copy key')->icon('heroicon-o-eye')->color('gray')
            ->visible(fn (Company $record) => Standard::isSuperAdmin() && $record->api_key_encrypted && $record->hasApiAccess())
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
            ->visible(fn (Company $record) => $record->hasApiAccess())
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
            ->visible(fn (Company $record) => $record->hasApiAccess())
            ->modalHeading(fn (Company $record) => 'GET /api/v1/products?per_page=3 as '.$record->company_name)
            ->modalWidth('4xl')->modalSubmitAction(false)->modalCancelActionLabel('Close')
            ->modalContent(function (Company $record) {
                $feed = app(FeedRepository::class);
                if (! $feed->available()) {
                    return new HtmlString('<p class="text-sm">No feed snapshot yet.</p>');
                }
                $rows = array_map([$feed, 'rawProduct'], array_slice($feed->products(), 0, 3, true));

                return view('filament.components.json', ['json' => [
                    'data' => array_values($rows),
                    'meta' => ['page' => 1, 'per_page' => 3, 'total' => count($feed->products()), 'feed_updated_at' => $feed->updatedAt()],
                ], 'note' => 'Every item exactly as in the product file.']);
            });
    }

    /** Admin "Login as" a portal user (support). Signed, 1-minute link; banner + activity log. */
    /**
     * A company that registered on the website is inactive until approved: activates the company
     * and its portal logins, and emails the owner that they can log in now.
     */
    public static function approve(): Action
    {
        return Action::make('approve')->label('Approve registration')->icon('heroicon-o-check-badge')->color('success')
            ->visible(fn (Company $record) => $record->isPendingApproval())
            ->requiresConfirmation()
            ->modalHeading(fn (Company $record) => 'Approve '.$record->company_name.'?')
            ->modalDescription('Activates the company and its portal login(s) and emails the owner that they can log in now.')
            ->action(function (Company $record) {
                $record->update(['is_active' => true, 'valid_from' => $record->valid_from ?? now()->toDateString()]);
                $users = $record->users()->get();
                $users->each->update(['is_active' => true]);

                foreach ($users->where('role', 'owner') as $owner) {
                    try {
                        Mail::to($owner->email)->queue(new DealerApprovedMail($owner));
                    } catch (Throwable $e) {
                        report($e);
                    }
                }
                CompanyEvents::log($record, auth('web')->user(), 'approved', 'Website registration approved; '.$users->count().' login(s) activated');
                Notification::make()->success()->title($record->company_name.' approved')
                    ->body('The owner was emailed that they can log in now.')->send();
            });
    }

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
