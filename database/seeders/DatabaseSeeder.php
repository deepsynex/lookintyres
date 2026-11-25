<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Reference data only: roles, the System user (owns scheduled-job changes, cannot log in),
 * (PLAN §11). Field names are a fixed list in AppFeedFieldSet, not a table.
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

        if (! User::role('super_admin')->exists()) {
            $this->command?->warn('No Super Admin yet. Create one with your own password:  php artisan admin:create');
        }
    }
}
