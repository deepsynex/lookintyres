<?php

namespace App\Support;

use App\Filament\Pages\ApiFields;
use App\Filament\Pages\FeedProducts;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\ApiRequestLogs\ApiRequestLogResource;
use App\Filament\Resources\Brands\BrandResource;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\FeedBuilds\FeedBuildResource;
use App\Filament\Resources\Locations\LocationResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\ShopSlides\ShopSlideResource;
use App\Filament\Resources\StockReservations\StockReservationResource;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * What an admin user may see: the Super Admin (one person) sees everything; for every other admin
 * user the Super Admin ticks the sections they see (System → Admin users → Edit). Each section is a
 * permission "section.<key>" (guard web) given to the user directly; the role (Admin, Staff) is a label.
 * Admin users, Settings and Console are for the Super Admin only.
 */
final class AdminAccess
{
    public const SUPER_ADMIN = 'super_admin';

    /** Section key => [label, Filament resource / page class, or null for a part of a page]. */
    public const SECTIONS = [
        'companies' => ['Customers → Companies', CompanyResource::class],
        // not a menu item: the API parts of the company pages (API access tab, API key, Usage tab, API calls chart)
        'company_api' => ['Customers → Companies: API access & API calls', null],
        'orders' => ['Customers → Orders', OrderResource::class],
        'stock_reservations' => ['Customers → Stock reservations', StockReservationResource::class],
        'enquiries' => ['Customers → Enquiries', EnquiryResource::class],
        'feed_products' => ['Products', FeedProducts::class],
        'brands' => ['Settings → Brands', BrandResource::class],
        'locations' => ['Settings → Locations', LocationResource::class],
        'feed_builds' => ['System → Feed builds', FeedBuildResource::class],
        'price_log' => ['System → Price log', \App\Filament\Resources\ProductPriceLogs\ProductPriceLogResource::class],
        'api_fields' => ['API → API fields', ApiFields::class],
        'api_logs' => ['System → API logs', ApiRequestLogResource::class],
        'activity_log' => ['System → Activity log', ActivityResource::class],
        'shop_slider' => ['Settings → Slider', ShopSlideResource::class], // site-wide: the same banners for every customer
    ];

    public static function permission(string $section): string
    {
        return 'section.'.$section;
    }

    /** The section a resource / page belongs to; null = not limited by roles. */
    public static function sectionOf(string $class): ?string
    {
        foreach (self::SECTIONS as $key => [, $sectionClass]) {
            if ($sectionClass !== null && $class === $sectionClass) {
                return $key;
            }
        }

        return null;
    }

    /**
     * May the signed-in admin user see this resource / page? Classes that are not an admin section
     * (e.g. customer portal pages built on an admin resource) are not limited here.
     */
    public static function allows(string $class): bool
    {
        $section = self::sectionOf($class);
        if ($section === null) {
            return true;
        }
        $user = auth('web')->user();
        if (! $user instanceof User) {
            return false;
        }

        return $user->isSuperAdmin() || $user->checkPermissionTo(self::permission($section), 'web');
    }

    /** Has the signed-in admin user this section ticked? (the Super Admin has all) */
    public static function can(string $section): bool
    {
        $user = auth('web')->user();

        return $user instanceof User && ($user->isSuperAdmin() || $user->checkPermissionTo(self::permission($section), 'web'));
    }

    /** Creates the section permissions that are missing (cheap: one query when all exist). */
    public static function ensurePermissions(): void
    {
        $names = array_map([self::class, 'permission'], array_keys(self::SECTIONS));
        $have = Permission::query()->where('guard_name', 'web')->whereIn('name', $names)->pluck('name')->all();
        foreach (array_diff($names, $have) as $name) {
            Permission::findOrCreate($name, 'web');
        }
    }

    /**
     * Roles an admin user can be given (not Super Admin: there is only one), name => label.
     *
     * @return array<string, string>
     */
    public static function roleOptions(): array
    {
        return Role::query()->where('guard_name', 'web')->where('name', '!=', self::SUPER_ADMIN)->orderBy('name')->pluck('name', 'name')
            ->map(fn ($name) => self::roleLabel($name))->all();
    }

    public static function roleLabel(?string $name): string
    {
        return $name === self::SUPER_ADMIN ? 'Super Admin' : ucwords(str_replace('_', ' ', (string) $name));
    }
}
