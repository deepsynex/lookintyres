<?php

namespace Database\Seeders;

use App\Feed\FieldSet;
use App\Models\ApiField;
use App\Models\FieldProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Reference data only: roles, the System user (owns scheduled-job changes, cannot log in),
 * all api_fields with defaults, and the three field profiles (PLAN §5, §11).
 *
 * No demo company, no demo users and NO default passwords. Create the first Super Admin with
 * your own password:  php artisan admin:create
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['super_admin', 'staff'] as $role) {
            Role::findOrCreate($role, 'web');
        }

        // System user: random password nobody knows, inactive => can never log in.
        User::withTrashed()->firstOrCreate(['email' => User::SYSTEM_EMAIL], [
            'name' => 'System',
            'password' => Str::random(64),
            'is_active' => false,
        ]);
        Cache::forget('user.system_id');

        $this->call(ApiFieldSeeder::class);

        $all = ApiField::query()->pluck('id', 'api_key');
        $retail = ['item_code', 'description', 'category', 'group', 'brand', 'origin_code', 'origin', 'rim_size', 'width', 'ratio', 'diameter', 'price', 'offer', 'fitting_price', 'total_stock', 'stocks'];
        $profiles = [
            'retail' => ['Retail (price only)', 'Default customer fields: everything except special prices and cost.', $retail],
            'dealer' => ['Dealer (+ special price)', 'Retail fields plus special prices.', [...$retail, 'special_price', 'special_price_1']],
            'internal' => ['Internal (all fields)', 'Every field including cost and margin. Super Admin only.', $all->keys()->all()],
        ];
        foreach ($profiles as $code => [$name, $desc, $keys]) {
            $p = FieldProfile::query()->firstOrCreate(['code' => $code], ['name' => $name, 'description' => $desc]);
            $p->apiFields()->sync($all->only($keys)->values());
        }
        FieldSet::bumpCatalogue();

        if (! User::role('super_admin')->exists()) {
            $this->command?->warn('No Super Admin yet. Create one with your own password:  php artisan admin:create');
        }
    }
}
