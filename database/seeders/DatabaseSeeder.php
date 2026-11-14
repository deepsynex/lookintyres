<?php

namespace Database\Seeders;

use App\Feed\FieldSet;
use App\Models\ApiField;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\FieldProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * PLAN §11 Seeders: System user, Super Admin, all api_fields with defaults,
 * three field profiles, one demo company.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Cache::forget('user.system_id');

        foreach (['super_admin', 'staff'] as $role) {
            Role::findOrCreate($role, 'web');
        }

        User::withTrashed()->firstOrCreate(['email' => User::SYSTEM_EMAIL], [
            'name' => 'System',
            'password' => Str::random(64),
            'is_active' => false,
        ]);
        Cache::forget('user.system_id');

        $admin = User::query()->firstOrCreate(['email' => env('SEED_ADMIN_EMAIL') ?: 'admin@klever.ae'], [
            'name' => 'Klever Admin',
            'password' => env('SEED_ADMIN_PASSWORD') ?: 'Klever@12345',
            'is_active' => true,
        ]);
        $admin->syncRoles(['super_admin']);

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

        $company = Company::query()->firstOrCreate(['company_code' => 'DEMO'], [
            'company_name' => 'Demo Tyres Trading LLC',
            'email' => 'demo@example.com',
            'city' => 'Dubai',
            'state' => 'Dubai',
            'country' => 'AE',
            'contact_person_name' => 'Demo Contact',
            'field_profile_id' => FieldProfile::query()->where('code', 'retail')->value('id'),
            'valid_from' => now()->startOfMonth(),
        ]);
        if (! $company->api_key_hash) {
            $key = $company->generateApiKey();
            $this->command?->info("Demo company API key: $key");
        }

        CompanyUser::query()->firstOrCreate(['email' => 'owner@demo.test'], [
            'company_id' => $company->id,
            'name' => 'Demo Owner',
            'role' => 'owner',
            'password' => 'Demo@12345',
            'email_verified_at' => now(),
        ]);
    }
}
