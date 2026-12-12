<?php

namespace App\Portal\Pages;

use App\Models\Company;
use App\Portal\Portal;
use App\Support\CompanyEvents;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use UnitEnum;

/**
 * Self-service IP whitelist (PLAN §8.4). Owners only. Saved in the same comma-separated
 * allowed_ips field the admin uses. Safeguards: each entry validated (IPv4/IPv6/CIDR, no
 * duplicates, no private or catch-all ranges); turning restriction ON with an empty list is
 * blocked; every change emails owners + Klever and is logged with before/after values.
 * Portal login is never IP-restricted, so customers can always fix their list.
 */
class IpWhitelist extends Page
{
    protected string $view = 'portal.pages.ip-whitelist';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'IP whitelist';

    protected static string|UnitEnum|null $navigationGroup = 'API'; // one "API" dropdown in the header bar

    protected static ?string $title = 'IP whitelist';

    protected static ?int $navigationSort = 5;

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Portal::isOwner() && Portal::apiEnabled();
    }

    public function mount(): void
    {
        $c = Portal::company();
        $this->form->fill([
            'ip_restriction' => (bool) $c->ip_restriction,
            'ips' => $c->allowedIpList(), // simple repeater: plain strings
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $editable = Portal::company()->allow_self_manage_ips;

        return $schema->statePath('data')->disabled(! $editable)->components([
            Section::make()->schema([
                Toggle::make('ip_restriction')->label('Only accept API calls from the IPs below')
                    ->helperText('When off, your key works from any IP address.'),
                Repeater::make('ips')->label('Allowed IPs / ranges')->simple(
                    TextInput::make('ip')->placeholder('203.0.113.10  or  203.0.113.0/24  or  2001:db8::/48')->required()
                        ->rule(fn () => function ($attr, $value, Closure $fail) {
                            if ($e = Company::ipError(trim((string) $value))) {
                                $fail($e);
                            }
                        }),
                )->addActionLabel('Add IP or range')->defaultItems(0)->reorderable(false),
            ]),
        ]);
    }

    public function addCurrentIpAction(): Action
    {
        return Action::make('addCurrentIp')->label('Add it')->link()
            ->visible(fn () => Portal::company()->allow_self_manage_ips)
            ->action(function () {
                $ip = request()->ip();
                // raw Livewire state: simple repeater items are ['ip' => value]
                $ips = collect($this->data['ips'] ?? [])->map(fn ($r) => is_array($r) ? ($r['ip'] ?? null) : $r)->all();
                if (in_array($ip, $ips, true)) {
                    Notification::make()->info()->title("$ip is already in the list")->send();

                    return;
                }
                $this->data['ips'][(string) Str::uuid()] = ['ip' => $ip];
                Notification::make()->success()->title("$ip added — click Save to apply")->send();
            });
    }

    public function save(): void
    {
        $company = Portal::company();
        abort_unless($company->allow_self_manage_ips && Portal::isOwner(), 403);

        $state = $this->form->getState();
        $list = array_values(array_filter(array_map(fn ($ip) => trim((string) (is_array($ip) ? ($ip['ip'] ?? '') : $ip)), $state['ips'] ?? [])));
        $errors = Company::ipListErrors(implode(',', $list));
        if ($errors) {
            throw ValidationException::withMessages(['data.ips' => $errors]);
        }
        $on = (bool) ($state['ip_restriction'] ?? false);
        if ($on && $list === []) {
            throw ValidationException::withMessages(['data.ip_restriction' => 'Add at least one IP before turning restriction on — an empty list would block every call.']);
        }

        $before = $company->allowedIpList();
        $wasOn = (bool) $company->ip_restriction;
        $company->update(['ip_restriction' => $on, 'allowed_ips' => implode(', ', $list) ?: null]);
        CompanyEvents::ipsChanged($company->refresh(), Portal::actor(), 'portal', $before, $company->allowedIpList(), $wasOn, $on);

        Notification::make()->success()->title('IP whitelist saved')->body('Your company owners and Look In Tyres have been notified.')->send();
    }

    protected function getViewData(): array
    {
        return ['company' => Portal::company(), 'currentIp' => request()->ip()];
    }
}
